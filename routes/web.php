<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqsController;
use App\Http\Controllers\FacilitiesController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\TestimonialsController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;
use App\Models\Blog;
use App\Models\SpaSetting;
use App\Models\BanquetSetting;
use App\Models\RestaurantSetting;
use App\Models\SocialLink;
use App\Models\Testimonial;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home - Using HomeController for dynamic content
Route::get('/', [HomeController::class, 'index'])->name('home');

// Pages
Route::get('/about-us', [AboutController::class, 'index'])->name('about');

Route::get('/booking', function () {
    return view('booking');
})->name('booking');

Route::get('/banquets', function () {
    $banquetSetting = BanquetSetting::first();
    return view('banquets', compact('banquetSetting'));
})->name('banquets');

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');

// Coming Soon - Pass homeSetting to show admin uploaded image
Route::get('/coming-soon', function () {
    $homeSetting = \App\Models\HomeSetting::first();
    return view('coming-soon', compact('homeSetting'));
})->name('coming-soon');

Route::get('/contact-us', [ContactController::class, 'index'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/facilities', [FacilitiesController::class, 'index'])->name('facilities');

Route::get('/faqs', [FaqsController::class, 'index'])->name('faqs');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

Route::get('/payment', function () {
    return view('payment');
})->name('payment');

Route::get('/restaurant', function () {
    $restaurantSetting = RestaurantSetting::first();
    $socialLinks = SocialLink::first();
    $testimonials = Testimonial::query()
        ->where('status', 'active')
        ->orderBy('order')
        ->orderByDesc('created_at')
        ->get();

    return view('restaurant', compact('restaurantSetting', 'socialLinks', 'testimonials'));
})->name('restaurant');

// Room Routes (Dynamic from Database)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
Route::get('/room/{slug}', [RoomController::class, 'show'])->name('room-details');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/spa', function () {
    $spaSetting = SpaSetting::first();

    $testimonials = Testimonial::query()
        ->where('status', 'active')
        ->orderBy('order')
        ->orderByDesc('created_at')
        ->get();

    return view('spa', compact('spaSetting', 'testimonials'));
})->name('spa');

Route::get('/testimonials', [TestimonialsController::class, 'index'])->name('testimonials');
Route::get('/testimonials/feed', [TestimonialsController::class, 'feed'])->name('testimonials.feed');

require __DIR__.'/admin.php';

// Upload Routes for serving files from uplodes directory
Route::get('/uplodes/blog_cards/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/blog_cards/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.blog-cards.show');

Route::get('/uplodes/blog_cards_details/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/blog_cards_details/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.blog-cards-details.show');

Route::get('/uplodes/testimonials/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/testimonials/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.testimonials.show');

Route::get('/uplodes/gallery/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/gallery/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.gallery.show');

Route::get('/uplodes/gallery/video/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/gallery/video/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.gallery.video.show');

Route::get('/uplodes/facilities/icons/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/facilities/icons/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.facilities.icons.show');

Route::get('/uplodes/facilities/youtube_bg/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/facilities/youtube_bg/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.facilities.youtube-bg.show');

Route::get('/uplodes/spa/pic/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/spa/pic/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.spa.pic.show');

Route::get('/uplodes/spa/icon/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/spa/icon/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.spa.icon.show');

Route::get('/uplodes/banquets/pic/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/banquets/pic/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.banquets.pic.show');

Route::get('/uplodes/restaurant/pic/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/restaurant/pic/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.restaurant.pic.show');

Route::get('/uplodes/restaurant/icon/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/restaurant/icon/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.restaurant.icon.show');

// Room Icon Upload Routes
Route::get('/uplodes/rooms/icons/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/rooms/icons/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.rooms.icons.show');

Route::get('/uplodes/rooms/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/rooms/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.rooms.show');

Route::get('/uplodes/rooms/gallery/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/rooms/gallery/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.rooms.gallery.show');

// Home Images Upload Route
Route::get('/uplodes/home/{filename}', function (string $filename) {
    abort_unless(preg_match('/^[A-Za-z0-9_.-]+$/', $filename), 404);

    $path = base_path('uplodes/home/' . $filename);

    abort_unless(is_file($path), 404);

    return response()->file($path);
})->name('uploads.home.show');

// Fallback Route
Route::fallback(function () {
    abort(404);
});
