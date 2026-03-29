<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class socialLink extends Model
{
    protected $fillable=[
        'portfolio_id',
        'platform',
        'url',
        'is_active',
    ];
    public function casts()
    {
        return [
            'is_active'=>'boolean',
        ];
    }
    public function portfolio():BelongsTo
    {
        return $this->belongsTo(portfolio::class);
    }
}
