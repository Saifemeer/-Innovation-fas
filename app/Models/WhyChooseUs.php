<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyChooseUs extends Model
{
    protected $fillable = [
      'title','icon','short_description','sort_order','is_active'
    ];
}
