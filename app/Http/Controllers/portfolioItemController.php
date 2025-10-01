<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use App\Models\PortfolioCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioItemController extends Controller
{
   public function index()
{
    $items = PortfolioItem::with('category')->orderBy('id', 'desc')->paginate(10);
    $categories = PortfolioCategory::orderBy('name')->get();
    return view('admin.portfolioitemtable', compact('items', 'categories'));
}

    public function create()
    {
        $categories = PortfolioCategory::orderBy('name')->get();
        return view('admin.portfolioitem', compact('categories'));
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'category_id' => ['required', 'exists:portfolio_categories,id'],
        'title' => ['required', 'string', 'max:255'],
        'slug' => ['nullable', 'string', 'max:255', 'unique:portfolio_items,slug'],
        'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
        'description' => ['nullable', 'string'],
        'project_url' => ['nullable', 'url'],
    ]);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        if ($file->isValid()) {
            $data['image'] = $file->store('portfolio', 'public');
        } else {
            return back()->withErrors(['image' => 'Uploaded file is not valid']);
        }
    }

    if (empty($data['slug'])) {
        $data['slug'] = Str::slug($data['title']);
    }

    PortfolioItem::create($data);

    return redirect()->route('admin.PortfolioItem.index')->with('success', 'Portfolio Item created.');
}


    public function edit(PortfolioItem $item)
    {
        $categories = PortfolioCategory::orderBy('name')->get();
        return view('admin.portfolioitemupdate', compact('item', 'categories'));
    }

  public function update(Request $request, PortfolioItem $item)
{
    $data = $request->validate([
        'category_id' => ['required', 'exists:portfolio_categories,id'],
        'title' => ['required', 'string', 'max:255'],
        'slug' => ['nullable', 'string', 'max:255', Rule::unique('portfolio_items', 'slug')->ignore($item->id)],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        'description' => ['nullable', 'string'],
        'project_url' => ['nullable', 'url'],
    ]);

    // Handle image update
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('portfolio', 'public');
    }

    // Automatically generate slug from title if slug not provided
    if (empty($data['slug']) || $data['slug'] === $item->slug) {
        $data['slug'] = Str::slug($data['title']);

        // Ensure slug is unique
        $count = PortfolioItem::where('slug', $data['slug'])->where('id', '!=', $item->id)->count();
        if ($count > 0) {
            $data['slug'] .= '-' . time(); // simple way to make it unique
        }
    }

    $item->update($data);

    return Redirect::route('admin.PortfolioItem.index')->with('success', 'Portfolio Item updated.');
}


    public function destroy(PortfolioItem $item)
    {
        $item->delete();
        return Redirect::route('admin.PortfolioItem.index')->with('success', 'Portfolio Item deleted.');
    }
}

