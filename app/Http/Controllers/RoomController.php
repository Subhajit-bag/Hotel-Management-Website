<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\SocialLink;
use App\Models\Facility;
use App\Models\FacilityVideo;
use Illuminate\Http\Request;


class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->get();

        $socialLinks = SocialLink::first();

        // Amenities cards for rooms page (match facilities page)
        $facilities = Facility::query()
            ->where('status', 'active')
            ->orderBy('order')
            ->orderByDesc('created_at')
            ->get();

        $facilityVideo = FacilityVideo::query()
            ->where('status', 'active')
            ->orderByDesc('updated_at')
            ->first();

        return view('rooms-2', compact('rooms', 'socialLinks', 'facilities', 'facilityVideo'));

    }
    
    public function show($slug)
    {
        // Get the current room
        $room = Room::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();
        
        // Get other active rooms excluding the current one
        $otherRooms = Room::where('is_active', 1)
            ->where('id', '!=', $room->id)
            ->orderBy('sort_order')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();
        
        $socialLinks = SocialLink::first();
        
        // Debug: Check if other rooms exist (remove after testing)
        // \Log::info('Other Rooms Count: ' . $otherRooms->count());
        
        return view('room-details', compact('room', 'otherRooms', 'socialLinks'));
    }
}