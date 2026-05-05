<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Member extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'image',
        'full_name',
        'nid',
        'email',
        'mobile_number',
        'nominee_name',
        'nominee_nid',
        'nominee_photo',
        'share',
    ];

    /**
     * Member owner.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Deposits belonging to the member.
     */
    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    /**
     * Calculate due months and totals for the member.
     */
    public function dueSummary(?int $year = null, ?Collection $deposits = null): array
    {
        $now = Carbon::now('Asia/Dhaka');
        $nowYear = (int) $now->year;

        $depositsCollection = $deposits
            ? $deposits->filter(fn ($deposit) => $deposit->month >= 1 && $deposit->month <= 12 && ($year === null || (int) $deposit->year === (int) $year))
            : $this->deposits()
                ->whereBetween('month', [1, 12])
                ->when($year, fn ($query) => $query->where('year', $year))
                ->get();

        $grouped = $depositsCollection->groupBy(function ($deposit) {
            return sprintf('%d-%02d', (int) $deposit->year, (int) $deposit->month);
        });

        if ($year !== null) {
            $yearInt = (int) $year;

            if ($yearInt < 1 || $yearInt > $nowYear) {
                return ['total' => 0.0, 'months' => []];
            }

            $startYear = $endYear = $yearInt;
        } else {
            $potentialStartYears = collect([
                $this->created_at?->year,
                $depositsCollection->min('year'),
            ])->filter(fn ($value) => $value !== null && (int) $value > 0);

            $startYear = $potentialStartYears->isNotEmpty() ? (int) $potentialStartYears->min() : $nowYear;
            $startYear = max(1, min($startYear, $nowYear));
            $endYear = $nowYear;
        }

        $dueMonths = [];
        $total = 0.0;

        for ($yearCursor = $startYear; $yearCursor <= $endYear; $yearCursor++) {
            $firstMonth = 1;

            $lastMonth = 12;
            if ($yearCursor === $nowYear) {
                $lastMonth = min($lastMonth, (int) $now->month);
            }

            if ($lastMonth < $firstMonth) {
                continue;
            }

            for ($month = $firstMonth; $month <= $lastMonth; $month++) {
                if ($month === 13 || $month === 14) {
                    continue;
                }

                if ($yearCursor === 2023 && $month <= 4) {
                    continue;
                }

                $key = sprintf('%d-%02d', $yearCursor, $month);

                if ($grouped->has($key)) {
                    continue;
                }

                $baseAmount = $this->dueBaseAmountFor($yearCursor, $month);
                $amount = $baseAmount * max(1, (int) $this->share);
                $dueMonths[] = [
                    'year' => $yearCursor,
                    'month' => $month,
                    'base_amount' => (float) $baseAmount,
                    'amount' => (float) $amount,
                ];
                $total += $amount;
            }
        }

        return [
            'total' => $total,
            'months' => $dueMonths,
        ];
    }

    protected function dueBaseAmountFor(int $year, int $month): float
    {
        if ($year < 2025) {
            return 2000.0;
        }

        if ($year === 2025 && $month < 5) {
            return 2000.0;
        }

        return 3000.0;
    }
}
