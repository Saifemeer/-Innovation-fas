<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
   

    public function fetch()
    {
        return response()->json(Blog::latest()->get());
    }
    // Show single blog (frontend, if needed)
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        return view('frontend.blog-detail', compact('blog'));
    }

    // Admin: Blog list
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blogtable', compact('blogs'));
    }

public function create()
{
    return view("admin.blog");
}
    // Admin: Store blog
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'author' => 'required|string',
            'image' => 'nullable|image',
            'content' => 'required',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category' => $request->category,
            'author' => $request->author,
            'published_at' => now(),
            'image' => $imagePath,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully!');
    }

    // Admin: Edit form
    public function edit(Blog $blog)
    {
        return view('admin.blogupdate', compact('blog'));
    }

    // Admin: Update
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'author' => 'required|string',
            'image' => 'nullable|image',
            'content' => 'required',
        ]);

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        $blog->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category' => $request->category,
            'author' => $request->author,
            'image' => $imagePath,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    }

    // Admin: Delete
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully!');
    }
}

