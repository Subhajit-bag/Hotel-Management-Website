<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryVideo;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        $galleryVideos = GalleryVideo::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        return view('gallery', compact('galleries', 'galleryVideos'));
    }
}
