<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;

class portfolio extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'job_title',
        'bio',
        'phone',
        'linkedin',
        'website',
        'github',
        'location',
        'is_published',

    ];
    protected function casts()
    {
        return [
            'is_published' => 'boolean',
        ];
    }
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function projects(): HasMany
    {
     return $this->hasMany(Project::class);
    }

    public function services(): HasMany
    {
     return $this->hasMany(services::class);
    }

    public function skills(): HasMany
    {
     return $this->hasMany(skills::class);
    }
    public function experiences(): HasMany{
        return $this->hasMany(experiences::class);
    }
    public function socialLinks(): HasMany
    {
      return $this->hasMany(socialLink::class);
    }

    public function contactMessages(): HasMany{
        return $this->hasMany(contactMessage::class);
    }
}
