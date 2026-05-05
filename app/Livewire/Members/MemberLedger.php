<?php

namespace App\Livewire\Members;

use App\Models\Member;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Livewire\Component;

class MemberLedger extends Component
{
    public ?Member $member = null;
    public ?int $selectedYear = null;
    public array $monthlyData = [];
    public float $yearTotal = 0.0;
    public float $lifetimeTotal = 0.0;
    public array $dueSummary = ['total' => 0.0, 'months' => []];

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

        $latestYear = $this->member->deposits()->max('year');
        $this->selectedYear = $latestYear ?? Carbon::now()->year;

        $this->hydrateLedger();
    }

    public function updatedSelectedYear($value): void
    {
        $this->selectedYear = (int) $value;
        $this->hydrateLedger();
    }

    public function render()
    {
        $years = $this->member
            ->deposits()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->all();

        return view('livewire.members.member-ledger', [
            'years' => $years,
        ])->layout('layouts.app');
    }

    protected function hydrateLedger(): void
    {
        if (! $this->member) {
            return;
        }

        $yearDeposits = $this->member
            ->deposits()
            ->where('year', $this->selectedYear)
            ->get();

        $depositsByMonth = $yearDeposits->groupBy('month');

        $this->dueSummary = $this->member->dueSummary($this->selectedYear, $yearDeposits);

        $months = array_merge(range(1, 12), [13, 14]);

        $this->monthlyData = collect($months)
            ->map(function ($month) use ($depositsByMonth) {
                $monthDeposits = $depositsByMonth->get($month, collect());

                return [
                    'month' => $month,
                    'label' => $this->monthLabel($month),
                    'total' => (float) $monthDeposits->sum('total_amount'),
                    'entries' => $monthDeposits->map(function ($deposit) {
                        return [
                            'base_amount' => (float) $deposit->base_amount,
                            'total_amount' => (float) $deposit->total_amount,
                            'type' => $deposit->type,
                            'deposited_at' => optional($deposit->deposited_at)
                                ? $deposit->deposited_at->clone()->timezone('Asia/Dhaka')->format('Y-m-d H:i')
                                : null,
                        ];
                    })->all(),
                ];
            })
            ->filter(fn ($month) => ! empty($month['entries']))
            ->values()
            ->toArray();

        $this->yearTotal = array_reduce($this->monthlyData, fn ($carry, $month) => $carry + $month['total'], 0.0);

        $this->lifetimeTotal = (float) $this->member->deposits()->sum('total_amount');
    }

    public function monthLabel(int $month): string
    {
        return match ($month) {
            13 => __('Yearly Payment 1'),
            14 => __('Yearly Payment 2'),
            default => Carbon::create(null, max(1, min(12, $month)), 1)->format('F'),
        };
    }
}
