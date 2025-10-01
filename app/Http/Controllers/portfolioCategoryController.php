<?php

namespace App\Http\Controllers;

use App\Models\PortfolioCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class PortfolioCategoryController extends Controller
{
    public function index()
    {
        $categories = PortfolioCategory::orderBy('name')->paginate(20);
        return view('admin.portfoliocategorytable', compact('categories'));
    }

    public function create()
    {
        return view('admin.portfoliocategory');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:portfolio_categories,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:portfolio_categories,slug'],
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) ?: Str::random(6);
            $base = $data['slug']; $i = 1;
            while (PortfolioCategory::withTrashed()->where('slug', $data['slug'])->exists()) {
                $data['slug'] = $base . '-' . $i++;
            }
        }

        PortfolioCategory::create($data);

        return Redirect::route('admin.PortfolioCategory.index')->with('success', 'Category created.');
    }

  public function update(Request $request, PortfolioCategory $category)
{
    $data = $request->validate([
        'name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('portfolio_categories', 'name')->ignore($category->id)
        ],
    ]);

    // ✅ Slug ko hamesha name se generate karo
    $data['slug'] = Str::slug($data['name']) ?: Str::random(6);

    // ✅ Unique slug ensure karo
    $base = $data['slug'];
    $i = 1;
    while (
        PortfolioCategory::where('slug', $data['slug'])
            ->where('id', '!=', $category->id)
            ->exists()
    ) {
        $data['slug'] = $base . '-' . $i++;
    }

    $category->update($data);

    return Redirect::route('admin.PortfolioCategory.index')->with('success', 'Category updated.');
}



    public function destroy(PortfolioCategory $category)
    {
        if (method_exists($category, 'items') && $category->items()->exists()) {
            return Redirect::route('admin.PortfolioCategory.index')->with('error', 'Cannot delete: category has items.');
        }

        $category->delete();
        return Redirect::route('admin.PortfolioCategory.index')->with('success', 'Category deleted.');
    }

    public function edit(PortfolioCategory $category)
{
    return view('admin.portfoliocategoryupdate', compact('category'));
}

}
