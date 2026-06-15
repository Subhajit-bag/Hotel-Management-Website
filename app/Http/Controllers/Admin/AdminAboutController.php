<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUsSection1;
use App\Models\AboutUsSection2;
use App\Models\AboutUsSection3;
use App\Models\ExperienceKeypoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminAboutController extends Controller
{
    // Display the about page management dashboard
    public function index()
    {
        $section1 = AboutUsSection1::first();
        $section2 = AboutUsSection2::first();
        $section3 = AboutUsSection3::first();
        
        return view('admin.about.index', compact('section1', 'section2', 'section3'));
    }
    
    // Update Section 1
    public function updateSection1(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'description2' => 'nullable|string',
            'description3' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120'
        ]);
        
        $section1 = AboutUsSection1::first();
        
        if (!$section1) {
            $section1 = new AboutUsSection1();
        }
        
        $section1->heading = $request->heading;
        $section1->title = $request->title;
        $section1->description = $request->description;
        $section1->description2 = $request->description2;
        $section1->description3 = $request->description3;
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($section1->image_path) {
                $oldPath = base_path($section1->image_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Store in uplodes/about directory (project root)
            $destinationPath = base_path('uplodes/about');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $imageName);
            $section1->image_path = 'uplodes/about/' . $imageName;
        }
        
        $section1->save();
        
        return redirect()->route('admin.about.index')->with('success', 'Section 1 updated successfully!');
    }
    
    // Update Section 2
    public function updateSection2(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title2' => 'nullable|string|max:255',
            'description' => 'required|string',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'bg_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120'
        ]);
        
        $section2 = AboutUsSection2::first();
        
        if (!$section2) {
            $section2 = new AboutUsSection2();
        }
        
        $section2->title = $request->title;
        $section2->title2 = $request->title2;
        $section2->description = $request->description;
        
        // Handle image1 upload
        if ($request->hasFile('image1')) {
            // Delete old image if exists
            if ($section2->image1_path) {
                $oldPath = base_path($section2->image1_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $image1 = $request->file('image1');
            $imageName1 = time() . '_img1_' . uniqid() . '.' . $image1->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/about');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image1->move($destinationPath, $imageName1);
            $section2->image1_path = 'uplodes/about/' . $imageName1;
        }
        
        // Handle bg_image upload
        if ($request->hasFile('bg_image')) {
            // Delete old image if exists
            if ($section2->bg_image_path) {
                $oldPath = base_path($section2->bg_image_path);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $bgImage = $request->file('bg_image');
            $bgImageName = time() . '_bg_' . uniqid() . '.' . $bgImage->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/about');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $bgImage->move($destinationPath, $bgImageName);
            $section2->bg_image_path = 'uplodes/about/' . $bgImageName;
        }
        
        $section2->save();
        
        return redirect()->route('admin.about.index')->with('success', 'Section 2 updated successfully!');
    }
    
    // Add Keypoint
    public function addKeypoint(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'value' => 'required|string|max:255'
        ]);
        
        $section2 = AboutUsSection2::first();
        
        if (!$section2) {
            return redirect()->route('admin.about.index')->with('error', 'Please save Section 2 first before adding keypoints.');
        }
        
        $maxOrder = ExperienceKeypoint::where('section2_id', $section2->id)->max('order');
        
        ExperienceKeypoint::create([
            'section2_id' => $section2->id,
            'label' => $request->label,
            'value' => $request->value,
            'order' => ($maxOrder ?? -1) + 1
        ]);
        
        return redirect()->route('admin.about.index')->with('success', 'Keypoint added successfully!');
    }
    
    // Update Keypoint
    public function updateKeypoint(Request $request, $id)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'value' => 'required|string|max:255'
        ]);
        
        $keypoint = ExperienceKeypoint::findOrFail($id);
        $keypoint->label = $request->label;
        $keypoint->value = $request->value;
        $keypoint->save();
        
        return response()->json(['success' => true, 'message' => 'Keypoint updated successfully!']);
    }
    
    // Delete Keypoint
    public function deleteKeypoint($id)
    {
        $keypoint = ExperienceKeypoint::findOrFail($id);
        $keypoint->delete();
        
        return response()->json(['success' => true, 'message' => 'Keypoint deleted successfully!']);
    }
    
    // Reorder Keypoints
    public function reorderKeypoints(Request $request)
    {
        $orders = $request->orders;
        
        foreach ($orders as $orderData) {
            ExperienceKeypoint::where('id', $orderData['id'])->update(['order' => $orderData['order']]);
        }
        
        return response()->json(['success' => true, 'message' => 'Keypoints reordered successfully!']);
    }
    
    // Update Section 3
    public function updateSection3(Request $request)
    {
        $request->validate([
            'cta_title' => 'required|string|max:255'
        ]);
        
        $section3 = AboutUsSection3::first();
        
        if (!$section3) {
            $section3 = new AboutUsSection3();
        }
        
        $section3->cta_title = $request->cta_title;
        $section3->save();
        
        return redirect()->route('admin.about.index')->with('success', 'Section 3 updated successfully!');
    }
}