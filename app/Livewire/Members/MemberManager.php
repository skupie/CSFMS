<?php

namespace App\Livewire\Members;

use App\Models\Member;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class MemberManager extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public ?int $memberId = null;
    public ?int $userId = null;

    public string $full_name = '';

    public string $nid = '';

    public string $email = '';

    public string $mobile_number = '';

    public ?string $nominee_name = null;

    public ?string $nominee_nid = null;

    public int $share = 1;

    public ?string $password = null;
    public ?string $password_confirmation = null;

    public ?string $imagePath = null;
    public ?string $nomineePhotoPath = null;

    public $imageFile;

    public $nomineePhotoFile;

    public ?int $memberIdBeingDeleted = null;
    public bool $showDeleteModal = false;

    protected $listeners = [
        'refreshMembers' => '$refresh',
    ];

    public function mount(): void
    {
        if (! auth()->user()->isAdmin()) {
            throw new AuthorizationException();
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function createMember(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editMember(int $memberId): void
    {
        $member = Member::with('user')->findOrFail($memberId);

        $this->memberId = $member->id;
        $this->userId = $member->user_id;
        $this->full_name = $member->full_name;
        $this->nid = $member->nid;
        $this->email = $member->email;
        $this->mobile_number = $member->mobile_number;
        $this->nominee_name = $member->nominee_name;
        $this->nominee_nid = $member->nominee_nid;
        $this->share = $member->share;
        $this->imagePath = $member->image;
        $this->nomineePhotoPath = $member->nominee_photo;
        $this->password = null;
        $this->password_confirmation = null;

        $this->resetErrorBag();
        $this->showModal = true;
    }

    public function saveMember(): void
    {
        $this->validate($this->rules());

        DB::transaction(function () {
            $member = $this->memberId
                ? Member::lockForUpdate()->findOrFail($this->memberId)
                : new Member();

            $user = $this->memberId
                ? $member->user
                : new User();

            $user->forceFill([
                'name' => $this->full_name,
                'email' => $this->email,
                'role' => User::ROLE_MEMBER,
            ]);

            if (! $this->memberId) {
                $user->password = Hash::make((string) $this->password);
            } elseif ($this->password) {
                $user->password = Hash::make($this->password);
            }

            $user->save();

            $member->forceFill([
                'user_id' => $user->id,
                'full_name' => $this->full_name,
                'nid' => $this->nid,
                'email' => $this->email,
                'mobile_number' => $this->mobile_number,
                'nominee_name' => $this->nominee_name,
                'nominee_nid' => $this->nominee_nid,
                'share' => $this->share,
            ]);

            $member->image = $this->storeImage($this->imageFile, $member->image, 'members/photos');
            $member->nominee_photo = $this->storeImage($this->nomineePhotoFile, $member->nominee_photo, 'members/nominees');

            $member->save();

            $this->memberId = $member->id;
            $this->userId = $user->id;
            $this->imagePath = $member->image;
            $this->nomineePhotoPath = $member->nominee_photo;
        });

        $this->dispatch('member-saved');
        $this->resetForm();
        $this->showModal = false;
        $this->resetPage();
    }

    public function confirmDeletion(int $memberId): void
    {
        $this->memberIdBeingDeleted = $memberId;
        $this->showDeleteModal = true;
    }

    public function deleteMember(): void
    {
        if (! $this->memberIdBeingDeleted) {
            return;
        }

        $member = Member::with('user')->findOrFail($this->memberIdBeingDeleted);

        DB::transaction(function () use ($member) {
            if ($member->image) {
                Storage::disk('public')->delete($member->image);
            }

            if ($member->nominee_photo) {
                Storage::disk('public')->delete($member->nominee_photo);
            }

            $member->deposits()->delete();
            $member->delete();
            $member->user?->delete();
        });

        $this->memberIdBeingDeleted = null;
        $this->showDeleteModal = false;
        $this->dispatch('member-deleted');
        $this->resetPage();
    }

    public function render()
    {
        $members = Member::query()
            ->withCount('deposits')
            ->withSum('deposits as total_deposited', 'total_amount')
            ->when($this->search, function (Builder $query) {
                $query->where(function (Builder $q) {
                    $term = '%' . trim($this->search) . '%';
                    $q->where('full_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('nid', 'like', $term);
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.members.member-manager', [
            'members' => $members,
        ])->layout('layouts.app');
    }

    protected function rules(): array
    {
        $memberId = $this->memberId;
        $memberUnique = $memberId ? ',' . $memberId : '';
        $userId = $this->userId;
        $userUnique = $userId ? ',' . $userId : '';

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'nid' => ['required', 'string', 'max:255', 'unique:members,nid' . $memberUnique],
            'email' => ['required', 'email', 'max:255', 'unique:members,email' . $memberUnique, 'unique:users,email' . $userUnique],
            'mobile_number' => ['required', 'string', 'max:30'],
            'nominee_name' => ['required', 'string', 'max:255'],
            'nominee_nid' => ['required', 'string', 'max:255'],
            'share' => ['required', 'integer', 'min:1'],
            'password' => $this->memberId
                ? ['nullable', 'string', Password::default(), 'confirmed']
                : ['required', 'string', Password::default(), 'confirmed'],
            'imageFile' => [$this->memberId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nomineePhotoFile' => [$this->memberId ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    protected function storeImage($uploadedFile, ?string $existingPath, string $directory): ?string
    {
        if (! $uploadedFile) {
            return $existingPath;
        }

        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        $filename = Str::uuid()->toString() . '.' . $uploadedFile->getClientOriginalExtension();

        return $uploadedFile->storeAs($directory, $filename, 'public');
    }

    protected function resetForm(): void
    {
        $this->reset([
            'memberId',
            'userId',
            'full_name',
            'nid',
            'email',
            'mobile_number',
            'nominee_name',
            'nominee_nid',
            'share',
            'password',
            'password_confirmation',
            'imageFile',
            'nomineePhotoFile',
            'imagePath',
            'nomineePhotoPath',
            'memberIdBeingDeleted',
            'showDeleteModal',
        ]);

        $this->share = 1;
        $this->resetErrorBag();
    }
}
