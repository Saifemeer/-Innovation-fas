<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use Illuminate\Http\Request;

class PricingPlanController extends Controller
{
    public function index()
    {
        $plans = PricingPlan::orderBy('sort_order')->paginate(10);
        return view('admin.pricingtable', compact('plans'));
    }

    public function create()
    {
        return view('admin.pricingfoam');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric',
            'yearly_price' => 'nullable|numeric',
            'features' => 'required',
        ]);

        PricingPlan::create([
            'name' => $request->name,
            'monthly_price' => $request->monthly_price,
            'yearly_price' => $request->yearly_price,
           'features' =>json_encode($request->features),
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.pricing.index')->with('success', 'Pricing plan added successfully.');
    }

    public function edit(PricingPlan $pricing)
    {
        return view('admin.pricingupdate', compact('pricing'));
    }

    public function update(Request $request, PricingPlan $pricing)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric',
            'yearly_price' => 'nullable|numeric',
            'features' => 'required',
        ]);

        $pricing->update([
            'name' => $request->name,
            'monthly_price' => $request->monthly_price,
            'yearly_price' => $request->yearly_price,
        'features' =>json_encode($request->features),
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.pricing.index')->with('success', 'Pricing plan updated.');
    }

    public function destroy(PricingPlan $pricing)
    {
        $pricing->delete();
        return back()->with('success', 'Plan deleted successfully.');
    }
}
