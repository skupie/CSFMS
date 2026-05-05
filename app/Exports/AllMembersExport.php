<?php

namespace App\Exports;

use App\Models\Member;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class AllMembersExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new AllMembersSummarySheet(),
            new AllMembersDueSheet(),
        ];
    }
}

class AllMembersSummarySheet implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle
{
    public function collection(): Collection
    {
        return Member::withCount('deposits')
            ->withSum('deposits as total_deposited', 'total_amount')
            ->orderBy('full_name')
            ->get()
            ->map(function (Member $member) {
                $dueSummary = $member->dueSummary();

                return [
                    'Member Name' => $member->full_name,
                    'Member Email' => $member->email,
                    'Member NID' => $member->nid,
                    'Mobile Number' => $member->mobile_number,
                    'Share Count' => $member->share,
                    'Nominee Name' => $member->nominee_name,
                    'Nominee NID' => $member->nominee_nid,
                    'Total Deposits' => number_format((float) ($member->total_deposited ?? 0), 2, '.', ''),
                    'Deposit Entries' => $member->deposits_count,
                    'Total Due Amount' => number_format((float) ($dueSummary['total'] ?? 0), 2, '.', ''),
                    'Due Months Count' => collect($dueSummary['months'] ?? [])->count(),
                    'Created At' => optional($member->created_at)->format('Y-m-d H:i:s'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Member Name',
            'Member Email',
            'Member NID',
            'Mobile Number',
            'Share Count',
            'Nominee Name',
            'Nominee NID',
            'Total Deposits',
            'Deposit Entries',
            'Total Due Amount',
            'Due Months Count',
            'Created At',
        ];
    }

    public function title(): string
    {
        return 'Summary';
    }
}

class AllMembersDueSheet implements FromCollection, WithHeadings, ShouldAutoSize, WithTitle
{
    public function collection(): Collection
    {
        return Member::orderBy('full_name')
            ->get()
            ->flatMap(function (Member $member) {
                $summary = $member->dueSummary();

                return collect($summary['months'] ?? [])->map(function (array $due) use ($member) {
                    return [
                        'Member Name' => $member->full_name,
                        'Year' => $due['year'],
                        'Month' => $this->monthLabel((int) $due['month']),
                        'Base Amount' => number_format((float) ($due['base_amount'] ?? 0), 2, '.', ''),
                        'Share Count' => $member->share,
                        'Due Amount' => number_format((float) ($due['amount'] ?? 0), 2, '.', ''),
                    ];
                });
            });
    }

    public function headings(): array
    {
        return [
            'Member Name',
            'Year',
            'Month',
            'Base Amount',
            'Share Count',
            'Due Amount',
        ];
    }

    public function title(): string
    {
        return 'Due Detail';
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
