<?php

namespace App\Exports;

use App\Models\Member;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MemberDepositsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function __construct(
        protected Member $member,
        protected ?int $year = null,
    ) {}

    public function collection(): Collection
    {
        $deposits = $this->member
            ->deposits()
            ->when($this->year, fn ($query) => $query->where('year', $this->year))
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($deposit) {
                $monthName = $this->monthLabel((int) $deposit->month);

                return collect([
                    'Member' => $this->member->full_name,
                    'Year' => $deposit->year,
                    'Month' => $monthName,
                    'Share Count' => $this->member->share,
                    'Base Amount' => number_format((float) $deposit->base_amount, 2, '.', ''),
                    'Total Amount' => number_format((float) $deposit->total_amount, 2, '.', ''),
                    'Deposit Type' => ucfirst($deposit->type),
                    'Deposited At' => optional($deposit->deposited_at)
                        ? $deposit->deposited_at->clone()->timezone('Asia/Dhaka')->format('Y-m-d H:i:s')
                        : null,
                ]);
            });

        $dueSummary = $this->member->dueSummary($this->year);

        $dueRows = collect($dueSummary['months'])->map(function ($due) {
            return collect([
                'Member' => $this->member->full_name,
                'Year' => $due['year'],
                'Month' => $this->monthLabel((int) $due['month']),
                'Share Count' => $this->member->share,
                'Base Amount' => number_format((float) $due['base_amount'], 2, '.', ''),
                'Total Amount' => number_format((float) $due['amount'], 2, '.', ''),
                'Deposit Type' => 'Due',
                'Deposited At' => null,
            ]);
        });

        return $deposits->concat($dueRows);
    }

    public function headings(): array
    {
        return [
            'Member',
            'Year',
            'Month',
            'Share Count',
            'Base Amount',
            'Total Amount',
            'Deposit Type',
            'Deposited At',
        ];
    }

    protected function monthLabel(int $month): string
    {
        return match ($month) {
            13 => 'Yearly Payment 1',
            14 => 'Yearly Payment 2',
            default => \Carbon\Carbon::create(null, max(1, min(12, $month)), 1)->format('F'),
        };
    }
}
