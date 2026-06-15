<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminLogoFooterController extends Controller
{
    public function index()
    {
        $settings = LogoSetting::first();
        return view('admin.logo-footer.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,ico,svg|max:2048',
            'footer_text' => 'nullable|string|max:500',
            'footer_copyright_text' => 'nullable|string|max:500',
            'footer_address' => 'nullable|string|max:500',
            'footer_phone' => 'nullable|string|max:50',
            'footer_email' => 'nullable|email|max:100',
        ]);

        $settings = LogoSetting::first();
        
        if (!$settings) {
            $settings = new LogoSetting();
        }

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($settings->logo_path && file_exists(base_path($settings->logo_path))) {
                unlink(base_path($settings->logo_path));
            }
            
            $logo = $request->file('logo');
            $logoName = time() . '_logo_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            
            // Define the target path (outside public)
            $targetPath = base_path('uplodes/logo');
            
            // Create directory if not exists
            if (!file_exists($targetPath)) {
                mkdir($targetPath, 0777, true);
            }
            
            // Move file to uplodes/logo directory
            $logo->move($targetPath, $logoName);
            $settings->logo_path = 'uplodes/logo/' . $logoName;
        }

        // Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            // Delete old favicon if exists
            if ($settings->favicon_path && file_exists(base_path($settings->favicon_path))) {
                unlink(base_path($settings->favicon_path));
            }
            
            $favicon = $request->file('favicon');
            $faviconName = time() . '_favicon_' . uniqid() . '.' . $favicon->getClientOriginalExtension();
            
            $targetPath = base_path('uplodes/logo');
            
            if (!file_exists($targetPath)) {
                mkdir($targetPath, 0777, true);
            }
            
            $favicon->move($targetPath, $faviconName);
            $settings->favicon_path = 'uplodes/logo/' . $faviconName;
        }

        // Update text fields
        $settings->footer_text = $request->footer_text;
        $settings->footer_copyright_text = $request->footer_copyright_text;
        $settings->footer_address = $request->footer_address;
        $settings->footer_phone = $request->footer_phone;
        $settings->footer_email = $request->footer_email;
        
        $settings->save();

        return redirect()->route('admin.logo-footer.index')
            ->with('success', 'Logo and footer settings updated successfully!');
    }
}