<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Footer;
use Illuminate\Support\Facades\Storage;

class FooterController extends Controller
{
    // index - table view
    public function index()
    {
        $footers = Footer::orderBy('sort_order')->paginate(15);
        return view('admin.footer', compact('footers'));
    }

    // show create form
    public function create()
    {
        return view('admin.footerfoam');
    }

    // store new
    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_name' => 'nullable|string|max:255',
            'tagline'    => 'nullable|string|max:255',
            'about'      => 'nullable|string',
            'address'    => 'nullable|string|max:255',
            'phone'      => 'nullable|string|max:50',
            'email'      => 'nullable|email|max:255',
            'facebook'   => 'nullable|url|max:255',
            'twitter'    => 'nullable|url|max:255',
            'instagram'  => 'nullable|url|max:255',
            'linkedin'   => 'nullable|url|max:255',
            'copyright'  => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            
            // note: is_active handled below
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('footers', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        Footer::create($data);

        return redirect()->route('admin.footer.index')->with('success', 'Footer created successfully.');
    }

    // show edit form
    public function edit(Footer $footer)
    {
        return view('admin.footeredit', compact('footer'));
    }

    // update
    public function update(Request $request, Footer $footer)
    {
        $data = $request->validate([
            'brand_name' => 'nullable|string|max:255',
            'tagline'    => 'nullable|string|max:255',
            'about'      => 'nullable|string',
            'address'    => 'nullable|string|max:255',
            'phone'      => 'nullable|string|max:50',
            'email'      => 'nullable|email|max:255',
            'facebook'   => 'nullable|url|max:255',
            'twitter'    => 'nullable|url|max:255',
            'instagram'  => 'nullable|url|max:255',
            'linkedin'   => 'nullable|url|max:255',
            'copyright'  => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
         ]);

        if ($request->hasFile('logo')) {
            // delete old
            if ($footer->logo) {
                Storage::disk('public')->delete($footer->logo);
            }
            $data['logo'] = $request->file('logo')->store('footers', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $footer->update($data);

        return redirect()->route('admin.footer.index')->with('success', 'Footer updated successfully.');
    }

    // delete
    public function destroy(Footer $footer)
    {
        if ($footer->logo) {
            Storage::disk('public')->delete($footer->logo);
        }
        $footer->delete();

        return back()->with('success', 'Footer deleted.');
    }
}
