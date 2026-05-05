<?php

namespace App\Http\Controllers\Api\Admin;

use App\Exports\AllMembersExport;
use App\Http\Controllers\Controller;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function membersPdf(Request $request)
    {
        // Keep policy-based security (admin already protected by middleware)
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

    public function membersExcel(Request $request)
    {
        $this->authorize('viewAny', Member::class);

        return Excel::download(new AllMembersExport(), 'members-summary.xlsx');
    }
}