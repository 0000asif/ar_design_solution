<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }
    public function create()
    {
        return view('admin.blogs.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
        ]);



        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('blog'), $imageName);
            $imagePath = 'blog/' . $imageName;
        }

        Blog::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'sub_title' => $request->sub_title,
            'image' => $imagePath,
            'short_description' => $request->short_description,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Blog created successfully!');
    }



    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $blog->image;

        if ($request->hasFile('image')) {

            if ($blog->image && file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('blog'), $imageName);
            $imagePath = 'blog/' . $imageName;
        }

        $blog->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'sub_title' => $request->sub_title,
            'image' => $imagePath,
            'short_description' => $request->short_description,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Blog Updated successfully!');
    }

    public function destroy(Blog $blog)
    {
        $image = $blog->image;

        if ($image && file_exists(public_path($image))) {
            unlink(public_path($image));
        }

        $blog->delete();


        return redirect()->back()->with('success', 'Blog deleted successfully!');
    }
}
