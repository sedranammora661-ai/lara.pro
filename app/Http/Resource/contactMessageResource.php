<?php

namespace App\Http\Resource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class contactMessageResource extends JsonResource{
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'email'=>$this->email,
            'subject'=>$this->subject,
            'message'=>$this->message,
            'is_read'=>$this->is_read,
            'created_at'=>$this->crreated_at,
            'updated_at'=>$this->updated_at
        ];
    }
}
