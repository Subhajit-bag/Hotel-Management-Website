<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminRoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('sort_order')->orderBy('id', 'desc')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
            'price' => 'required|numeric|min:0',
            'price_unit' => 'required|string',
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'key_points' => 'nullable|array',
            'key_points_icons.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'sort_order' => 'nullable|integer',
            'big_points' => 'nullable|array',
            'big_points_icons.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:5120',
            'description_1' => 'nullable|string',
            'description_2' => 'nullable|string',
            'key_value_points' => 'nullable|array',
            'key_value_points.*.left_text' => 'nullable|string',
            'key_value_points.*.right_text' => 'nullable|string',
            'description_3' => 'nullable|string',
        ]);

        // Handle featured image upload
        $featuredImagePath = $this->uploadImage($request->file('featured_image'), 'rooms');

        // Handle gallery images
        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                if ($image) {
                    $galleryPaths[] = $this->uploadImage($image, 'rooms/gallery');
                }
            }
        }

        // Filter out empty key points and handle their icons
        $keyPoints = [];
        $keyPointsIcons = [];
        if ($request->has('key_points')) {
            foreach ($request->key_points as $index => $point) {
                if (!empty($point)) {
                    $keyPoints[] = $point;
                    
                    // Handle icon upload for this key point
                    if ($request->hasFile("key_points_icons.{$index}")) {
                        $iconPath = $this->uploadIcon($request->file("key_points_icons.{$index}"), 'rooms/icons');
                        $keyPointsIcons[] = $iconPath;
                    } else {
                        $keyPointsIcons[] = null;
                    }
                }
            }
        }
        
        // Filter out empty big points and handle their icons (now just title, no description)
        $bigPoints = [];
        $bigPointsIcons = [];
        if ($request->has('big_points')) {
            foreach ($request->big_points as $index => $point) {
                if (!empty($point['title'])) {
                    $bigPoints[] = [
                        'title' => $point['title'] ?? ''
                    ];
                    
                    // Handle icon upload for this big point
                    if ($request->hasFile("big_points_icons.{$index}")) {
                        $iconPath = $this->uploadIcon($request->file("big_points_icons.{$index}"), 'rooms/icons');
                        $bigPointsIcons[] = $iconPath;
                    } else {
                        $bigPointsIcons[] = null;
                    }
                }
            }
        }
        
        // Filter out empty key value points
        $keyValuePoints = [];
        if ($request->has('key_value_points')) {
            foreach ($request->key_value_points as $point) {
                if (!empty($point['left_text']) || !empty($point['right_text'])) {
                    $keyValuePoints[] = [
                        'left_text' => $point['left_text'] ?? '',
                        'right_text' => $point['right_text'] ?? ''
                    ];
                }
            }
        }

        Room::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'discount_percentage' => $request->discount_percentage ?? 0,
            'price' => $request->price,
            'price_unit' => $request->price_unit,
            'featured_image' => $featuredImagePath,
            'key_points' => $keyPoints,
            'key_points_icons' => $keyPointsIcons,
            'gallery_images' => $galleryPaths,
            'big_points' => $bigPoints,
            'big_points_icons' => $bigPointsIcons,
            'description_1' => $request->description_1,
            'description_2' => $request->description_2,
            'key_value_points' => $keyValuePoints,
            'description_3' => $request->description_3,
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?? 0
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully!');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
            'price' => 'required|numeric|min:0',
            'price_unit' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'key_points' => 'nullable|array',
            'key_points_icons.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'existing_gallery_images' => 'nullable|array',
            'sort_order' => 'nullable|integer',
            'big_points' => 'nullable|array',
            'big_points_icons.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:5120',
            'description_1' => 'nullable|string',
            'description_2' => 'nullable|string',
            'key_value_points' => 'nullable|array',
            'key_value_points.*.left_text' => 'nullable|string',
            'key_value_points.*.right_text' => 'nullable|string',
            'description_3' => 'nullable|string',
        ]);

        // Update featured image if new one is uploaded
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($room->featured_image && file_exists(public_path($room->featured_image))) {
                unlink(public_path($room->featured_image));
            }
            $featuredImagePath = $this->uploadImage($request->file('featured_image'), 'rooms');
            $room->featured_image = $featuredImagePath;
        }

        // Handle gallery images
        $existingGallery = $request->existing_gallery_images ?? [];
        
        // Delete removed gallery images
        if ($room->gallery_images) {
            foreach ($room->gallery_images as $oldImage) {
                if (!in_array($oldImage, $existingGallery) && file_exists(public_path($oldImage))) {
                    unlink(public_path($oldImage));
                }
            }
        }

        // Add new gallery images
        $galleryPaths = $existingGallery;
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                if ($image) {
                    $galleryPaths[] = $this->uploadImage($image, 'rooms/gallery');
                }
            }
        }

        // Filter out empty key points and handle their icons
        $keyPoints = [];
        $keyPointsIcons = [];
        $existingKeyPointsIcons = $room->key_points_icons ?? [];
        
        if ($request->has('key_points')) {
            foreach ($request->key_points as $index => $point) {
                if (!empty($point)) {
                    $keyPoints[] = $point;
                    
                    // Check if there's a new icon uploaded for this index
                    if ($request->hasFile("key_points_icons.{$index}")) {
                        // Delete old icon if exists
                        if (isset($existingKeyPointsIcons[$index]) && $existingKeyPointsIcons[$index] && file_exists(base_path($existingKeyPointsIcons[$index]))) {
                            unlink(base_path($existingKeyPointsIcons[$index]));
                        }
                        $iconPath = $this->uploadIcon($request->file("key_points_icons.{$index}"), 'rooms/icons');
                        $keyPointsIcons[] = $iconPath;
                    } else {
                        // Keep existing icon if available
                        $keyPointsIcons[] = $existingKeyPointsIcons[$index] ?? null;
                    }
                }
            }
        }
        
        // Filter out empty big points and handle their icons
        $bigPoints = [];
        $bigPointsIcons = [];
        $existingBigPointsIcons = $room->big_points_icons ?? [];
        
        if ($request->has('big_points')) {
            foreach ($request->big_points as $index => $point) {
                if (!empty($point['title'])) {
                    $bigPoints[] = [
                        'title' => $point['title'] ?? ''
                    ];
                    
                    // Check if there's a new icon uploaded for this index
                    if ($request->hasFile("big_points_icons.{$index}")) {
                        // Delete old icon if exists
                        if (isset($existingBigPointsIcons[$index]) && $existingBigPointsIcons[$index] && file_exists(base_path($existingBigPointsIcons[$index]))) {
                            unlink(base_path($existingBigPointsIcons[$index]));
                        }
                        $iconPath = $this->uploadIcon($request->file("big_points_icons.{$index}"), 'rooms/icons');
                        $bigPointsIcons[] = $iconPath;
                    } else {
                        // Keep existing icon if available
                        $bigPointsIcons[] = $existingBigPointsIcons[$index] ?? null;
                    }
                }
            }
        }
        
        // Filter out empty key value points
        $keyValuePoints = [];
        if ($request->has('key_value_points')) {
            foreach ($request->key_value_points as $point) {
                if (!empty($point['left_text']) || !empty($point['right_text'])) {
                    $keyValuePoints[] = [
                        'left_text' => $point['left_text'] ?? '',
                        'right_text' => $point['right_text'] ?? ''
                    ];
                }
            }
        }

        $room->update([
            'title' => $request->title,
            'description' => $request->description,
            'discount_percentage' => $request->discount_percentage ?? 0,
            'price' => $request->price,
            'price_unit' => $request->price_unit,
            'key_points' => $keyPoints,
            'key_points_icons' => $keyPointsIcons,
            'gallery_images' => $galleryPaths,
            'big_points' => $bigPoints,
            'big_points_icons' => $bigPointsIcons,
            'description_1' => $request->description_1,
            'description_2' => $request->description_2,
            'key_value_points' => $keyValuePoints,
            'description_3' => $request->description_3,
            'is_active' => $request->has('is_active'),
            'sort_order' => $request->sort_order ?? 0
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully!');
    }

    public function destroy(Room $room)
    {
        // Delete featured image
        if ($room->featured_image && file_exists(public_path($room->featured_image))) {
            unlink(public_path($room->featured_image));
        }

        // Delete gallery images
        if ($room->gallery_images) {
            foreach ($room->gallery_images as $image) {
                if (file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }
        
        // Delete key points icons
        if ($room->key_points_icons) {
            foreach ($room->key_points_icons as $icon) {
                if ($icon && file_exists(base_path($icon))) {
                    unlink(base_path($icon));
                }
            }
        }
        
        // Delete big points icons
        if ($room->big_points_icons) {
            foreach ($room->big_points_icons as $icon) {
                if ($icon && file_exists(base_path($icon))) {
                    unlink(base_path($icon));
                }
            }
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully!');
    }

    private function uploadImage($image, $folder)
    {
        // Store outside public folder
        $destinationPath = base_path("uplodes/{$folder}");

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        $image->move($destinationPath, $filename);

        return "uplodes/{$folder}/{$filename}";
    }
    
    private function uploadIcon($icon, $folder)
    {
        // Store icons in the specified path
        $destinationPath = base_path("uplodes/{$folder}");

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $filename = time() . '_' . uniqid() . '_icon.' . $icon->getClientOriginalExtension();

        $icon->move($destinationPath, $filename);

        return "uplodes/{$folder}/{$filename}";
    }
}