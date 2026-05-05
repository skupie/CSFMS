<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $perPage = (int) ($validated['per_page'] ?? 10);

        $members = Member::query()
            ->with('user')
            ->withCount('deposits')
            ->withSum('deposits as total_deposited', 'total_amount')
            ->when($validated['search'] ?? null, function ($query, string $search) {
                $term = '%'.trim($search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('full_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('nid', 'like', $term);
                });
            })
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return MemberResource::collection($members);
    }

    public function show(Member $member): JsonResponse
    {
        $member->load('user')
            ->loadCount('deposits')
            ->loadSum('deposits as total_deposited', 'total_amount');

        $dueSummary = $member->dueSummary();

        return response()->json([
            'member' => new MemberResource($member),
            'due_summary' => [
                'total' => (float) $dueSummary['total'],
                'months' => $dueSummary['months'],
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'nid' => ['required', 'string', 'max:255', 'unique:members,nid'],
            'email' => ['required', 'email', 'max:255', 'unique:members,email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'mobile_number' => ['required', 'string', 'max:30'],
            'nominee_name' => ['required', 'string', 'max:255'],
            'nominee_nid' => ['required', 'string', 'max:255'],
            'share' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nominee_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $member = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_MEMBER,
            ]);

            $member = new Member([
                'user_id' => $user->id,
                'full_name' => $validated['full_name'],
                'nid' => $validated['nid'],
                'email' => $validated['email'],
                'mobile_number' => $validated['mobile_number'],
                'nominee_name' => $validated['nominee_name'],
                'nominee_nid' => $validated['nominee_nid'],
                'share' => (int) $validated['share'],
            ]);

            $member->image = $this->syncImage($request->file('image'), null, 'members/photos');
            $member->nominee_photo = $this->syncImage($request->file('nominee_photo'), null, 'members/nominees');
            $member->save();

            return $member;
        });

        $member->load('user')
            ->loadCount('deposits')
            ->loadSum('deposits as total_deposited', 'total_amount');

        return response()->json([
            'message' => __('Member created successfully.'),
            'member' => new MemberResource($member),
        ], 201);
    }

    public function update(Request $request, Member $member): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'nid' => ['required', 'string', 'max:255', Rule::unique('members', 'nid')->ignore($member->id)],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('members', 'email')->ignore($member->id),
                Rule::unique('users', 'email')->ignore($member->user_id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'mobile_number' => ['required', 'string', 'max:30'],
            'nominee_name' => ['required', 'string', 'max:255'],
            'nominee_nid' => ['required', 'string', 'max:255'],
            'share' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nominee_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'remove_nominee_photo' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($member, $validated, $request) {
            $user = $member->user()->lockForUpdate()->firstOrFail();

            $user->forceFill([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'role' => User::ROLE_MEMBER,
            ]);

            if (! empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            $member->forceFill([
                'full_name' => $validated['full_name'],
                'nid' => $validated['nid'],
                'email' => $validated['email'],
                'mobile_number' => $validated['mobile_number'],
                'nominee_name' => $validated['nominee_name'],
                'nominee_nid' => $validated['nominee_nid'],
                'share' => (int) $validated['share'],
            ]);

            $member->image = $this->syncImage(
                $request->file('image'),
                $member->image,
                'members/photos',
                (bool) ($validated['remove_image'] ?? false),
            );
            $member->nominee_photo = $this->syncImage(
                $request->file('nominee_photo'),
                $member->nominee_photo,
                'members/nominees',
                (bool) ($validated['remove_nominee_photo'] ?? false),
            );
            $member->save();
        });

        $member->refresh();
        $member->load('user')
            ->loadCount('deposits')
            ->loadSum('deposits as total_deposited', 'total_amount');

        return response()->json([
            'message' => __('Member updated successfully.'),
            'member' => new MemberResource($member),
        ]);
    }

    public function destroy(Member $member): JsonResponse
    {
        DB::transaction(function () use ($member) {
            $member->load('user');
            $user = $member->user;

            if ($member->image) {
                Storage::disk('public')->delete($member->image);
            }

            if ($member->nominee_photo) {
                Storage::disk('public')->delete($member->nominee_photo);
            }

            $member->deposits()->delete();
            $member->delete();
            $user?->delete();
        });

        return response()->json([
            'message' => __('Member deleted successfully.'),
        ]);
    }

    protected function syncImage(
        ?UploadedFile $uploadedFile,
        ?string $existingPath,
        string $directory,
        bool $removeExisting = false
    ): ?string {
        if ($removeExisting && $existingPath) {
            Storage::disk('public')->delete($existingPath);
            $existingPath = null;
        }

        if (! $uploadedFile) {
            return $existingPath;
        }

        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        $filename = Str::uuid()->toString().'.'.$uploadedFile->getClientOriginalExtension();

        return $uploadedFile->storeAs($directory, $filename, 'public');
    }
}
