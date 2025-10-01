<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'title',
        'description',
        'image',
        'social_link',
        'sort_order',
        'is_active',
    ];

    // helper to get image URL (use in blade: $member->image_url)
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null; // or return asset('path/to/default.jpg');
        }

        return asset('storage/' . $this->image);
    }
}
