<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function index()
    {
         $statistics = Statistic::all(); // 👈 variable name same as blade
    return view('admin.countourtable', compact('statistics'));
    }

    public function create()
    {
        return view('admin.countour');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'icon'=>'required',
            'value'=>'required|integer',
        ]);

        Statistic::create($request->all());

        return redirect()->route('admin.statistics.index')->with('success','Statistic Added');
    }

    public function edit(Statistic $statistic)
    {
        return view('admin.countourupdate', compact('statistic'));
    }

    public function update(Request $request, Statistic $statistic)
    {
        $request->validate([
            'title'=>'required',
            'icon'=>'required',
            'value'=>'required|integer',
        ]);

        $statistic->update($request->all());

        return redirect()->route('admin.statistics.index')->with('success','Statistic Updated');
    }

    public function destroy(Statistic $statistic)
    {
        $statistic->delete();
        return redirect()->route('admin.statistics.index')->with('success','Statistic Deleted');
    }
}