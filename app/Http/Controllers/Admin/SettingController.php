<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Feane'),
            'site_logo' => Setting::get('site_logo'),
            'contact_phone' => Setting::get('contact_phone'),
            'contact_email' => Setting::get('contact_email'),
            'contact_address' => Setting::get('contact_address'),
            'opening_hours' => Setting::get('opening_hours', 'Everyday 10:00 AM - 10:00 PM'),
            'facebook' => Setting::get('facebook'),
            'twitter' => Setting::get('twitter'),
            'instagram' => Setting::get('instagram'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'contact_address' => 'nullable|string|max:500',
            'opening_hours' => 'nullable|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $fields = ['site_name', 'contact_phone', 'contact_email', 'contact_address', 'opening_hours', 'facebook', 'twitter', 'instagram'];
        
        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->$field);
            }
        }

        if ($request->hasFile('site_logo')) {
            $oldLogo = Setting::get('site_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::set('site_logo', $path);
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
