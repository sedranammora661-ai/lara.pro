<?php

namespace App\Http\Resource;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class skillsResource extends JsonResource
{
 public function toArray(Request $request): array
 {
     return [
         'id'=>$this->id,
         'name'=>$this->name,
         'level'=>$this->level,
         'is_active'=>$this->is_active,
         'created_at'=>$this->created_at,
         'updated_at'=>$this->updated_at,
     ];
 }
}
