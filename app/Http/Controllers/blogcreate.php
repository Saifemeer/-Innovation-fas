<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class blogcreate extends Controller
{
    public function adminCreate()
{
    return view("admin.blog");
}
}
