<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function settingsWebsite()
    {
        $settings = Setting::find(1);
        return view('backend.settings.website_settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $settings = Setting::find(1);

        $settings->website_name = $request->website_name;
        $settings->website_url = $request->website_url;
        $settings->website_email = $request->website_email;
        $settings->support_email = $request->support_email;
        $settings->website_phone = $request->website_phone;
        $settings->support_phone = $request->support_phone;
        $settings->address_line1 = $request->address_line1;
        $settings->address_line2 = $request->address_line2;
        $settings->country = $request->country;
        $settings->region = $request->region;
        $settings->city = $request->city;
        $settings->postal_code = $request->postal_code;
        $settings->facebook = $request->facebook;
        $settings->twitter = $request->twitter;
        $settings->whatsapp = $request->whatsapp;
        $settings->slogan = $request->slogan;
        $settings->copyright = $request->copyright;
        $settings->meta_title = $request->meta_title;
        $settings->meta_description = $request->meta_description;
        $settings->meta_keywords = $request->meta_keywords;

        // Handle file uploads for logo, favicon, etc. if needed
        if ($request->hasFile('website_logo')) {
            $logoPath = $request->file('website_logo')->store('uploads/settings', 'public');
            $settings->website_logo = $logoPath;
        }
        if ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('uploads/settings', 'public');
            $settings->favicon = $faviconPath;
        }
        if ($request->hasFile('website_icon')) {
            $iconPath = $request->file('website_icon')->store('uploads/settings', 'public');
            $settings->website_icon = $iconPath;
        }

        $settings->save();

        return redirect()->back()->with('success', 'Website settings updated successfully.');
    }
}
