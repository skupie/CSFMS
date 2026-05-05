<?php

namespace App\Models;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'year',
        'month',
        'base_amount',
        'total_amount',
        'type',
        'deposited_at',
        'notes',
    ];

    protected $casts = [
        'deposited_at' => 'datetime',
        'base_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
