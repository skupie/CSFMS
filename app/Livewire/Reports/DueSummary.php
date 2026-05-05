<?php

namespace App\Livewire\Reports;

use App\Models\Member;
use Illuminate\Auth\Access\AuthorizationException;
use Livewire\Component;
use Livewire\WithPagination;

class DueSummary extends Component
{
    use WithPagination;

    public string $search = '';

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

    public function render()
    {
        $members = Member::query()
            ->with(['deposits' => fn ($query) => $query->whereBetween('month', [1, 12])])
            ->when($this->search, function ($query) {
                $term = '%' . trim($this->search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('full_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('nid', 'like', $term);
                });
            })
            ->orderBy('full_name')
            ->paginate(10);

        $items = $members->through(function (Member $member) {
            $summary = $member->dueSummary(null, $member->deposits);

            return [
                'member' => $member,
                'due_total' => $summary['total'],
                'due_months' => collect($summary['months'])->count(),
            ];
        });

        return view('livewire.reports.due-summary', [
            'items' => $items,
        ])->layout('layouts.app');
    }
}
