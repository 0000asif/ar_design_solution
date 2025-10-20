<?php

namespace App\Http\Controllers;

use App\Models\ServiceSetting;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{

    public function index()
    {
        $setting = Setting::first();
        return view('admin.setting.edit', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        // Exclude image and meta fields for manual handling
        $data = $request->except(['logo', 'favicon', 'meta_image', '_token', '_method']);

        $uploadPath = public_path('uploads/settings');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }

            $logoName = 'logo_' . time() . '.' . $request->logo->getClientOriginalExtension();
            $request->logo->move($uploadPath, $logoName);
            $data['logo'] = 'uploads/settings/' . $logoName;
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            if ($setting->favicon && file_exists(public_path($setting->favicon))) {
                unlink(public_path($setting->favicon));
            }

            $faviconName = 'favicon_' . time() . '.' . $request->favicon->getClientOriginalExtension();
            $request->favicon->move($uploadPath, $faviconName);
            $data['favicon'] = 'uploads/settings/' . $faviconName;
        }

        // Handle meta image upload
        if ($request->hasFile('meta_image')) {
            if ($setting->meta_image && file_exists(public_path($setting->meta_image))) {
                unlink(public_path($setting->meta_image));
            }

            $metaImageName = 'meta_image_' . time() . '.' . $request->meta_image->getClientOriginalExtension();
            $request->meta_image->move($uploadPath, $metaImageName);
            $data['meta_image'] = 'uploads/settings/' . $metaImageName;
        }

        // Update all other fields
        $setting->update($data);

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }

    public function profile()
    {
        return view('admin.setting.profile');
    }


    public function updateprofile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'required',
            'password' => 'nullable|min:6|confirmed'
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Account settings updated successfully!');
    }

    public function toggleService(Request $request)
    {
        $service = ServiceSetting::findOrFail($request->id);
        $service->status = !$service->status;
        $service->save();

        return response()->json([
            'success' => true,
            'status' => $service->status
        ]);
    }
}
