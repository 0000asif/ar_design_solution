<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $type = request()->query('type');
        $pricing = Pricing::where('type', $type)->first();
        return view('admin.pricings.form', compact('pricing'));
    }

    public function blockload()
    {
        $type = request()->query('type');
        $pricing = Pricing::where('type', $type)->where('status', '1')->first();
        return view('admin.pricings.form', compact('pricing'));
    }

    public function create()
    {
        return view('admin.pricings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'under_price' => 'nullable|numeric',
            'over_price' => 'nullable|numeric',
            'button_text' => 'nullable|string|max:100',
            'pdf_file' => 'nullable|file|mimes:pdf|max:50048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
            'type' => 'required|string|max:100',
        ]);

        $data = $request->all();


        if ($request->hasFile('pdf_file')) {
            $pdfPath = time() . '_' . uniqid() . '.' . $request->pdf_file->extension();
            $request->pdf_file->move(public_path('pdfs'), $pdfPath);
            $data['pdf_file'] = 'pdfs/' . $pdfPath;
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('gallery'), $imageName);
            $imagePath = 'gallery/' . $imageName;
        }
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        Pricing::create($data);

        return back()
            ->with('success', 'Pricing created successfully.');
    }

    public function edit(Pricing $pricing)
    {
        return view('admin.pricings.edit', compact('pricing'));
    }


    public function update(Request $request, Pricing $pricing)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'under_price' => 'nullable|numeric',
            'over_price' => 'nullable|numeric',
            'button_text' => 'nullable|string|max:100',
            'pdf_file' => 'nullable|file|mimes:pdf|max:50048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
            'type' => 'required|string|max:100',
            'days'=>'nullable|numeric', 
        ]);

        $data = $request->all();

        if ($request->hasFile('pdf_file')) {

            if ($pricing->pdf_file && file_exists(public_path($pricing->pdf_file))) {
                unlink(public_path($pricing->pdf_file));
            }


            $pdfPath = time() . '_' . uniqid() . '.' . $request->pdf_file->extension();
            $request->pdf_file->move(public_path('pdfs'), $pdfPath);
            $data['pdf_file'] = 'pdfs/' . $pdfPath;
        }

        $imagePath = null;

        if ($request->hasFile('image')) {

            if ($pricing->image && file_exists(public_path($pricing->image))) {
                unlink(public_path($pricing->image));
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('gallery'), $imageName);
            $imagePath = 'gallery/' . $imageName;
        }
        if ($imagePath) {
            $data['image'] = $imagePath;
        }


        $pricing->update($data);

        return back()
            ->with('success', 'Pricing updated successfully.');
    }


    public function destroy(Pricing $pricing)
    {
        $pricing->delete();

        return redirect()->route('pricing.index')
            ->with('success', 'Pricing deleted successfully.');
    }
}
