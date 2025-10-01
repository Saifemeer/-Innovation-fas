<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminServiesController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')
            ->orderByDesc('id')
            ->get(); // agar pagination chahiye to ->paginate(10);

        return view('admin.serviestable', compact('services'));
    }

    public function create()
    {
        return view('admin.servies');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'required|string|max:255|unique:services,slug',
            'icon'              => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            // 'button_text'       => 'nullable|string|max:50',
            // 'button_url'        => 'nullable|string|max:255',
            'sort_order'        => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Service::create($validated);

        return redirect()
            ->route('admin.servies.index')
            ->with('success', 'Service added successfully!');
    }

    // EDIT
    public function edit(Service $service)
    {
        return view('admin.serviesupdate', compact('service'));
    }

    // UPDATE
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => [
                'required',
                'string',
                'max:255',
                Rule::unique('services', 'slug')->ignore($service->id),
            ],
            'icon'              => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            // 'button_text'       => 'nullable|string|max:50',
            // 'button_url'        => 'nullable|string|max:255',
            'sort_order'        => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $service->update($validated);

        return redirect()
            ->route('admin.servies.index')
            ->with('success', 'Service updated successfully!');
    }

    // DELETE
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('admin.servies.index')
            ->with('success', 'Service deleted successfully!');
    }

    // USER SHOW (by slug)
   public function show($slug)
{
    $service = Service::where('slug', $slug)->firstOrFail();
    return view('user.show', compact('service'));
}
}