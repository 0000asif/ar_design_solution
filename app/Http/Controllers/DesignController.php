<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Design;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DesignController extends Controller
{
    /**
     * Display a listing of the designs.
     */
    public function index()
    {
        $designs = Design::with('category')->latest()->get();
        return view('admin.designs.index', compact('designs'));
    }

    /**
     * Show the form for creating a new design.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.designs.form', compact('categories'));
    }

    /**
     * Store a newly created design in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'dis_price' => 'nullable|numeric|min:0',
            'features' => 'required|string',
            'tag' => 'required|string|max:255',
        ]);

        // Handle slug
        $slug = Str::slug($validated['title']);

        if (Design::where('slug', $slug)->exists()) {
            $slug .= '-' . uniqid();
        }

        // Process features (comma-separated to array)
        $features = $request->features ?
            array_map('trim', explode(',', $request->features)) : null;

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('gallery'), $imageName);
            $imagePath = 'gallery/' . $imageName;
        }
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        Design::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'image' => $imagePath,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'dis_price' => $validated['dis_price'] ?? 0,
            'features' => $features,
            'tag' => $validated['tag'],
        ]);

        return redirect()->route('designs.index')->with('success', 'Design created successfully.');
    }

    /**
     * Show the form for editing the specified design.
     */
    public function edit(Design $design)
    {
        $categories = Category::all();
        return view('admin.designs.form', compact('design', 'categories'));
    }

    /**
     * Update the specified design in storage.
     */
    public function update(Request $request, Design $design)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:designs,slug,' . $design->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'short_description' => 'required|string|max:500',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'dis_price' => 'nullable|numeric|min:0',
            'features' => 'required|string',
            'tag' => 'required|string|max:255',
        ]);

        // Slug handling
        $slug = Str::slug($validated['title']);

        if (Design::where('slug', $slug)->where('id', '!=', $design->id)->exists()) {
            $slug .= '-' . uniqid();
        }

        $imagePath = $design->image;

        if ($request->hasFile('image')) {

            if ($design->image && file_exists(public_path($design->image))) {
                unlink(public_path($design->image));
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('gallery'), $imageName);
            $imagePath = 'gallery/' . $imageName;
        }
        if ($imagePath) {
            $data['image'] = $imagePath;
        }


        // Process features (comma-separated to array)
        $features = $request->features ?
            array_map('trim', explode(',', $request->features)) : null;


        $design->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'image' => $imagePath,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'dis_price' => $validated['dis_price'] ?? 0,
            'features' => $features,
            'tag' => $validated['tag'],
        ]);

        return redirect()->route('designs.index')->with('success', 'Design updated successfully.');
    }

    /**
     * Remove the specified design from storage.
     */
    public function destroy(Design $design)
    {
        if ($design->image && file_exists(public_path($design->image))) {
            unlink(public_path($design->image));
        }

        $design->delete();
        return redirect()->route('designs.index')->with('success', 'Design deleted successfully.');
    }


    public function show($slug)
    {
        $design = Design::where('slug', $slug)->first();
        return view('home.design-detail', compact('design'));
    }
}
