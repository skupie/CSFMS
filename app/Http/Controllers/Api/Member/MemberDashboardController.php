<?php

namespace App\Http\Controllers\Api\Member;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use App\Support\DepositMonthLabel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MemberDashboardController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $member = $this->resolveMember($request);

        $member->loadCount('deposits')
            ->loadSum('deposits as total_deposited', 'total_amount');

        return response()->json([
            'member' => new MemberResource($member),
        ]);
    }

    public function ledger(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:1', 'max:'.(int) Carbon::now()->addYears(1)->year],
        ]);

        $member = $this->resolveMember($request);

        $latestYear = $member->deposits()->max('year');
        $selectedYear = (int) ($validated['year'] ?? $latestYear ?? Carbon::now()->year);

        $yearDeposits = $member
            ->deposits()
            ->where('year', $selectedYear)
            ->get();

        $depositsByMonth = $yearDeposits->groupBy('month');
        $dueSummary = $member->dueSummary($selectedYear, $yearDeposits);

        $months = array_merge(range(1, 12), [13, 14]);
        $monthlyData = collect($months)
            ->map(function (int $month) use ($depositsByMonth) {
                $monthDeposits = $depositsByMonth->get($month, collect());

                return [
                    'month' => $month,
                    'label' => DepositMonthLabel::resolve($month),
                    'total' => (float) $monthDeposits->sum('total_amount'),
                    'entries' => $monthDeposits->map(function ($deposit) {
                        return [
                            'id' => $deposit->id,
                            'base_amount' => (float) $deposit->base_amount,
                            'total_amount' => (float) $deposit->total_amount,
                            'type' => $deposit->type,
                            'deposited_at' => optional($deposit->deposited_at)?->toISOString(),
                            'deposited_at_local' => optional($deposit->deposited_at)?->clone()->timezone('Asia/Dhaka')->format('Y-m-d H:i'),
                            'notes' => $deposit->notes,
                        ];
                    })->all(),
                ];
            })
            ->filter(fn (array $month) => ! empty($month['entries']))
            ->values()
            ->all();

        $availableYears = $member
            ->deposits()
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->values()
            ->all();

        return response()->json([
            'year' => $selectedYear,
            'available_years' => $availableYears,
            'monthly_data' => $monthlyData,
            'year_total' => (float) collect($monthlyData)->sum('total'),
            'lifetime_total' => (float) $member->deposits()->sum('total_amount'),
            'due_summary' => [
                'total' => (float) $dueSummary['total'],
                'months' => $dueSummary['months'],
            ],
        ]);
    }

    public function dueSummary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:1', 'max:'.(int) Carbon::now()->addYears(1)->year],
        ]);

        $member = $this->resolveMember($request);
        $year = $validated['year'] ?? null;

        $summary = $member->dueSummary($year);
        $summary['months'] = collect($summary['months'])
            ->sortBy(fn ($entry) => sprintf('%04d-%02d', $entry['year'], $entry['month']))
            ->values()
            ->all();

        $allSummary = $member->dueSummary();
        $availableYears = collect($allSummary['months'])
            ->pluck('year')
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        return response()->json([
            'selected_year' => $year,
            'available_years' => $availableYears,
            'summary' => [
                'total' => (float) $summary['total'],
                'months' => $summary['months'],
            ],
        ]);
    }

    
        public function shareDetails(Request $request): JsonResponse
        {
          $member = $this->resolveMember($request);

    $member->loadCount('deposits')
        ->loadSum('deposits as total_deposited', 'total_amount');

    // NOTE:
    // - Your DB only has nominee_name + nominee_nid + nominee_photo fields.
    // - phone/relation/address are not in the members table, so we return null.
    // - Android shows "-" when null, but name/nid/photo will now appear.

    return response()->json([
        'member' => new MemberResource($member),

        'share' => [
            'share_no'      => (int) ($member->share ?? 0),
            // If your business rule is different (e.g. share_no * 1000),
            // change this line accordingly.
            'share_amount'  => (float) ($member->share ?? 0),
            'total_deposit' => (float) ($member->total_deposited ?? 0),
            'created_at'    => optional($member->created_at)?->toISOString(),
        ],

        'nominee' => [
            'name'     => $member->nominee_name,
            'phone'    => null,
            'relation' => null,
            'nid'      => $member->nominee_nid,
            'address'  => null,
            'photo'    => $member->nominee_photo
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($member->nominee_photo)
                : null,
        ],
    ]);
}

    protected function resolveMember(Request $request): Member
    {
        $member = $request->user()?->member;

        if (! $member) {
            abort(404, 'Member profile not found.');
        }

        return $member;
    }
}
