<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin \App\Models\Member
 */
class MemberResource extends JsonResource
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
            'user_id' => $this->user_id,
            'full_name' => $this->full_name,
            'nid' => $this->nid,
            'email' => $this->email,
            'mobile_number' => $this->mobile_number,
            'nominee_name' => $this->nominee_name,
            'nominee_nid' => $this->nominee_nid,
            'share' => (int) $this->share,
            'image' => $this->image,
            'image_url' => $this->image ? Storage::disk('public')->url($this->image) : null,
            'nominee_photo' => $this->nominee_photo,
            'nominee_photo_url' => $this->nominee_photo ? Storage::disk('public')->url($this->nominee_photo) : null,
            'deposits_count' => $this->when(isset($this->deposits_count), (int) $this->deposits_count),
            'total_deposited' => $this->when(isset($this->total_deposited), (float) $this->total_deposited),
            'due_total' => $this->when(isset($this->due_total), (float) $this->due_total),
            'due_months_count' => $this->when(isset($this->due_months_count), (int) $this->due_months_count),
            'created_at' => optional($this->created_at)?->toISOString(),
            'updated_at' => optional($this->updated_at)?->toISOString(),
            'user' => $this->whenLoaded('user', function () {
                return $this->user ? [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                    'role' => $this->user->role,
                ] : null;
            }),
        ];
    }
}
