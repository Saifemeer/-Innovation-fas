<?php

namespace App\Http\Controllers;

use App\Models\Build;
use Illuminate\Http\Request;

class BuildController extends Controller
{
    public function index()
    {
        $builds = Build::latest()->get();
        return view('build.index', compact('builds'));
    }

    public function create()
    {
        return view('build.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required',
        ]);

        Build::create($request->all());

        return redirect()->route('admin.builds.index')->with('success','Message submitted successfully!');
    }

    public function edit(Build $build)
    {
        return view('build.edit', compact('build'));
    }

    public function update(Request $request, Build $build)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'message'=>'required',
        ]);

        $build->update($request->all());

        return redirect()->route('admin.builds.index')->with('success','Message updated successfully!');
    }

    public function destroy(Build $build)
    {
        $build->delete();
        return redirect()->route('admin.builds.index')->with('success','Message deleted successfully!');
    }
}
