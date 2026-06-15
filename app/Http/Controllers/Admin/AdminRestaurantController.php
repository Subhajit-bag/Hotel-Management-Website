<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminRestaurantController extends Controller
{
    private function uploadPath(string $relativePath): string
    {
        return base_path($relativePath);
    }

    private function storeFile(Request $request, string $field, string $folder, ?string $oldPath = null): ?string
    {
        if (!$request->hasFile($field)) {
            return $oldPath;
        }

        return $this->storeUploadedFile($request->file($field), $folder, $oldPath);
    }

    private function storeUploadedFile($file, string $folder, ?string $oldPath = null): ?string
    {
        if (!$file || !$file->isValid()) {
            return $oldPath;
        }

        if ($oldPath && file_exists($this->uploadPath($oldPath))) {
            unlink($this->uploadPath($oldPath));
        }

        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $destinationPath = $this->uploadPath($folder);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $filename);

        return $folder . '/' . $filename;
    }

    private function storePic(Request $request, string $field, ?string $oldPath = null): ?string
    {
        return $this->storeFile($request, $field, 'uplodes/restaurant/pic', $oldPath);
    }

    private function storeIcon(Request $request, string $field, ?string $oldPath = null): ?string
    {
        return $this->storeFile($request, $field, 'uplodes/restaurant/icon', $oldPath);
    }

    private function storeUploadedIcon($file, ?string $oldPath = null): ?string
    {
        return $this->storeUploadedFile($file, 'uplodes/restaurant/icon', $oldPath);
    }

    public function index()
    {
        $restaurantSetting = RestaurantSetting::first();

        return view('admin.restaurant.index', compact('restaurantSetting'));
    }

    public function updateHero(Request $request)
    {
        $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $setting->hero_title = $request->hero_title;
        $setting->hero_image = $this->storePic($request, 'hero_image', $setting->hero_image);
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant hero section updated successfully!');
    }

    public function updateAbout(Request $request)
    {
        $request->validate([
            'about_label' => 'nullable|string|max:255',
            'about_title' => 'nullable|string|max:255',
            'about_description' => 'nullable|string',
            'about_description_2' => 'nullable|string',
            'about_timings' => 'nullable|array',
            'about_timings.*.label' => 'nullable|string|max:255',
            'about_timings.*.time' => 'nullable|string|max:255',
            'reservation_phone' => 'nullable|string|max:255',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'about_image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'circle_text' => 'nullable|string|max:255',
            'circle_icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:2048',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $setting->about_label = $request->about_label;
        $setting->about_title = $request->about_title;
        $setting->about_description = $request->about_description;
        $setting->about_description_2 = $request->about_description_2;
        $setting->about_timings = array_values($request->about_timings ?? []);
        $setting->reservation_phone = $request->reservation_phone;
        $setting->about_image = $this->storePic($request, 'about_image', $setting->about_image);
        $setting->about_image_2 = $this->storePic($request, 'about_image_2', $setting->about_image_2);
        $setting->circle_text = $request->circle_text;
        $setting->circle_icon = $this->storeIcon($request, 'circle_icon', $setting->circle_icon);
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant about section updated successfully!');
    }

    public function updateMenu(Request $request)
    {
        $request->validate([
            'menu_label' => 'nullable|string|max:255',
            'menu_title' => 'nullable|string|max:255',
            'menu_categories' => 'nullable|array',
            'menu_categories.*.title' => 'nullable|string|max:255',
            'menu_categories.*.items' => 'nullable|array',
            'menu_categories.*.items.*.name' => 'nullable|string|max:255',
            'menu_categories.*.items.*.description' => 'nullable|string',
            'menu_categories.*.items.*.price' => 'nullable|string|max:255',
            'full_menu_url' => 'nullable|string|max:255',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $setting->menu_label = $request->menu_label;
        $setting->menu_title = $request->menu_title;
        $setting->menu_categories = array_values($request->menu_categories ?? []);
        $setting->full_menu_url = $request->full_menu_url;
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant menu updated successfully!');
    }

    public function updateVideo(Request $request)
    {
        $request->validate([
            'video_title' => 'nullable|string|max:255',
            'video_description' => 'nullable|string',
            'video_url' => 'nullable|string|max:255',
            'video_bg_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $setting->video_title = $request->video_title;
        $setting->video_description = $request->video_description;
        $setting->video_url = $request->video_url;
        $setting->video_bg_image = $this->storePic($request, 'video_bg_image', $setting->video_bg_image);
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant video section updated successfully!');
    }

    public function updateValues(Request $request)
    {
        $request->validate([
            'values_label' => 'nullable|string|max:255',
            'values_title' => 'nullable|string|max:255',
            'values' => 'nullable|array',
            'values.*.title' => 'nullable|string|max:255',
            'values.*.description' => 'nullable|string',
            'values.*.icon' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,ico,avif|max:5120',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $existingValues = $setting->values ?? [];
        $values = [];

        foreach ($request->values ?? [] as $index => $valueData) {
            $value = [
                'title' => $valueData['title'] ?? '',
                'description' => $valueData['description'] ?? '',
            ];

            $iconFile = $request->file("values.{$index}.icon");

            if ($iconFile && $iconFile->isValid()) {
                $value['icon'] = $this->storeUploadedIcon($iconFile, $existingValues[$index]['icon'] ?? null);
            } elseif (isset($existingValues[$index]['icon'])) {
                $value['icon'] = $existingValues[$index]['icon'];
            }

            $values[] = $value;
        }

        $setting->values_label = $request->values_label;
        $setting->values_title = $request->values_title;
        $setting->values = $values;
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant values updated successfully!');
    }

    public function updateTestimonials(Request $request)
    {
        $request->validate([
            'testimonials_label' => 'nullable|string|max:255',
            'testimonials_title' => 'nullable|string|max:255',
            'testimonials' => 'nullable|array',
            'testimonials.*.text' => 'nullable|string',
            'testimonials.*.name' => 'nullable|string|max:255',
            'testimonials.*.from' => 'nullable|string|max:255',
            'testimonials.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'tripadvisor_url' => 'nullable|string|max:255',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $existingTestimonials = $setting->testimonials ?? [];
        $testimonials = [];

        foreach ($request->testimonials ?? [] as $index => $testimonialData) {
            $testimonial = [
                'text' => $testimonialData['text'] ?? '',
                'name' => $testimonialData['name'] ?? '',
                'from' => $testimonialData['from'] ?? '',
            ];

            if ($request->hasFile("testimonials.{$index}.image")) {
                $testimonial['image'] = $this->storePic($request, "testimonials.{$index}.image", $existingTestimonials[$index]['image'] ?? null);
            } elseif (isset($existingTestimonials[$index]['image'])) {
                $testimonial['image'] = $existingTestimonials[$index]['image'];
            }

            $testimonials[] = $testimonial;
        }

        $setting->testimonials_label = $request->testimonials_label;
        $setting->testimonials_title = $request->testimonials_title;
        $setting->testimonials = $testimonials;
        $setting->tripadvisor_url = $request->tripadvisor_url;
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant testimonials updated successfully!');
    }

    public function updateCta(Request $request)
    {
        $request->validate([
            'cta_title' => 'nullable|string|max:255',
        ]);

        $setting = RestaurantSetting::firstOrCreate([]);
        $setting->cta_title = $request->cta_title;
        $setting->save();

        return redirect()->back()->with('success', 'Restaurant CTA updated successfully!');
    }
}
