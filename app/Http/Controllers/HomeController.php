<?php

namespace App\Http\Controllers;

use App\Models\HomeSetting;
use App\Models\Facility;
use App\Models\SocialLink;
use App\Models\Room;
use App\Models\AboutUsSection1;
use App\Models\AboutUsSection2;
use App\Models\ExperienceKeypoint;
use App\Models\Blog;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        // Get home settings from admin (this is what you're missing)
        $homeSetting = HomeSetting::first();
        
        // Get social links for phone number
        $socialLinks = SocialLink::first();
        
        // Get about section 1 data
        $section1 = AboutUsSection1::first();
        
        // Get about section 2 data
        $section2 = AboutUsSection2::first();
        
        // Get experience keypoints
        $keypoints = ExperienceKeypoint::all();
        
        // Get facilities
        $facilities = Facility::all();

        // Get active rooms for home page cards
        $homeRooms = Room::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();
        
        // Get blog posts for home page
        $homeBlogPosts = Blog::latest()->take(3)->get();

        // Get active testimonials managed from admin
        $testimonials = Testimonial::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();
        
        // Pass homeSetting to the view
        return view('home', compact(
            'homeSetting', 
            'socialLinks', 
            'section1', 
            'section2', 
            'keypoints', 
            'facilities',
            'homeRooms',
            'homeBlogPosts',
            'testimonials'
        ));
    }
}
