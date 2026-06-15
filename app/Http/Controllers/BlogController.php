<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $blogs = Blog::query()
            ->where('status', 'published')
            ->orderByDesc('published_date')
            ->orderByDesc('created_at')
            ->paginate(6)
            ->withQueryString();

        $recentBlogs = Blog::query()
            ->where('status', 'published')
            ->orderByDesc('published_date')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $popularTags = Blog::query()
            ->where('status', 'published')
            ->get()
            ->flatMap(fn (Blog $b) => $b->tags ?? [])
            ->filter()
            ->unique()
            ->values()
            ->take(24);

        return view('blog', compact('blogs', 'recentBlogs', 'popularTags'));
    }

    public function show(Blog $blog): View
    {
        abort_unless($blog->status === 'published', 404);

        $blog->increment('views');

        $blogDetail = $blog->blogDetail;

        $recentBlogs = Blog::query()
            ->where('status', 'published')
            ->whereKeyNot($blog->getKey())
            ->orderByDesc('published_date')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        if ($recentBlogs->isEmpty()) {
            $recentBlogs = Blog::query()
                ->where('status', 'published')
                ->orderByDesc('published_date')
                ->orderByDesc('created_at')
                ->limit(3)
                ->get();
        }

        $popularTags = Blog::query()
            ->where('status', 'published')
            ->get()
            ->flatMap(fn (Blog $b) => $b->tags ?? [])
            ->filter()
            ->unique()
            ->values()
            ->take(24);

        return view('blog-single-post', compact('blog', 'blogDetail', 'recentBlogs', 'popularTags'));
    }
}
