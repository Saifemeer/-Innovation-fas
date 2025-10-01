<?php

namespace App\Http\Controllers;

use App\Models\Statistic;
use Illuminate\Http\Request;

class countouruser extends Controller
{
  public function showCounters()
{
    $stats = Statistic::all();
    return view('user.countour', compact('stats')); // ✅ frontend view
}
}
