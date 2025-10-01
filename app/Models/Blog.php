<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
  protected $fillable = [
        'title', 'slug', 'category', 'author', 'published_at', 'image', 'content'
    ];
}
