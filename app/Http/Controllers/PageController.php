<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * List all dynamic pages.
     */
    public function index()
    {
        $pages = Page::orderBy('is_active', 'desc')->orderBy('id', 'desc')->get();

        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new page.
     */
    public function create()
    {
        $page = new Page();

        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Store a newly created page.
     */
    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        Page::create($data);

        return redirect()->route('pages.index')->with('success', 'Page created successfully.');
    }

    /**
     * Show the edit form for a page.
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update a page.
     */
    public function update(Request $request, Page $page)
    {
        $data = $this->validatedData($request);

        $page->update($data);

        return redirect()->route('pages.index')->with('success', 'Page updated successfully.');
    }

    /**
     * Delete a page.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('pages.index')->with('success', 'Page deleted successfully.');
    }

    /**
     * Build the validated payload from the request.
     */
    protected function validatedData(Request $request): array
    {
        $pageId = $request->route('page') ? $request->route('page')->id : null;
        $slug = $request->input('slug') ?? Str::slug($request->input('title'));

        $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|alpha_dash',
            'content'          => 'required|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'is_active'        => 'nullable',
        ]);

        $existing = Page::where('slug', $slug)->when($pageId, function ($query) use ($pageId) {
            return $query->where('id', '!=', $pageId);
        })->first();

        if ($existing) {
            return back()->withErrors(['slug' => 'This slug is already in use.'])->withInput();
        }

        return [
            'title'            => $request->input('title'),
            'slug'             => $slug,
            'content'          => $request->input('content'),
            'meta_title'       => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'is_active'        => $request->has('is_active') ? 1 : 0,
        ];
    }
}
