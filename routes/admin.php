<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Admin\AdminSocialLinkController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminFacilityController;
use App\Http\Controllers\Admin\AdminSpaController;
use App\Http\Controllers\Admin\AdminBanquetController;
use App\Http\Controllers\Admin\AdminRestaurantController;
use App\Http\Controllers\Admin\AdminAboutController;
use App\Http\Controllers\Admin\AdminLogoFooterController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminRoomController;
use App\Http\Controllers\Admin\AdminUserFeedbackController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Serve images from uplodes directory (outside public)
Route::get('uplodes/{path}', function ($path) {
    $fullPath = base_path('uplodes/' . $path);
    
    if (File::exists($fullPath)) {
        $mimeType = File::mimeType($fullPath);
        return response()->file($fullPath, ['Content-Type' => $mimeType]);
    }
    
    abort(404);
})->where('path', '.*');

// Also serve logo images from uplodes (they might be in uplodes/logos or uplodes/)
Route::get('logo-image/{filename}', function ($filename) {
    // Check in uplodes directory
    $fullPath = base_path('uplodes/' . $filename);
    
    if (!File::exists($fullPath)) {
        // Also check in uplodes/logos subdirectory
        $fullPath = base_path('uplodes/logos/' . $filename);
    }
    
    if (File::exists($fullPath)) {
        $mimeType = File::mimeType($fullPath);
        return response()->file($fullPath, ['Content-Type' => $mimeType]);
    }
    
    abort(404);
});

// Admin routes - frontend only
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', function () {
        return view('admin.login');
    })->name('login');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

// Backward-compatible alias: some views/layouts may still call route('login')
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('admin.login');

// FAQ Routes
Route::prefix('admin/faqs')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminFaqsController::class, 'index'])->name('admin.faqs');
    Route::post('/', [App\Http\Controllers\Admin\AdminFaqsController::class, 'storeFaq'])->name('admin.faq.store');
    Route::put('/{faq}', [App\Http\Controllers\Admin\AdminFaqsController::class, 'updateFaq'])->name('admin.faq.update');
    Route::delete('/{faq}', [App\Http\Controllers\Admin\AdminFaqsController::class, 'deleteFaq'])->name('admin.faq.delete');
    Route::post('/update-order', [App\Http\Controllers\Admin\AdminFaqsController::class, 'updateOrder'])->name('admin.faq.update-order');
    
    // Category Routes
    Route::get('/categories', [App\Http\Controllers\Admin\AdminFaqsController::class, 'categories'])->name('admin.faq.categories');
    Route::post('/categories', [App\Http\Controllers\Admin\AdminFaqsController::class, 'storeCategory'])->name('admin.faq.category.store');
    Route::put('/categories/{category}', [App\Http\Controllers\Admin\AdminFaqsController::class, 'updateCategory'])->name('admin.faq.category.update');
    Route::delete('/categories/{category}', [App\Http\Controllers\Admin\AdminFaqsController::class, 'deleteCategory'])->name('admin.faq.category.delete');
});

// Blog routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('social-links', [AdminSocialLinkController::class, 'index'])->name('social-links');
    Route::post('social-links/store', [AdminSocialLinkController::class, 'store'])->name('social-links.store');
    
    Route::get('facilities', [AdminFacilityController::class, 'index'])->name('facilities.index');
    Route::get('facilities/create', [AdminFacilityController::class, 'createFacility'])->name('facilities.create');
    Route::post('facilities', [AdminFacilityController::class, 'storeFacility'])->name('facilities.store');
    Route::get('facilities/{facility}/edit', [AdminFacilityController::class, 'editFacility'])->name('facilities.edit');
    Route::put('facilities/{facility}', [AdminFacilityController::class, 'updateFacility'])->name('facilities.update');
    Route::delete('facilities/{facility}', [AdminFacilityController::class, 'destroyFacility'])->name('facilities.destroy');
    Route::get('facilities/video/create', [AdminFacilityController::class, 'createVideo'])->name('facilities.video.create');
    Route::post('facilities/video', [AdminFacilityController::class, 'storeVideo'])->name('facilities.video.store');
    Route::put('facilities/video/{video}', [AdminFacilityController::class, 'updateVideo'])->name('facilities.video.update');
    Route::delete('facilities/video/{video}', [AdminFacilityController::class, 'destroyVideo'])->name('facilities.video.destroy');
    
    Route::post('gallery/videos', [AdminGalleryController::class, 'storeVideo'])->name('gallery.videos.store');
    Route::get('gallery/videos/{galleryVideo}/edit', [AdminGalleryController::class, 'editVideo'])->name('gallery.videos.edit');
    Route::put('gallery/videos/{galleryVideo}', [AdminGalleryController::class, 'updateVideo'])->name('gallery.videos.update');
    Route::delete('gallery/videos/{galleryVideo}', [AdminGalleryController::class, 'destroyVideo'])->name('gallery.videos.destroy');
    Route::resource('gallery', AdminGalleryController::class)->except(['show']);
    
    Route::resource('blogs', AdminBlogController::class);
    
    Route::post('testimonials/update-order', [AdminTestimonialController::class, 'updateOrder'])->name('testimonials.update-order');
    Route::post('testimonials/{testimonial}/toggle-status', [AdminTestimonialController::class, 'toggleStatus'])->name('testimonials.toggle-status');
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    Route::get('user-feedbacks', [AdminUserFeedbackController::class, 'index'])->name('user-feedbacks');
    
    // Rooms Management Routes
    Route::prefix('rooms')->name('rooms.')->group(function () {
        Route::get('/', [AdminRoomController::class, 'index'])->name('index');
        Route::get('/create', [AdminRoomController::class, 'create'])->name('create');
        Route::post('/', [AdminRoomController::class, 'store'])->name('store');
        Route::get('/{room}/edit', [AdminRoomController::class, 'edit'])->name('edit');
        Route::put('/{room}', [AdminRoomController::class, 'update'])->name('update');
        Route::delete('/{room}', [AdminRoomController::class, 'destroy'])->name('destroy');
    });
});

