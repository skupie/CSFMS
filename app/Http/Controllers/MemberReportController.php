<?php

namespace App\Http\Controllers;

use App\Exports\AllMembersExport;
use App\Exports\MemberDepositsExport;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class MemberReportController extends Controller
{
    public function exportPdf(Request $request, Member $member)
    {
        $this->authorize('viewReports', $member);

        $year = $request->integer('year');

        $deposits = $member->deposits()
            ->when($year, fn ($query) => $query->where('year', $year))
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $total = $deposits->sum('total_amount');
        $dueSummary = $member->dueSummary($year);

        $pdf = Pdf::loadView('reports.member-deposits', [
            'member' => $member,
            'deposits' => $deposits,
            'year' => $year,
            'total' => $total,
            'dueSummary' => $dueSummary,
            'monthLabel' => fn (int $month) => $this->monthLabel($month),
        ]);

        $fileName = Str::slug($member->full_name.'-deposits') . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportExcel(Request $request, Member $member)
    {
        $this->authorize('viewReports', $member);

        $year = $request->integer('year');
        $fileName = Str::slug($member->full_name.'-deposits') . '.xlsx';

        return Excel::download(new MemberDepositsExport($member, $year), $fileName);
    }

    public function exportAllPdf(Request $request)
    {
        $this->authorize('viewAny', Member::class);

        $members = Member::withCount('deposits')
            ->withSum('deposits as total_deposited', 'total_amount')
            ->orderBy('full_name')
            ->get()
            ->map(function (Member $member) {
                $dueSummary = $member->dueSummary();
                $member->due_total = $dueSummary['total'];
                $member->due_months = collect($dueSummary['months'])->values()->all();

                return $member;
            });

        $pdf = Pdf::loadView('reports.members-summary', [
            'members' => $members,
        ]);

        return $pdf->download('members-summary.pdf');
    }

    public function exportAllExcel(Request $request)
    {
        $this->authorize('viewAny', Member::class);

        return Excel::download(new AllMembersExport(), 'members-summary.xlsx');
    }

    protected function monthLabel(int $month): string
    {
        return match ($month) {
            13 => __('Yearly Payment 1'),
            14 => __('Yearly Payment 2'),
            default => Carbon::create(null, max(1, min(12, $month)), 1)->format('F'),
        };
    }
}
