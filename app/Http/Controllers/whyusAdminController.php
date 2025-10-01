<?php

namespace App\Http\Controllers;

use App\Models\WhyChooseUs;
use Illuminate\Http\Request;

class whyusAdminController extends Controller
{
    public function index()
    {
        $items = WhyChooseUs::orderBy('sort_order')->get();
        return view('admin.whyustable', compact('items'));
    }

    public function create()
    {
        return view('admin.whyus');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        WhyChooseUs::create($validated);
        return redirect()->route('admin.why-us.index')
            ->with('success', 'Item created successfully!');
    }

    public function edit(WhyChooseUs $whyChooseUs)
    {
        return view('admin.whyusupdate', compact('whyChooseUs'));
    }

    public function update(Request $request, WhyChooseUs $whyChooseUs)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $whyChooseUs->update($validated);
        return redirect()->route('admin.why-us.index')
            ->with('success', 'Item updated successfully!');
    }

    public function destroy(WhyChooseUs $whyChooseUs)
    {
        $whyChooseUs->delete();
        return redirect()->route('admin.why-us.index')
            ->with('success', 'Item deleted successfully!');
    }
}
