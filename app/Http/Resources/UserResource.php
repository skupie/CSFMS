<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'profile_photo_url' => $this->profile_photo_url,
            'email_verified_at' => optional($this->email_verified_at)?->toISOString(),
            'member' => $this->whenLoaded('member', function () {
                return $this->member ? new MemberResource($this->member) : null;
            }),
        ];
    }
}
