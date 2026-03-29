<?php
namespace App\Http\Resource;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class publicPortfolioResource extends JsonResource
{
    public function toArray(Request $request){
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
            'projects'=>projectResource::collection($this->whenLoaded('projects')),
            'services'=>servicesResource::collection($this->whenLoaded('services')),
            'skills'=>skillsResource::collection($this->whenLoaded('skills')),
            'experiences'=>experienceResource::collection($this->whenLoaded('experiences')),
            'socialLinks'=>socialLinkResource::collection($this->whenLoaded('socialLinks')),

            ];
    }
}
