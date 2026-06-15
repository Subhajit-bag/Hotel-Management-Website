<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBanquetController extends Controller
{
    private function uploadPath(string $relativePath): string
    {
        return base_path($relativePath);
    }

    private function storeImage(Request $request, string $field, ?string $oldPath = null): ?string
    {
        if (!$request->hasFile($field)) {
            return $oldPath;
        }

        if ($oldPath && file_exists($this->uploadPath($oldPath))) {
            unlink($this->uploadPath($oldPath));
        }

        $file = $request->file($field);
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $destinationPath = $this->uploadPath('uplodes/banquets/pic');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $file->move($destinationPath, $filename);

        return 'uplodes/banquets/pic/' . $filename;
    }

    public function index()
    {
        $banquetSetting = BanquetSetting::first();

        return view('admin.banquets.index', compact('banquetSetting'));
    }

    public function updateAbout(Request $request)
    {
        $request->validate([
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'section_label' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'about_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'about_title' => 'nullable|string|max:255',
            'about_description' => 'nullable|string',
            'about_points' => 'nullable|array',
            'about_points.*' => 'nullable|string|max:255',
            'inquiry_phone' => 'nullable|string|max:255',
        ]);

        $setting = BanquetSetting::firstOrCreate([]);
        $setting->banner_image = $this->storeImage($request, 'banner_image', $setting->banner_image);
        $setting->section_label = $request->section_label;
        $setting->title = $request->title;
        $setting->about_image = $this->storeImage($request, 'about_image', $setting->about_image);
        $setting->about_title = $request->about_title;
        $setting->about_description = $request->about_description;
        $setting->about_points = array_values(array_filter($request->about_points ?? []));
        $setting->inquiry_phone = $request->inquiry_phone;
        $setting->save();

        return redirect()->back()->with('success', 'Banquet about section updated successfully!');
    }

    public function updateSpaces(Request $request)
    {
        $request->validate([
            'spaces_label' => 'nullable|string|max:255',
            'spaces_title' => 'nullable|string|max:255',
            'spaces' => 'nullable|array',
            'spaces.*.name' => 'nullable|string|max:255',
            'spaces.*.guests' => 'nullable|string|max:255',
            'spaces.*.badge' => 'nullable|string|max:255',
            'spaces.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $setting = BanquetSetting::firstOrCreate([]);
        $existingSpaces = $setting->spaces ?? [];
        $spaces = [];

        foreach ($request->spaces ?? [] as $index => $spaceData) {
            $space = [
                'name' => $spaceData['name'] ?? '',
                'guests' => $spaceData['guests'] ?? '',
                'badge' => $spaceData['badge'] ?? '',
            ];

            if ($request->hasFile("spaces.{$index}.image")) {
                $space['image'] = $this->storeImage($request, "spaces.{$index}.image", $existingSpaces[$index]['image'] ?? null);
            } elseif (isset($existingSpaces[$index]['image'])) {
                $space['image'] = $existingSpaces[$index]['image'];
            }

            $spaces[] = $space;
        }

        $setting->spaces_label = $request->spaces_label;
        $setting->spaces_title = $request->spaces_title;
        $setting->spaces = $spaces;
        $setting->save();

        return redirect()->back()->with('success', 'Banquet spaces updated successfully!');
    }

    public function updateAmenities(Request $request)
    {
        $request->validate([
            'amenities_label' => 'nullable|string|max:255',
            'amenities_title' => 'nullable|string|max:255',
            'amenities' => 'nullable|array',
            'amenities.*.title' => 'nullable|string|max:255',
            'amenities.*.description' => 'nullable|string',
        ]);

        $setting = BanquetSetting::firstOrCreate([]);
        $setting->amenities_label = $request->amenities_label;
        $setting->amenities_title = $request->amenities_title;
        $setting->amenities = array_values($request->amenities ?? []);
        $setting->save();

        return redirect()->back()->with('success', 'Banquet amenities updated successfully!');
    }

    public function updateCta(Request $request)
    {
        $request->validate([
            'cta_title' => 'nullable|string|max:255',
        ]);

        $setting = BanquetSetting::firstOrCreate([]);
        $setting->cta_title = $request->cta_title;
        $setting->save();

        return redirect()->back()->with('success', 'Banquet CTA updated successfully!');
    }
}
