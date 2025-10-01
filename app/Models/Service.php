<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
     protected $fillable = [
      'title','slug','icon','short_description',
      'button_text','button_url','is_active','sort_order'
    ];
    protected $casts = ['is_active'=>'boolean'];
    public function scopeActive($q){ return $q->where('is_active', true); }
}
