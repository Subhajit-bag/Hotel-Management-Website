<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'from_location' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        // Handle image upload to custom directory
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            $destinationPath = base_path('uplodes/testimonials');
            
            // Create directory if it doesn't exist
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            // Move the file
            $image->move($destinationPath, $imageName);
            
            // Store relative path for database
            $imagePath = 'uplodes/testimonials/' . $imageName;
        }

        Testimonial::create([
            'user_name' => $request->user_name,
            'from_location' => $request->from_location,
            'image_path' => $imagePath,
            'description' => $request->description,
            'status' => $request->status,
            'order' => $request->order ?? 0
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully!');
    }

    public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'user_name' => 'required|string|max:255',
            'from_location' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:active,inactive',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $imagePath = $testimonial->image_path;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            $oldImagePath = base_path($testimonial->image_path);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/testimonials');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $imageName);
            $imagePath = 'uplodes/testimonials/' . $imageName;
        }

        $testimonial->update([
            'user_name' => $request->user_name,
            'from_location' => $request->from_location,
            'image_path' => $imagePath,
            'description' => $request->description,
            'status' => $request->status,
            'order' => $request->order ?? 0
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully!');
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        
        // Delete image file
        $imagePath = base_path($testimonial->image_path);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->status = $testimonial->status === 'active' ? 'inactive' : 'active';
        $testimonial->save();

        return response()->json(['success' => true, 'status' => $testimonial->status]);
    }

    public function updateOrder(Request $request)
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $order) {
            Testimonial::where('id', $order['id'])->update(['order' => $order['position']]);
        }
        
        return response()->json(['success' => true]);
    }
}