// Restaurant Routes
Route::prefix('admin/restaurant')->group(function () {
    Route::get('/', [AdminRestaurantController::class, 'index'])->name('admin.restaurant.index');
    Route::post('/update-hero', [AdminRestaurantController::class, 'updateHero'])->name('admin.restaurant.update-hero');
    Route::post('/update-about', [AdminRestaurantController::class, 'updateAbout'])->name('admin.restaurant.update-about');
    Route::post('/update-menu', [AdminRestaurantController::class, 'updateMenu'])->name('admin.restaurant.update-menu');
    Route::post('/update-video', [AdminRestaurantController::class, 'updateVideo'])->name('admin.restaurant.update-video');
    Route::post('/update-values', [AdminRestaurantController::class, 'updateValues'])->name('admin.restaurant.update-values');
    Route::post('/update-testimonials', [AdminRestaurantController::class, 'updateTestimonials'])->name('admin.restaurant.update-testimonials');
    Route::post('/update-cta', [AdminRestaurantController::class, 'updateCta'])->name('admin.restaurant.update-cta');
});

// Spa Routes
Route::prefix('admin/spa')->group(function () {
    Route::get('/', [AdminSpaController::class, 'index'])->name('admin.spa.index');
    Route::post('/update-hero', [AdminSpaController::class, 'updateHero'])->name('admin.spa.update-hero');
    Route::post('/update-cards', [AdminSpaController::class, 'updateCards'])->name('admin.spa.update-cards');
    Route::post('/update-video', [AdminSpaController::class, 'updateVideo'])->name('admin.spa.update-video');
    Route::post('/update-features', [AdminSpaController::class, 'updateFeatures'])->name('admin.spa.update-features');
    Route::delete('/delete-card-image/{cardIndex}', [AdminSpaController::class, 'deleteCardImage'])->name('admin.spa.delete-card-image');
    Route::delete('/delete-feature-icon/{featureIndex}', [AdminSpaController::class, 'deleteFeatureIcon'])->name('admin.spa.delete-feature-icon');
});

// Banquets Routes
Route::prefix('admin/banquets')->group(function () {
    Route::get('/', [AdminBanquetController::class, 'index'])->name('admin.banquets.index');
    Route::post('/update-about', [AdminBanquetController::class, 'updateAbout'])->name('admin.banquets.update-about');
    Route::post('/update-spaces', [AdminBanquetController::class, 'updateSpaces'])->name('admin.banquets.update-spaces');
    Route::post('/update-amenities', [AdminBanquetController::class, 'updateAmenities'])->name('admin.banquets.update-amenities');
    Route::post('/update-cta', [AdminBanquetController::class, 'updateCta'])->name('admin.banquets.update-cta');
});

// About Us Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/about', [AdminAboutController::class, 'index'])->name('about.index');
    Route::post('/about/section1', [AdminAboutController::class, 'updateSection1'])->name('about.section1.update');
    Route::post('/about/section2', [AdminAboutController::class, 'updateSection2'])->name('about.section2.update');
    Route::post('/about/section3', [AdminAboutController::class, 'updateSection3'])->name('about.section3.update');
    Route::post('/about/keypoint/add', [AdminAboutController::class, 'addKeypoint'])->name('about.keypoint.add');
    Route::put('/about/keypoint/{id}', [AdminAboutController::class, 'updateKeypoint'])->name('about.keypoint.update');
    Route::delete('/about/keypoint/{id}', [AdminAboutController::class, 'deleteKeypoint'])->name('about.keypoint.delete');
    Route::post('/about/keypoints/reorder', [AdminAboutController::class, 'reorderKeypoints'])->name('about.keypoints.reorder');
});

// Logo & Footer Settings Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/logo-footer', [AdminLogoFooterController::class, 'index'])->name('logo-footer.index');
    Route::put('/logo-footer', [AdminLogoFooterController::class, 'update'])->name('logo-footer.update');
});

// Home Settings Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/home-settings', [AdminHomeController::class, 'index'])->name('admin.home.index');
    Route::put('/home-settings', [AdminHomeController::class, 'update'])->name('admin.home.update');
});
