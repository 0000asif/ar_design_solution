<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use Illuminate\Http\Request;

class RequirementController extends Controller
{
    public function index()
    {
        $type = request()->query(key: 'type');
        $requirement = Requirement::where('type', $type)->first();
        return view('admin.requirements.form', compact('requirement'));
    }

    public function create()
    {
        return view('admin.requirements.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'nullable|string|max:100',
            'type' => 'required|string|max:100',
            'pdf_file' => 'nullable|file|mimes:pdf|max:50048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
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


        Requirement::create($data);
        return back()
            ->with('success', 'Requirement created successfully.');
    }

    public function edit(Requirement $requirement)
    {
        return view('admin.requirements.form', compact('requirement'));
    }

    public function update(Request $request, Requirement $requirement)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'nullable|string|max:100',
            'type' => 'required|string|max:100',
            'pdf_file' => 'nullable|file|mimes:pdf|max:50048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
        ]);
        $data = $request->all();
        if ($request->hasFile('pdf_file')) {

            if ($requirement->pdf_file && file_exists(public_path($requirement->pdf_file))) {
                unlink(public_path($requirement->pdf_file));
            }


            $pdfPath = time() . '_' . uniqid() . '.' . $request->pdf_file->extension();
            $request->pdf_file->move(public_path('pdfs'), $pdfPath);
            $data['pdf_file'] = 'pdfs/' . $pdfPath;
        }

        $imagePath = null;

        if ($request->hasFile('image')) {

            if ($requirement->image && file_exists(public_path($requirement->image))) {
                unlink(public_path($requirement->image));
            }

            $imageName = time() . '_' . uniqid() . '.' . $request->image->extension();
            $request->image->move(public_path('gallery'), $imageName);
            $imagePath = 'gallery/' . $imageName;
        }

        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        $requirement->update($data);
        return back()
            ->with('success', 'Requirement updated successfully.');
    }
    public function destroy(Requirement $requirement)
    {
        $requirement->delete();
        return redirect()->route('requirement.index')
            ->with('success', 'Requirement deleted successfully.');
    }

    public function requirement()
    {
        $type = request()->query('type');
        $requirement = Requirement::where('type', $type)->where('status', '1')->first();
        return view('admin.requirements.form', compact('requirement'));
    }
}
