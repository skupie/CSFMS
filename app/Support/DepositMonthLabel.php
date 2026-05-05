<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class DepositMonthLabel
{
    public static function resolve(int $month): string
    {
        return match ($month) {
            13 => __('Yearly Payment 1'),
            14 => __('Yearly Payment 2'),
            default => Carbon::create(null, max(1, min(12, $month)), 1)->format('F'),
        };
    }
}
