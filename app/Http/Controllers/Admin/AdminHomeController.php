<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminHomeController extends Controller
{
    public function index()
    {
        $homeSetting = HomeSetting::first();
        return view('admin.home.index', compact('homeSetting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'heading' => 'nullable|string|max:255',
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'btn_text' => 'nullable|string|max:100',
            'btn_link' => 'nullable|string|max:255',
            'video_url' => 'nullable|url|max:255',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'background_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $homeSetting = HomeSetting::firstOrNew();

        // Update text fields
        $homeSetting->heading = $request->heading;
        $homeSetting->title = $request->title;
        $homeSetting->subtitle = $request->subtitle;
        $homeSetting->btn_text = $request->btn_text;
        $homeSetting->btn_link = $request->btn_link;
        $homeSetting->video_url = $request->video_url;
        
        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            // Delete old image if exists
            if ($homeSetting->hero_image && file_exists(public_path($homeSetting->hero_image))) {
                unlink(public_path($homeSetting->hero_image));
            }
            
            $image = $request->file('hero_image');
            $filename = time() . '_hero_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Save to uplodes/home directory
            $destinationPath = base_path('uplodes/home');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $filename);
            $homeSetting->hero_image = 'uplodes/home/' . $filename;
        }
        
        // Handle background image upload
        if ($request->hasFile('background_image')) {
            // Delete old image if exists
            if ($homeSetting->background_image && file_exists(base_path($homeSetting->background_image))) {
                unlink(base_path($homeSetting->background_image));
            }
            
            $image = $request->file('background_image');
            $filename = time() . '_bg_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Save to uplodes/home directory
            $destinationPath = base_path('uplodes/home');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $filename);
            $homeSetting->background_image = 'uplodes/home/' . $filename;
        }

        // Handle second background image upload
        if ($request->hasFile('background_image_2')) {
            // Delete old image if exists
            if ($homeSetting->background_image_2 && file_exists(base_path($homeSetting->background_image_2))) {
                unlink(base_path($homeSetting->background_image_2));
            }

            $image = $request->file('background_image_2');
            $filename = time() . '_bg2_' . uniqid() . '.' . $image->getClientOriginalExtension();

            // Save to uplodes/home directory
            $destinationPath = base_path('uplodes/home');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $image->move($destinationPath, $filename);
            $homeSetting->background_image_2 = 'uplodes/home/' . $filename;
        }
        
        $homeSetting->save();
        
        return redirect()->route('admin.admin.home.index')->with('success', 'Home settings updated successfully!');
    }
}
