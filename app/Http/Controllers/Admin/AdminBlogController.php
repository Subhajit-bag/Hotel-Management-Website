<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tags' => 'nullable|string',
            'published_date' => 'required|date',
            'status' => 'required|in:draft,published',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'detail_description' => 'nullable|string',
            'detail_description2' => 'nullable|string',
            'detail_description3' => 'nullable|string',
            'detail_dialog' => 'nullable|string',
            'detail_speaker' => 'nullable|string',
            'detail_title' => 'nullable|string',
            'detail_description4' => 'nullable|string',
            'detail_description5' => 'nullable|string',
            'detail_description6' => 'nullable|string',
            'detail_pic1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'detail_pic2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Handle image upload to custom directory
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            
            $destinationPath = base_path('uplodes/blog_cards');
            
            // Create directory if it doesn't exist
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $imageName);
            $imagePath = 'uplodes/blog_cards/' . $imageName;
        }

        // Process tags
        $tags = $request->tags;
        if (is_string($tags)) {
            $tags = explode(',', $tags);
            $tags = array_map('trim', $tags);
        }

        $blog = Blog::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'tags' => $tags,
            'published_date' => $request->published_date,
            'status' => $request->status
        ]);

        // Handle blog detail
        $detailPic1 = null;
        $detailPic2 = null;

        // Handle detail pic1 upload
        if ($request->hasFile('detail_pic1')) {
            $pic1 = $request->file('detail_pic1');
            $pic1Name = time() . '_detail1_' . Str::random(10) . '.' . $pic1->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/blog_cards_details');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $pic1->move($destinationPath, $pic1Name);
            $detailPic1 = 'uplodes/blog_cards_details/' . $pic1Name;
        }

        // Handle detail pic2 upload
        if ($request->hasFile('detail_pic2')) {
            $pic2 = $request->file('detail_pic2');
            $pic2Name = time() . '_detail2_' . Str::random(10) . '.' . $pic2->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/blog_cards_details');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $pic2->move($destinationPath, $pic2Name);
            $detailPic2 = 'uplodes/blog_cards_details/' . $pic2Name;
        }

        if ($request->filled(['detail_description', 'detail_description2', 'detail_description3', 'detail_dialog', 'detail_speaker', 'detail_title', 'detail_description4', 'detail_description5', 'detail_description6']) || $detailPic1 || $detailPic2) {
            $blog->blogDetail()->create([
                'description' => $request->detail_description,
                'description2' => $request->detail_description2,
                'description3' => $request->detail_description3,
                'dialog' => $request->detail_dialog,
                'speaker' => $request->detail_speaker,
                'title' => $request->detail_title,
                'description4' => $request->detail_description4,
                'description5' => $request->detail_description5,
                'description6' => $request->detail_description6,
                'pic1' => $detailPic1,
                'pic2' => $detailPic2,
            ]);
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully!');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $blogDetail = $blog->blogDetail;
        return view('admin.blogs.edit', compact('blog', 'blogDetail'));
    }

    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tags' => 'nullable|string',
            'published_date' => 'required|date',
            'status' => 'required|in:draft,published',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'detail_description' => 'nullable|string',
            'detail_description2' => 'nullable|string',
            'detail_description3' => 'nullable|string',
            'detail_dialog' => 'nullable|string',
            'detail_speaker' => 'nullable|string',
            'detail_title' => 'nullable|string',
            'detail_description4' => 'nullable|string',
            'detail_description5' => 'nullable|string',
            'detail_description6' => 'nullable|string',
            'detail_pic1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'detail_pic2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $imagePath = $blog->image_path;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            $oldImagePath = base_path($blog->image_path);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/blog_cards');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $imageName);
            $imagePath = 'uplodes/blog_cards/' . $imageName;
        }

        // Process tags
        $tags = $request->tags;
        if (is_string($tags)) {
            $tags = explode(',', $tags);
            $tags = array_map('trim', $tags);
        }

        $blog->update([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'tags' => $tags,
            'published_date' => $request->published_date,
            'status' => $request->status
        ]);

        // Handle blog detail
        $blogDetail = $blog->blogDetail ?? new \App\Models\BlogDetail(['blog_id' => $blog->id]);

        $detailPic1 = $blogDetail->pic1;
        $detailPic2 = $blogDetail->pic2;

        // Handle detail pic1 upload
        if ($request->hasFile('detail_pic1')) {
            // Delete old pic1 if exists
            if ($blogDetail->pic1 && file_exists(base_path($blogDetail->pic1))) {
                unlink(base_path($blogDetail->pic1));
            }

            $pic1 = $request->file('detail_pic1');
            $pic1Name = time() . '_detail1_' . Str::random(10) . '.' . $pic1->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/blog_cards_details');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $pic1->move($destinationPath, $pic1Name);
            $detailPic1 = 'uplodes/blog_cards_details/' . $pic1Name;
        }

        // Handle detail pic2 upload
        if ($request->hasFile('detail_pic2')) {
            // Delete old pic2 if exists
            if ($blogDetail->pic2 && file_exists(base_path($blogDetail->pic2))) {
                unlink(base_path($blogDetail->pic2));
            }

            $pic2 = $request->file('detail_pic2');
            $pic2Name = time() . '_detail2_' . Str::random(10) . '.' . $pic2->getClientOriginalExtension();
            $destinationPath = base_path('uplodes/blog_cards_details');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $pic2->move($destinationPath, $pic2Name);
            $detailPic2 = 'uplodes/blog_cards_details/' . $pic2Name;
        }

        $blogDetail->fill([
            'description' => $request->detail_description,
            'description2' => $request->detail_description2,
            'description3' => $request->detail_description3,
            'dialog' => $request->detail_dialog,
            'speaker' => $request->detail_speaker,
            'title' => $request->detail_title,
            'description4' => $request->detail_description4,
            'description5' => $request->detail_description5,
            'description6' => $request->detail_description6,
            'pic1' => $detailPic1,
            'pic2' => $detailPic2,
        ]);

        $blogDetail->save();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        
        // Delete blog detail images
        if ($blog->blogDetail) {
            if ($blog->blogDetail->pic1 && file_exists(base_path($blog->blogDetail->pic1))) {
                unlink(base_path($blog->blogDetail->pic1));
            }
            if ($blog->blogDetail->pic2 && file_exists(base_path($blog->blogDetail->pic2))) {
                unlink(base_path($blog->blogDetail->pic2));
            }
            $blog->blogDetail->delete();
        }
        
        // Delete image file
        $imagePath = base_path($blog->image_path);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully!');
    }

    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->increment('views');
        return view('admin.blogs.show', compact('blog'));
    }
}
