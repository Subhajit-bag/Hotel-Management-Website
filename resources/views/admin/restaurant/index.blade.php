@extends('layouts.app')

@section('title', 'Restaurant Management')

@section('content')
@php
    $defaultTimings = [
        ['label' => 'Breakfast', 'time' => '7.00am - 10.30am'],
        ['label' => 'Lunch', 'time' => '11.00am - 3.00pm'],
        ['label' => 'Dinner', 'time' => '7.00pm - 11.00pm'],
    ];
    $defaultMenuCategories = [
        ['title' => 'Starters', 'items' => [
            ['name' => 'Heirloom Tomato & Burrata', 'description' => 'Basil oil, aged balsamic pearls', 'price' => '22'],
            ['name' => 'Seared Scallops', 'description' => 'Cauliflower puree, citrus beurre blanc', 'price' => '24'],
        ]],
        ['title' => 'Main Courses', 'items' => [
            ['name' => 'Grilled Norwegian Salmon', 'description' => 'Salmon fillet with lemon butter sauce and asparagus.', 'price' => '38'],
            ['name' => 'US Prime Beef Tenderloin', 'description' => 'Premium tenderloin with red wine reduction and truffle mash.', 'price' => '58'],
        ]],
        ['title' => 'Desserts', 'items' => [
            ['name' => 'Valrhona Chocolate Fondant', 'description' => 'Warm chocolate cake with molten center, with vanilla ice cream.', 'price' => '18'],
            ['name' => 'Classic Creme Brulee', 'description' => 'Silky vanilla custard with caramelized sugar crust.', 'price' => '16'],
        ]],
    ];
    $defaultValues = [
        ['title' => 'Quality Food', 'description' => 'We use fresh ingredients and careful preparation to deliver food you can trust and enjoy.'],
        ['title' => 'Great Service', 'description' => 'We treat every guest with respect, warmth, and attention.'],
        ['title' => 'Consistency', 'description' => 'We aim to provide the same quality and experience every time you visit.'],
    ];
    $timings = $restaurantSetting->about_timings ?? $defaultTimings;
    $menuCategories = $restaurantSetting->menu_categories ?? $defaultMenuCategories;
    $values = $restaurantSetting->values ?? $defaultValues;
@endphp

