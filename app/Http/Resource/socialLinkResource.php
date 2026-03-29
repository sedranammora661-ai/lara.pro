<?php

namespace App\Http\Resource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class socialLinkResource extends JsonResource{
    public function toArray($request): array
    {
        return [
            'id'=>$this->id,
            'platform'=>$this->platform,
            'url'=>$this->url,
            'is_active'=>$this->is_active,
            'created_at'=>$this->created_at,
            'updated_at'=>$this->updated_at,

        ];
    }
}
