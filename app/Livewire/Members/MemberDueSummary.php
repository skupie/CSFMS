<?php

namespace App\Livewire\Members;

use App\Models\Member;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Livewire\Component;

class MemberDueSummary extends Component
{
    public ?Member $member = null;
    public array $dueSummary = ['total' => 0.0, 'months' => []];
    public ?int $selectedYear = null;
    public array $availableYears = [];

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

        $this->refreshSummary();
    }

    public function updatedSelectedYear($value): void
    {
        $this->selectedYear = $value !== '' ? (int) $value : null;
        $this->refreshSummary();
    }

    public function monthLabel(int $month): string
    {
        return match ($month) {
            13 => __('Yearly Payment 1'),
            14 => __('Yearly Payment 2'),
            default => Carbon::create(null, max(1, min(12, $month)), 1)->format('F'),
        };
    }

    public function render()
    {
        return view('livewire.members.member-due-summary', [
            'member' => $this->member,
            'dueSummary' => $this->dueSummary,
            'availableYears' => $this->availableYears,
            'selectedYear' => $this->selectedYear,
        ])->layout('layouts.app');
    }

    protected function refreshSummary(): void
    {
        $summary = $this->member->dueSummary($this->selectedYear);
        $summary['months'] = collect($summary['months'])
            ->sortBy(fn ($entry) => sprintf('%04d-%02d', $entry['year'], $entry['month']))
            ->values()
            ->all();

        $this->dueSummary = $summary;

        $allSummary = $this->member->dueSummary();
        $this->availableYears = collect($allSummary['months'])
            ->pluck('year')
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }
}
