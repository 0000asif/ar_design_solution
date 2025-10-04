<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $type = request()->query(key: 'type');
        $faqs = Faq::where('type', $type)->get();
        return view('admin.faq.index', compact('faqs', 'type'));
    }

    public function create()
    {
        return view('admin.faq.form');
    }
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'type' => 'required|string|max:100',
        ]);
        Faq::create($request->all());

        return redirect()->route('faq.index', ['type' => $request->type])
            ->with('success', 'FAQ created successfully.');
    }
    public function edit(Faq $faq)
    {
        return view('admin.faq.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $faq->update($request->all());

        return back()
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()
            ->with('success', 'FAQ deleted successfully.');
    }
}
