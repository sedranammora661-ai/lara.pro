<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class skills extends Model
{
    protected $fillable =[
      'portfolio_id',
        'name',
        'level',
        'is_active',
    ];

    public function casts()
    {
      return[
          'is_active'=>'boolean',
      ];
    }

    public function portfolio():BelongsTo
    {
        return $this->belongsTo(portfolio::class);
    }
}
