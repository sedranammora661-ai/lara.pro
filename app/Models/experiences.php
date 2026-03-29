<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class experiences extends Model
{
    protected $fillable=[
        'portfolio_id',
        'job_title',
        'company_name',
        'description',
        'start_date',
        'end_date',
        'is_current',
        'is_active',
    ];

    protected function casts()
    {
       return [
           'start_end'=>'date',
           'end_date'=>'date',
           'is_active'=>'boolean',
           'is_current'=>'boolean'
       ] ;
    }
    public function portfolio():BelongsTo{

        return $this->belongsTo(portfolio::class);
    }
}
