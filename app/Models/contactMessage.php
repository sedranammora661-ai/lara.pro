<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class contactMessage extends Model
{
    protected $fillable=[
        'portfolio_id',
        'name',
        'email',
        'subject',
        'message',
        "is_read",
    ];
    public function casts()
    {
        return [
            "is_read"=>'boolean',
        ];
    }
    public function portfolio():BelongsTo
    {
        return $this->belongsTo(portfolio::class);
    }
}
