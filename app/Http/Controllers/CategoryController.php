<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Design;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.architecture.category', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);
        $data = $request->all();
        $slug = Str::slug($request->name);
        $existslug = Category::where('slug', $slug)->first();
        if ($existslug) {
            $slug = $slug . '-' . uniqid();
        }

        $data['slug'] = $slug;

        Category::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully'
        ]);
    }

    public function destroy(Category $category)
    {
        $existgallery = Design::where('category_id', $category->id)->first();
        if ($existgallery) {
            return back()->with('failed', 'This category Use in Design. First Delete that Gallery.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted successfully!');
    }
}
