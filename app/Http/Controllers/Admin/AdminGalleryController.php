<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $galleryVideos = GalleryVideo::query()
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->paginate(12, ['*'], 'v_page');

        return view('admin.gallery.index', compact('galleries', 'galleryVideos'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,bmp|max:5120' // 5MB max per image
        ]);

        $uploadedImages = [];
        $nextOrder = (int) Gallery::max('order') + 1;

        if ($request->hasFile('images')) {
            $destinationPath = base_path('uplodes/gallery');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . $index . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                
                $image->move($destinationPath, $imageName);
                $imagePath = 'uplodes/gallery/' . $imageName;
                
                $gallery = Gallery::create([
                    'image_path' => $imagePath,
                    'image_alt' => pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME),
                    'order' => $nextOrder + $index,
                    'status' => 'active'
                ]);
                
                $uploadedImages[] = $gallery;
            }
        }

        if (count($uploadedImages) === 1) {
            return redirect()->route('admin.gallery.index')
                ->with('success', 'Gallery image uploaded successfully!');
        } else {
            return redirect()->route('admin.gallery.index')
                ->with('success', count($uploadedImages) . ' gallery images uploaded successfully!');
        }
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:5120'
        ]);

        $imagePath = $gallery->image_path;

        // Handle single image upload for update
        if ($request->hasFile('image')) {
            // Delete old image if exists
            $oldImagePath = base_path($gallery->image_path);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/gallery');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $imageName);
            $imagePath = 'uplodes/gallery/' . $imageName;
        }

        $gallery->update([
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery image updated successfully!');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        
        // Delete image file
        $imagePath = base_path($gallery->image_path);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery image deleted successfully!');
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'bulk_images' => 'required|array',
            'bulk_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,bmp|max:5120'
        ]);

        $uploadedCount = 0;
        $destinationPath = base_path('uplodes/gallery');
        
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        foreach ($request->file('bulk_images') as $image) {
            $imageName = time() . '_' . uniqid() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move($destinationPath, $imageName);
            $imagePath = 'uplodes/gallery/' . $imageName;
            
            Gallery::create([
                'image_path' => $imagePath,
                'status' => 'active'
            ]);
            
            $uploadedCount++;
        }

        return redirect()->route('admin.gallery.index')
            ->with('success', $uploadedCount . ' images uploaded successfully!');
    }

    public function toggleStatus($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->status = $gallery->status === 'active' ? 'inactive' : 'active';
        $gallery->save();

        return response()->json(['success' => true, 'status' => $gallery->status]);
    }

    public function updateOrder(Request $request)
    {
        $orders = $request->input('orders', []);
        foreach ($orders as $order) {
            Gallery::where('id', $order['id'])->update(['order' => $order['position']]);
        }
        
        return response()->json(['success' => true]);
    }

    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->incrementViews();
        return view('admin.gallery.show', compact('gallery'));
    }

    /**
     * Store a gallery video from file (saved under uplodes/gallery/video) or external/embed URL.
     */
    public function storeVideo(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'video' => 'nullable|file|max:2097152',
            'video_url' => 'nullable|string|max:8000',
        ]);

        if (! $request->hasFile('video') && ! filled($request->input('video_url'))) {
            return redirect()->route('admin.gallery.index')
                ->withErrors(['video_url' => 'Add a video file or a video URL.'])
                ->withInput();
        }

        if ($request->hasFile('video') && filled($request->input('video_url'))) {
            return redirect()->route('admin.gallery.index')
                ->withErrors(['video' => 'Use either file upload or URL, not both.'])
                ->withInput();
        }

        $videoPath = null;
        $videoUrl = null;

        if ($request->hasFile('video')) {
            $destinationPath = base_path('uplodes/gallery/video');
            if (! is_dir($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $file = $request->file('video');
            $videoName = time().'_'.Str::random(12).'.'.$file->getClientOriginalExtension();
            $file->move($destinationPath, $videoName);
            $videoPath = 'uplodes/gallery/video/'.$videoName;
        } else {
            $videoUrl = trim((string) $request->input('video_url'));
        }

        GalleryVideo::create([
            'title' => $request->input('title'),
            'video_path' => $videoPath,
            'video_url' => $videoUrl,
            'order' => (int) GalleryVideo::max('order') + 1,
            'status' => 'active',
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery video saved successfully.');
    }

    public function editVideo(GalleryVideo $galleryVideo): View
    {
        return view('admin.gallery.video-edit', compact('galleryVideo'));
    }

    public function updateVideo(Request $request, GalleryVideo $galleryVideo)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'video' => 'nullable|file|max:2097152',
            'video_url' => 'nullable|string|max:8000',
        ]);

        $videoPath = $galleryVideo->video_path;
        $videoUrl = $galleryVideo->video_url;

        if ($request->hasFile('video')) {
            if ($galleryVideo->video_path) {
                $old = base_path($galleryVideo->video_path);
                if (is_file($old)) {
                    unlink($old);
                }
            }

            $destinationPath = base_path('uplodes/gallery/video');
            if (! is_dir($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $file = $request->file('video');
            $videoName = time().'_'.Str::random(12).'.'.$file->getClientOriginalExtension();
            $file->move($destinationPath, $videoName);
            $videoPath = 'uplodes/gallery/video/'.$videoName;
            $videoUrl = null;
        } elseif (filled($request->input('video_url'))) {
            if ($galleryVideo->video_path) {
                $old = base_path($galleryVideo->video_path);
                if (is_file($old)) {
                    unlink($old);
                }
            }
            $videoPath = null;
            $videoUrl = trim((string) $request->input('video_url'));
        }

        if (! $videoPath && ! $videoUrl) {
            return redirect()->back()
                ->withErrors(['video_url' => 'A video file or URL is required.'])
                ->withInput();
        }

        $galleryVideo->update([
            'title' => $request->input('title'),
            'video_path' => $videoPath,
            'video_url' => $videoUrl,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery video updated successfully.');
    }

    public function destroyVideo(GalleryVideo $galleryVideo)
    {
        if ($galleryVideo->video_path) {
            $path = base_path($galleryVideo->video_path);
            if (is_file($path)) {
                unlink($path);
            }
        }

        $galleryVideo->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery video deleted successfully.');
    }
}
