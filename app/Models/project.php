<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class project extends Model
{
    protected $fillable=[
        'portfolio_id',
        'title',
        'description',
        'slug',
        'project_url',
        'image',
        'is_active'
    ];

    protected function casts():array
    {
        return [
            'is_active'=>'boolean'
        ];
    }
    public function portfolio():BelongsTo
    {
        return $this->belongsTo(portfolio::class);
    }
}