<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Restaurant Management</h3>
                <a href="{{ route('restaurant') }}" target="_blank" class="btn btn-outline-secondary">View Page</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Hero Section</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurant.update-hero') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="hero_title" class="form-control" value="{{ $restaurantSetting->hero_title ?? 'Restaurant' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Hero Image</label>
                                <input type="file" name="hero_image" class="form-control" accept="image/*">
                                @if($restaurantSetting->hero_image ?? false)
                                    <img src="{{ asset($restaurantSetting->hero_image) }}" alt="Hero" class="mt-2 rounded" style="max-height: 90px;">
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Hero</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">About Section</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurant.update-about') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Small Label</label>
                                <input type="text" name="about_label" class="form-control" value="{{ $restaurantSetting->about_label ?? 'Meal with us' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Reservation Phone</label>
                                <input type="text" name="reservation_phone" class="form-control" value="{{ $restaurantSetting->reservation_phone ?? '(+060) 444 5346' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="about_title" class="form-control" value="{{ $restaurantSetting->about_title ?? 'A Hotel Restaurant Serves Meals to Both Guests and Visitors' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Description 1</label>
                                <textarea name="about_description" class="form-control" rows="3">{{ $restaurantSetting->about_description ?? 'The Mist introduces guests to a memorable experience in dining out, fast becoming a preferred choice in dining out.' }}</textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Description 2</label>
                                <textarea name="about_description_2" class="form-control" rows="3">{{ $restaurantSetting->about_description_2 ?? 'The Mist offers a choice of dining options available to our guests with a zest for the good life.' }}</textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">About Image 1</label>
                                <input type="file" name="about_image" class="form-control" accept="image/*">
                                @if($restaurantSetting->about_image ?? false)
                                    <img src="{{ asset($restaurantSetting->about_image) }}" alt="About" class="mt-2 rounded" style="max-height: 90px;">
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">About Image 2</label>
                                <input type="file" name="about_image_2" class="form-control" accept="image/*">
                                @if($restaurantSetting->about_image_2 ?? false)
                                    <img src="{{ asset($restaurantSetting->about_image_2) }}" alt="About 2" class="mt-2 rounded" style="max-height: 90px;">
                                @endif
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Circle Icon Image</label>
                                <input type="file" name="circle_icon" class="form-control" accept="image/*">
                                @if($restaurantSetting->circle_icon ?? false)
                                    <img src="{{ asset($restaurantSetting->circle_icon) }}" alt="Circle icon" class="mt-2 rounded" style="max-height: 60px;">
                                @endif
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Circle Text</label>
                                <input type="text" name="circle_text" class="form-control" value="{{ $restaurantSetting->circle_text ?? 'Feel Fuller * Eat Better *' }}">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Timings</label>
                                <div id="timings-wrapper">
                                    @foreach($timings as $index => $timing)
                                        <div class="row mb-2 timing-item">
                                            <div class="col-md-5"><input type="text" name="about_timings[{{ $index }}][label]" class="form-control" placeholder="Breakfast" value="{{ $timing['label'] ?? '' }}"></div>
                                            <div class="col-md-6"><input type="text" name="about_timings[{{ $index }}][time]" class="form-control" placeholder="7.00am - 10.30am" value="{{ $timing['time'] ?? '' }}"></div>
                                            <div class="col-md-1"><button type="button" class="btn btn-danger remove-timing">Remove</button></div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-timing" class="btn btn-sm btn-secondary">Add Timing</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update About</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Menu Section</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurant.update-menu') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label">Label</label><input type="text" name="menu_label" class="form-control" value="{{ $restaurantSetting->menu_label ?? 'Meal options' }}"></div>
                            <div class="col-md-6 mb-3"><label class="form-label">Title</label><input type="text" name="menu_title" class="form-control" value="{{ $restaurantSetting->menu_title ?? 'Restaurant Menu' }}"></div>
                        </div>
                        <div id="menu-wrapper">
                            @foreach($menuCategories as $categoryIndex => $category)
                                <div class="card mb-3 menu-category">
                                    <div class="card-body">
                                        <div class="input-group mb-3">
                                            <span class="input-group-text">Category</span>
                                            <input type="text" name="menu_categories[{{ $categoryIndex }}][title]" class="form-control" value="{{ $category['title'] ?? '' }}">
                                            <button type="button" class="btn btn-danger remove-category">Remove</button>
                                        </div>
                                        <div class="menu-items">
                                            @foreach(($category['items'] ?? []) as $itemIndex => $item)
                                                <div class="row mb-2 menu-item">
                                                    <div class="col-md-3"><input type="text" name="menu_categories[{{ $categoryIndex }}][items][{{ $itemIndex }}][name]" class="form-control" placeholder="Item name" value="{{ $item['name'] ?? '' }}"></div>
                                                    <div class="col-md-5"><input type="text" name="menu_categories[{{ $categoryIndex }}][items][{{ $itemIndex }}][description]" class="form-control" placeholder="Description" value="{{ $item['description'] ?? '' }}"></div>
                                                    <div class="col-md-2"><input type="text" name="menu_categories[{{ $categoryIndex }}][items][{{ $itemIndex }}][price]" class="form-control" placeholder="Price" value="{{ $item['price'] ?? '' }}"></div>
                                                    <div class="col-md-2"><button type="button" class="btn btn-danger remove-menu-item">Remove</button></div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-sm btn-secondary add-menu-item" data-category="{{ $categoryIndex }}">Add Menu Item</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-category" class="btn btn-secondary mb-3">Add Category</button>
                        <button type="submit" class="btn btn-primary">Update Menu</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Video Section</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurant.update-video') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label">Title</label><input type="text" name="video_title" class="form-control" value="{{ $restaurantSetting->video_title ?? 'Experience Luxurious Dining' }}"></div>
                            <div class="col-md-6 mb-3"><label class="form-label">Video URL</label><input type="text" name="video_url" class="form-control" value="{{ $restaurantSetting->video_url ?? 'https://www.youtube.com/embed/xPPLbEFbCAo' }}"></div>
                            <div class="col-md-6 mb-3"><label class="form-label">Description</label><textarea name="video_description" class="form-control" rows="3">{{ $restaurantSetting->video_description ?? 'Crafted with precision. Served with distinction.' }}</textarea></div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Background Image</label>
                                <input type="file" name="video_bg_image" class="form-control" accept="image/*">
                                @if($restaurantSetting->video_bg_image ?? false)
                                    <img src="{{ asset($restaurantSetting->video_bg_image) }}" alt="Video background" class="mt-2 rounded" style="max-height: 90px;">
                                @endif
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Video</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Values Section</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurant.update-values') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3"><label class="form-label">Label</label><input type="text" name="values_label" class="form-control" value="{{ $restaurantSetting->values_label ?? 'Our Values' }}"></div>
                            <div class="col-md-6 mb-3"><label class="form-label">Title</label><input type="text" name="values_title" class="form-control" value="{{ $restaurantSetting->values_title ?? 'The Heart of Our Restaurant' }}"></div>
                        </div>
                        <div id="values-wrapper">
                            @foreach($values as $index => $value)
                                <div class="card mb-3 value-item">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 mb-3"><label class="form-label">Title</label><input type="text" name="values[{{ $index }}][title]" class="form-control" value="{{ $value['title'] ?? '' }}"></div>
                                            <div class="col-md-5 mb-3"><label class="form-label">Description</label><textarea name="values[{{ $index }}][description]" class="form-control" rows="2">{{ $value['description'] ?? '' }}</textarea></div>
                                            <div class="col-md-3 mb-3">
                                                <label class="form-label">Icon Image</label>
                                                <input type="file" name="values[{{ $index }}][icon]" class="form-control" accept=".jpg,.jpeg,.png,.gif,.svg,.webp,.ico,.avif,image/*">
                                                @if(!empty($value['icon']))
                                                    <div class="mt-2 admin-icon-preview">
                                                        <img src="{{ asset($value['icon']) }}" alt="Icon">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-danger remove-value">Remove Value</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-value" class="btn btn-secondary mb-3">Add Value</button>
                        <button type="submit" class="btn btn-primary">Update Values</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Call To Action</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.restaurant.update-cta') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">CTA Title</label>
                            <input type="text" name="cta_title" class="form-control" value="{{ $restaurantSetting->cta_title ?? 'The Most Memorable Rest Time Starts at The Mist' }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Update CTA</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let timingIndex = {{ count($timings) }};
    let categoryIndex = {{ count($menuCategories) }};
    let valueIndex = {{ count($values) }};

    document.getElementById('add-timing')?.addEventListener('click', function() {
        document.getElementById('timings-wrapper').insertAdjacentHTML('beforeend', `
            <div class="row mb-2 timing-item">
                <div class="col-md-5"><input type="text" name="about_timings[${timingIndex}][label]" class="form-control" placeholder="Breakfast"></div>
                <div class="col-md-6"><input type="text" name="about_timings[${timingIndex}][time]" class="form-control" placeholder="7.00am - 10.30am"></div>
                <div class="col-md-1"><button type="button" class="btn btn-danger remove-timing">Remove</button></div>
            </div>
        `);
        timingIndex++;
    });

    document.getElementById('add-category')?.addEventListener('click', function() {
        document.getElementById('menu-wrapper').insertAdjacentHTML('beforeend', `
            <div class="card mb-3 menu-category">
                <div class="card-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text">Category</span>
                        <input type="text" name="menu_categories[${categoryIndex}][title]" class="form-control">
                        <button type="button" class="btn btn-danger remove-category">Remove</button>
                    </div>
                    <div class="menu-items"></div>
                    <button type="button" class="btn btn-sm btn-secondary add-menu-item" data-category="${categoryIndex}">Add Menu Item</button>
                </div>
            </div>
        `);
        categoryIndex++;
    });

    document.getElementById('add-value')?.addEventListener('click', function() {
        document.getElementById('values-wrapper').insertAdjacentHTML('beforeend', `
            <div class="card mb-3 value-item">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3"><label class="form-label">Title</label><input type="text" name="values[${valueIndex}][title]" class="form-control"></div>
                        <div class="col-md-5 mb-3"><label class="form-label">Description</label><textarea name="values[${valueIndex}][description]" class="form-control" rows="2"></textarea></div>
                        <div class="col-md-3 mb-3"><label class="form-label">Icon Image</label><input type="file" name="values[${valueIndex}][icon]" class="form-control" accept=".jpg,.jpeg,.png,.gif,.svg,.webp,.ico,.avif,image/*"></div>
                    </div>
                    <button type="button" class="btn btn-danger remove-value">Remove Value</button>
                </div>
            </div>
        `);
        valueIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-timing')) e.target.closest('.timing-item')?.remove();
        if (e.target.classList.contains('remove-category')) e.target.closest('.menu-category')?.remove();
        if (e.target.classList.contains('remove-menu-item')) e.target.closest('.menu-item')?.remove();
        if (e.target.classList.contains('remove-value')) e.target.closest('.value-item')?.remove();
        if (e.target.classList.contains('add-menu-item')) {
            const category = e.target.dataset.category;
            const wrapper = e.target.closest('.card-body').querySelector('.menu-items');
            const itemIndex = wrapper.querySelectorAll('.menu-item').length;
            wrapper.insertAdjacentHTML('beforeend', `
                <div class="row mb-2 menu-item">
                    <div class="col-md-3"><input type="text" name="menu_categories[${category}][items][${itemIndex}][name]" class="form-control" placeholder="Item name"></div>
                    <div class="col-md-5"><input type="text" name="menu_categories[${category}][items][${itemIndex}][description]" class="form-control" placeholder="Description"></div>
                    <div class="col-md-2"><input type="text" name="menu_categories[${category}][items][${itemIndex}][price]" class="form-control" placeholder="Price"></div>
                    <div class="col-md-2"><button type="button" class="btn btn-danger remove-menu-item">Remove</button></div>
                </div>
            `);
        }
    });
</script>
@endpush

@push('styles')
<style>
    .admin-icon-preview {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.12);
        border-radius: 8px;
        background: #fff;
    }

    .admin-icon-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 6px;
    }
</style>
@endpush
