<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class services extends Model
{
    protected $fillable =
        [    'portfolio_id',
            'description',
            'title',
            'is_active'
        ];

    protected function casts():array
    {
       return [
           'is_active' => 'boolean'
       ] ;
    }

    public function portfolio():belongsTo
    {
        return $this->belongsTo(portfolio::class);
    }
}
