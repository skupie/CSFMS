<?php

namespace App\Livewire\Members;

use App\Models\Member;
use Illuminate\Auth\Access\AuthorizationException;
use Livewire\Component;

class ShareDetails extends Component
{
    public ?Member $member = null;
    public float $totalDeposited = 0.0;
    public float $totalDue = 0.0;

    public function mount(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->isMember()) {
            throw new AuthorizationException();
        }

        $this->member = $user->member;

        if (! $this->member) {
            abort(404, 'Member profile not found.');
        }

        $this->totalDeposited = (float) $this->member->deposits()->sum('total_amount');
        $this->totalDue = (float) $this->member->dueSummary()['total'];
    }

    public function render()
    {
        return view('livewire.members.share-details', [
            'member' => $this->member,
            'totalDeposited' => $this->totalDeposited,
        ])->layout('layouts.app');
    }
}
