<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepositResource;
use App\Mail\DepositRecorded;
use App\Models\Deposit;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class DepositController extends Controller
{
    protected array $types = ['cash', 'bkash', 'bank', 'due'];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['nullable', 'integer', 'exists:members,id'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:'.(int) Carbon::now()->addYears(1)->year],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $memberId = $validated['member_id'] ?? null;
        $year = $validated['year'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 12);

        $depositsQuery = Deposit::query()
            ->with('member')
            ->when($memberId, fn ($query) => $query->where('member_id', $memberId))
            ->when($year, fn ($query) => $query->where('year', $year))
            ->orderByDesc('year')
            ->orderByDesc('month');

        $filteredTotal = (float) (clone $depositsQuery)->sum('total_amount');
        $deposits = $depositsQuery->paginate($perPage);

        $availableYears = Deposit::query()
            ->when($memberId, fn ($query) => $query->where('member_id', $memberId))
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->values()
            ->all();

        return DepositResource::collection($deposits)->additional([
            'summary' => [
                'overall_total' => (float) Deposit::sum('total_amount'),
                'filtered_total' => $filteredTotal,
                'available_years' => $availableYears,
            ],
        ]);
    }

    public function show(Deposit $deposit): JsonResponse
    {
        $deposit->load('member');

        return response()->json([
            'deposit' => new DepositResource($deposit),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:'.(int) Carbon::now()->addYears(1)->year],
            'month' => [
                'required',
                'integer',
                'min:1',
                'max:14',
                Rule::unique('deposits')
                    ->where('member_id', $request->input('member_id'))
                    ->where('year', $request->input('year')),
            ],
            'base_amount' => ['required', 'numeric', 'min:0.01'],
            'type' => ['required', Rule::in($this->types)],
            'deposited_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $member = Member::findOrFail((int) $validated['member_id']);
        $createdDeposit = null;

        DB::transaction(function () use (&$createdDeposit, $validated, $member) {
            $depositMoment = ! empty($validated['deposited_at'])
                ? Carbon::parse($validated['deposited_at'], 'Asia/Dhaka')
                : Carbon::now('Asia/Dhaka');

            $createdDeposit = Deposit::create([
                'member_id' => $member->id,
                'year' => (int) $validated['year'],
                'month' => (int) $validated['month'],
                'base_amount' => (float) $validated['base_amount'],
                'total_amount' => $this->calculateTotalAmount((float) $validated['base_amount'], $member),
                'type' => $validated['type'],
                'deposited_at' => $depositMoment->clone()->timezone('UTC'),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        $createdDeposit->load('member');

        if ($createdDeposit->member?->email) {
            try {
                Mail::to($createdDeposit->member->email)->queue(new DepositRecorded($createdDeposit));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return response()->json([
            'message' => __('Deposit created successfully.'),
            'deposit' => new DepositResource($createdDeposit),
        ], 201);
    }

    public function update(Request $request, Deposit $deposit): JsonResponse
    {
        $validated = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:'.(int) Carbon::now()->addYears(1)->year],
            'month' => [
                'required',
                'integer',
                'min:1',
                'max:14',
                Rule::unique('deposits')
                    ->where('member_id', $request->input('member_id'))
                    ->where('year', $request->input('year'))
                    ->ignore($deposit->id),
            ],
            'base_amount' => ['required', 'numeric', 'min:0.01'],
            'type' => ['required', Rule::in($this->types)],
            'deposited_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $member = Member::findOrFail((int) $validated['member_id']);

        DB::transaction(function () use ($deposit, $validated, $member) {
            $depositMoment = ! empty($validated['deposited_at'])
                ? Carbon::parse($validated['deposited_at'], 'Asia/Dhaka')
                : Carbon::now('Asia/Dhaka');

            $deposit->update([
                'member_id' => $member->id,
                'year' => (int) $validated['year'],
                'month' => (int) $validated['month'],
                'base_amount' => (float) $validated['base_amount'],
                'total_amount' => $this->calculateTotalAmount((float) $validated['base_amount'], $member),
                'type' => $validated['type'],
                'deposited_at' => $depositMoment->clone()->timezone('UTC'),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        $deposit->refresh()->load('member');

        return response()->json([
            'message' => __('Deposit updated successfully.'),
            'deposit' => new DepositResource($deposit),
        ]);
    }

    public function destroy(Deposit $deposit): JsonResponse
    {
        $deposit->delete();

        return response()->json([
            'message' => __('Deposit deleted successfully.'),
        ]);
    }

    protected function calculateTotalAmount(float $baseAmount, Member $member): float
    {
        return $baseAmount * max(1, (int) $member->share);
    }
}
