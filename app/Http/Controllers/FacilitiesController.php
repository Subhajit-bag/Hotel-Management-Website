<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\FacilityVideo;
use Illuminate\View\View;

class FacilitiesController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        $facilityVideo = FacilityVideo::query()
            ->where('status', 'active')
            ->orderByDesc('updated_at')
            ->first();

        return view('facilities', compact('facilities', 'facilityVideo'));
    }
}
