<?php

namespace App\Http\Resource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class experienceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'=>$this->id,
            'job_title'=>$this->job_title,
            'company_name'=>$this->company_name,
            'description'=>$this->description,
            'start_date'=>$this->start_date,
            'end_date'=>$this->end_date,
            'is_current'=>$this->is_current,
            'is_active'=>$this->is_active,
            'created_at'=>$this->created_at,
            'updated_at'=>$this->updated_at,
        ];
    }
}
