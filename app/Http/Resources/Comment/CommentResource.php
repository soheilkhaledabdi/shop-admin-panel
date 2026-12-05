<?php

namespace App\Http\Resources\Comment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $photo = $this->user?->profile_photo_path;

        return [
            'user' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
                'image' => $photo ? asset('storage/'.$photo) : null,
            ],
            'id' => $this->id,
            'comment' => $this->comment,
            'created_at' => $this->created_at,
            'rate' => $this->rate,
        ];
    }
}
