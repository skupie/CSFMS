<?php

namespace App\Http\Resources;

use App\Support\DepositMonthLabel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Deposit
 */
class DepositResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'member_id' => $this->member_id,
            'year' => (int) $this->year,
            'month' => (int) $this->month,
            'month_label' => DepositMonthLabel::resolve((int) $this->month),
            'base_amount' => (float) $this->base_amount,
            'total_amount' => (float) $this->total_amount,
            'type' => $this->type,
            'notes' => $this->notes,
            'deposited_at' => optional($this->deposited_at)?->toISOString(),
            'deposited_at_local' => optional($this->deposited_at)?->clone()->timezone('Asia/Dhaka')->format('Y-m-d H:i'),
            'created_at' => optional($this->created_at)?->toISOString(),
            'updated_at' => optional($this->updated_at)?->toISOString(),
            'member' => $this->whenLoaded('member', function () {
                return $this->member ? [
                    'id' => $this->member->id,
                    'full_name' => $this->member->full_name,
                    'email' => $this->member->email,
                    'share' => (int) $this->member->share,
                ] : null;
            }),
        ];
    }
}
