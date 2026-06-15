<?php

namespace App\Http\Controllers;

use App\Models\Testimonial; // Adjust based on your actual model name
use Illuminate\Http\Request;

class SpaController extends Controller
{
    public function index()
    {
        // Get your existing spa settings/data
        $spaSetting = SpaSetting::first(); // Adjust as needed
        $socialLinks = SocialLinks::first(); // Adjust as needed
        
        // Fetch testimonials (same as your testimonials page)
        $testimonials = Testimonial::latest()->paginate(6); // Adjust pagination as needed
        
        return view('spa', compact('spaSetting', 'socialLinks', 'testimonials'));
    }
}