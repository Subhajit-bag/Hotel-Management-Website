<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\FacilityVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminFacilityController extends Controller
{
    // ============ Facilities Management (Section 1) ============
    
    public function index()
    {
        $facilities = Facility::orderBy('order', 'asc')->orderBy('created_at', 'desc')->paginate(10);
        $video = FacilityVideo::first(); // Only one video section
        return view('admin.facilities.index', compact('facilities', 'video'));
    }

    // Facility CRUD
    public function createFacility()
    {
        return view('admin.facilities.create-facility');
    }

    public function storeFacility(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'icon' => 'required|file|mimes:jpeg,png,jpg,gif,webp,svg|max:2048'
        ]);

        // Handle icon upload
        $iconPath = null;
        if ($request->hasFile('icon')) {
            $icon = $request->file('icon');
            $iconName = time() . '_' . Str::random(10) . '.' . $icon->getClientOriginalExtension();
            
            $destinationPath = base_path('uplodes/facilities/icons');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $icon->move($destinationPath, $iconName);
            $iconPath = 'uplodes/facilities/icons/' . $iconName;
        }

        Facility::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon_path' => $iconPath,
            'order' => $request->order ?? 0,
            'status' => $request->status
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility added successfully!');
    }

    public function editFacility($id)
    {
        $facility = Facility::findOrFail($id);
        return view('admin.facilities.edit-facility', compact('facility'));
    }

    public function updateFacility(Request $request, $id)
    {
        $facility = Facility::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'icon' => 'nullable|file|mimes:jpeg,png,jpg,gif,webp,svg|max:2048'
        ]);

        $iconPath = $facility->icon_path;

        if ($request->hasFile('icon')) {
            // Delete old icon
            $oldIconPath = base_path($facility->icon_path);
            if (file_exists($oldIconPath)) {
                unlink($oldIconPath);
            }

            $icon = $request->file('icon');
            $iconName = time() . '_' . Str::random(10) . '.' . $icon->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/facilities/icons');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $icon->move($destinationPath, $iconName);
            $iconPath = 'uplodes/facilities/icons/' . $iconName;
        }

        $facility->update([
            'name' => $request->name,
            'description' => $request->description,
            'icon_path' => $iconPath,
            'order' => $request->order ?? 0,
            'status' => $request->status
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility updated successfully!');
    }

    public function destroyFacility($id)
    {
        $facility = Facility::findOrFail($id);
        
        // Delete icon file
        $iconPath = base_path($facility->icon_path);
        if (file_exists($iconPath)) {
            unlink($iconPath);
        }
        
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility deleted successfully!');
    }

    // ============ Video Section Management (Section 2) ============

    public function createVideo()
    {
        $video = FacilityVideo::first();
        return view('admin.facilities.create-video', compact('video'));
    }

    public function storeVideo(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'background_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        // Handle background image upload
        $bgPath = null;
        if ($request->hasFile('background_image')) {
            $bgImage = $request->file('background_image');
            $bgName = time() . '_' . Str::random(10) . '.' . $bgImage->getClientOriginalExtension();
            
            $destinationPath = base_path('uplodes/facilities/youtube_bg');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $bgImage->move($destinationPath, $bgName);
            $bgPath = 'uplodes/facilities/youtube_bg/' . $bgName;
        }

        FacilityVideo::create([
            'title' => $request->title,
            'video_url' => $request->video_url,
            'background_image_path' => $bgPath,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Video section created successfully!');
    }

    public function updateVideo(Request $request, $id)
    {
        $video = FacilityVideo::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        $bgPath = $video->background_image_path;

        if ($request->hasFile('background_image')) {
            // Delete old background image
            $oldBgPath = base_path($video->background_image_path);
            if (file_exists($oldBgPath)) {
                unlink($oldBgPath);
            }

            $bgImage = $request->file('background_image');
            $bgName = time() . '_' . Str::random(10) . '.' . $bgImage->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/facilities/youtube_bg');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $bgImage->move($destinationPath, $bgName);
            $bgPath = 'uplodes/facilities/youtube_bg/' . $bgName;
        }

        $video->update([
            'title' => $request->title,
            'video_url' => $request->video_url,
            'background_image_path' => $bgPath,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Video section updated successfully!');
    }

    public function destroyVideo($id)
    {
        $video = FacilityVideo::findOrFail($id);
        
        // Delete background image
        $bgPath = base_path($video->background_image_path);
        if (file_exists($bgPath)) {
            unlink($bgPath);
        }
        
        $video->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Video section deleted successfully!');
    }

    public function updateFacilityOrder(Request $request)
    {
        $orders = $request->orders;
        foreach ($orders as $order) {
            Facility::where('id', $order['id'])->update(['order' => $order['position']]);
        }
        
        return response()->json(['success' => true]);
    }

    public function toggleFacilityStatus($id)
    {
        $facility = Facility::findOrFail($id);
        $facility->status = $facility->status === 'active' ? 'inactive' : 'active';
        $facility->save();

        return response()->json(['success' => true, 'status' => $facility->status]);
    }

    public function toggleVideoStatus($id)
    {
        $video = FacilityVideo::findOrFail($id);
        $video->status = $video->status === 'active' ? 'inactive' : 'active';
        $video->save();

        return response()->json(['success' => true, 'status' => $video->status]);
    }
}
