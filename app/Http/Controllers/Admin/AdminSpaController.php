<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminSpaController extends Controller
{
    private function uploadPath(string $relativePath): string
    {
        return base_path($relativePath);
    }

    public function index()
    {
        $spaSetting = SpaSetting::first();
        return view('admin.spa.index', compact('spaSetting'));
    }

    public function updateHero(Request $request)
    {
        $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_description_2' => 'nullable|string',
            'hero_timings' => 'nullable|array',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $spaSetting = SpaSetting::firstOrCreate([]);

        $spaSetting->hero_title = $request->hero_title;
        $spaSetting->hero_description = $request->hero_description;
        $spaSetting->hero_description_2 = $request->hero_description_2;
        
        if ($request->has('hero_timings')) {
            $spaSetting->hero_timings = $request->hero_timings;
        }

        if ($request->hasFile('hero_image')) {
            // Delete old image if exists
            if ($spaSetting->hero_image && file_exists($this->uploadPath($spaSetting->hero_image))) {
                unlink($this->uploadPath($spaSetting->hero_image));
            }
            
            $file = $request->file('hero_image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $destinationPath = $this->uploadPath('uplodes/spa/pic');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $file->move($destinationPath, $filename);
            $spaSetting->hero_image = 'uplodes/spa/pic/' . $filename;
        }

        $spaSetting->save();

        return redirect()->back()->with('success', 'Hero section updated successfully!');
    }

    public function updateCards(Request $request)
    {
        $request->validate([
            'cards' => 'nullable|array',
            'cards.*.title' => 'nullable|string|max:255',
            'cards.*.description' => 'nullable|string',
            'cards.*.time' => 'nullable|string',
            'cards.*.price' => 'nullable|string',
            'cards.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $spaSetting = SpaSetting::firstOrCreate([]);
        $existingCards = $spaSetting->cards ?? [];

        if ($request->has('cards')) {
            $cards = [];
            foreach ($request->cards as $index => $cardData) {
                $card = [
                    'title' => $cardData['title'] ?? '',
                    'description' => $cardData['description'] ?? '',
                    'time' => $cardData['time'] ?? '',
                    'price' => $cardData['price'] ?? '',
                ];

                // Handle image upload for each card
                if ($request->hasFile("cards.{$index}.image")) {
                    $file = $request->file("cards.{$index}.image");
                    $filename = time() . '_' . $index . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $destinationPath = $this->uploadPath('uplodes/spa/pic');
                    
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }
                    
                    $file->move($destinationPath, $filename);
                    $card['image'] = 'uplodes/spa/pic/' . $filename;
                } elseif (isset($existingCards[$index]['image'])) {
                    $card['image'] = $existingCards[$index]['image'];
                }

                $cards[] = $card;
            }
            $spaSetting->cards = $cards;
        }

        $spaSetting->save();

        return redirect()->back()->with('success', 'Cards section updated successfully!');
    }

    public function updateVideo(Request $request)
    {
        $request->validate([
            'video_title' => 'nullable|string|max:255',
            'video_description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'video_bg_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $spaSetting = SpaSetting::firstOrCreate([]);

        $spaSetting->video_title = $request->video_title;
        $spaSetting->video_description = $request->video_description;
        $spaSetting->video_url = $request->video_url;

        if ($request->hasFile('video_bg_image')) {
            if ($spaSetting->video_bg_image && file_exists($this->uploadPath($spaSetting->video_bg_image))) {
                unlink($this->uploadPath($spaSetting->video_bg_image));
            }
            
            $file = $request->file('video_bg_image');
            $filename = time() . '_video_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $destinationPath = $this->uploadPath('uplodes/spa/pic');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $file->move($destinationPath, $filename);
            $spaSetting->video_bg_image = 'uplodes/spa/pic/' . $filename;
        }

        $spaSetting->save();

        return redirect()->back()->with('success', 'Video section updated successfully!');
    }

    public function updateFeatures(Request $request)
    {
        $request->validate([
            'features' => 'nullable|array',
            'features.*.title' => 'nullable|string|max:255',
            'features.*.description' => 'nullable|string',
            'features.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:2048',
        ]);

        $spaSetting = SpaSetting::firstOrCreate([]);
        $existingFeatures = $spaSetting->features ?? [];

        if ($request->has('features')) {
            $features = [];
            foreach ($request->features as $index => $featureData) {
                $feature = [
                    'title' => $featureData['title'] ?? '',
                    'description' => $featureData['description'] ?? '',
                ];

                // Handle icon upload for each feature
                if ($request->hasFile("features.{$index}.icon")) {
                    $file = $request->file("features.{$index}.icon");
                    $filename = time() . '_icon_' . $index . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $destinationPath = $this->uploadPath('uplodes/spa/icon');
                    
                    if (!file_exists($destinationPath)) {
                        mkdir($destinationPath, 0777, true);
                    }
                    
                    $file->move($destinationPath, $filename);
                    $feature['icon'] = 'uplodes/spa/icon/' . $filename;
                } elseif (isset($existingFeatures[$index]['icon'])) {
                    $feature['icon'] = $existingFeatures[$index]['icon'];
                }

                $features[] = $feature;
            }
            $spaSetting->features = $features;
        }

        $spaSetting->save();

        return redirect()->back()->with('success', 'Features section updated successfully!');
    }

    public function deleteCardImage($cardIndex)
    {
        $spaSetting = SpaSetting::first();
        if ($spaSetting && isset($spaSetting->cards[$cardIndex]['image'])) {
            $imagePath = $this->uploadPath($spaSetting->cards[$cardIndex]['image']);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            unset($spaSetting->cards[$cardIndex]['image']);
            $spaSetting->save();
        }
        return response()->json(['success' => true]);
    }

    public function deleteFeatureIcon($featureIndex)
    {
        $spaSetting = SpaSetting::first();
        if ($spaSetting && isset($spaSetting->features[$featureIndex]['icon'])) {
            $iconPath = $this->uploadPath($spaSetting->features[$featureIndex]['icon']);
            if (file_exists($iconPath)) {
                unlink($iconPath);
            }
            unset($spaSetting->features[$featureIndex]['icon']);
            $spaSetting->save();
        }
        return response()->json(['success' => true]);
    }
}
