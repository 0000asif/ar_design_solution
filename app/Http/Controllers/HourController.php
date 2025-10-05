<?php

namespace App\Http\Controllers;

use App\Models\Hour;
use Illuminate\Http\Request;

class HourController extends Controller
{
    public function index()
    {
        $hours = Hour::all();
        return view('admin.hours.index', compact('hours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'day' => 'required|string|max:255',
            'time' => 'required|string|max:255',
        ]);

        Hour::create($request->only(['day', 'time']));

        return response()->json(['message' => 'Hour added successfully!']);
    }

    public function destroy($id)
    {
        $hour = Hour::findOrFail($id);
        $hour->delete();

        return redirect()->back()->with('success', 'Hour deleted successfully!');
    }
}
