<?php

namespace App\Http\Controllers;

use App\Models\AboutUsSection1;
use App\Models\AboutUsSection2;
use App\Models\AboutUsSection3;
use App\Models\Facility;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // Fetch all about sections from database
        $section1 = AboutUsSection1::first();
        $section2 = AboutUsSection2::first();
        $section3 = AboutUsSection3::first();

        // Fetch social links for phone number
        $socialLinks = SocialLink::first();

        // Get keypoints for section 2
        $keypoints = [];
        if ($section2) {
            $keypoints = $section2->keypoints()->orderBy('order')->get();
        }

        // Amenities shown on the About page
        $facilities = Facility::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        $testimonials = Testimonial::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        return view('about-us', compact('section1', 'section2', 'section3', 'socialLinks', 'keypoints', 'facilities', 'testimonials'));
    }
}

