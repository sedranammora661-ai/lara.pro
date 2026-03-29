<?php

namespace App\Http\Resource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class portfolioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'job_title' => $this->job_title,
            'bio' => $this->bio,
            'phone' => $this->phone,
            'linkedin' => $this->linkedin,
            'website' => $this->website,
            'github' => $this->github,
            'location' => $this->location,
            'is_published' => $this->is_published,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
