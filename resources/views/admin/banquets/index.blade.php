@extends('layouts.app')

@section('title', 'Banquets Management')

@section('content')
@php
    $defaultPoints = [
        'Multiple banquet halls available',
        'Customizable seating layouts',
        'Premium decor options',
        'Ideal for 50-1000 guests',
    ];
    $defaultSpaces = [
        ['name' => 'Royal Ballroom', 'guests' => '500 - 1000 Guests', 'image' => 'images/banquets/1.jpg', 'badge' => ''],
        ['name' => 'Emerald Hall', 'guests' => '150 - 400 Guests', 'image' => 'images/banquets/2.jpg', 'badge' => 'Popular'],
        ['name' => 'Crystal Hall', 'guests' => '20 - 120 Guests', 'image' => 'images/banquets/3.jpg', 'badge' => ''],
    ];
    $defaultAmenities = [
        ['title' => 'Spacious Event Halls', 'description' => 'Elegant banquet spaces designed to comfortably accommodate intimate gatherings as well as large-scale celebrations.'],
        ['title' => 'Customizable Seating Layouts', 'description' => 'Versatile seating plans tailored to match the style and scale of your event.'],
        ['title' => 'Elegant Interior Decor', 'description' => 'Beautifully designed interiors that create the perfect ambiance for weddings, parties, and corporate functions.'],
        ['title' => 'Advanced Audio-Visual Setup', 'description' => 'High-quality AV equipment to ensure every speech, performance, and presentation is delivered flawlessly.'],
        ['title' => 'In-House Catering Services', 'description' => 'Delight your guests with professionally curated menus and exceptional dining experiences.'],
        ['title' => 'Bridal - VIP Rooms', 'description' => 'Private and comfortable rooms for bridal preparation, special guests, or event coordination.'],
    ];
    $points = $banquetSetting->about_points ?? $defaultPoints;
    $spaces = $banquetSetting->spaces ?? $defaultSpaces;
    $amenities = $banquetSetting->amenities ?? $defaultAmenities;
@endphp

<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Banquets Management</h3>
                <a href="{{ route('banquets') }}" target="_blank" class="btn btn-outline-secondary">View Page</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">About / Banner Section</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.banquets.update-about') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">About Image</label>
                                <input type="file" name="about_image" class="form-control" accept="image/*">
                                @if($banquetSetting->about_image ?? false)
                                    <img src="{{ asset($banquetSetting->about_image) }}" alt="About" class="mt-2 rounded" style="max-height: 90px;">
                                @endif
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Small Label</label>
                                <input type="text" name="section_label" class="form-control" value="{{ $banquetSetting->section_label ?? 'Elegant spaces' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Main Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $banquetSetting->title ?? 'Celebrate Life Grandest Moments' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">About Title</label>
                                <input type="text" name="about_title" class="form-control" value="{{ $banquetSetting->about_title ?? 'The Perfect Venue for every occasion' }}">
                            </div>
                            <!-- <div class="col-md-6 mb-3">
                                <label class="form-label">Inquiry Phone</label>
                                <input type="text" name="inquiry_phone" class="form-control" value="{{ $banquetSetting->inquiry_phone ?? '(+060) 444 5346' }}">
                            </div> -->
                            <div class="col-12 mb-3">
                                <label class="form-label">About Description</label>
                                <textarea name="about_description" class="form-control" rows="3">{{ $banquetSetting->about_description ?? 'Elegant spaces for weddings, corporate events & unforgettable moments.' }}</textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">About Points</label>
                                <div id="points-wrapper">
                                    @foreach($points as $index => $point)
                                        <div class="input-group mb-2 point-item">
                                            <input type="text" name="about_points[]" class="form-control" value="{{ $point }}">
                                            <button type="button" class="btn btn-danger remove-point">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" id="add-point" class="btn btn-sm btn-secondary">Add Point</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update About Section</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Banquet Spaces</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.banquets.update-spaces') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section Label</label>
                                <input type="text" name="spaces_label" class="form-control" value="{{ $banquetSetting->spaces_label ?? 'Flexible Venues' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section Title</label>
                                <input type="text" name="spaces_title" class="form-control" value="{{ $banquetSetting->spaces_title ?? 'Banquet Spaces' }}">
                            </div>
                        </div>
                        <div id="spaces-wrapper">
                            @foreach($spaces as $index => $space)
                                <div class="card mb-3 space-item">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="spaces[{{ $index }}][name]" class="form-control" value="{{ $space['name'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Guests</label>
                                                <input type="text" name="spaces[{{ $index }}][guests]" class="form-control" value="{{ $space['guests'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Badge</label>
                                                <input type="text" name="spaces[{{ $index }}][badge]" class="form-control" value="{{ $space['badge'] ?? '' }}">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Image</label>
                                                <input type="file" name="spaces[{{ $index }}][image]" class="form-control" accept="image/*">
                                                @if(!empty($space['image']))
                                                    <img src="{{ asset($space['image']) }}" alt="{{ $space['name'] ?? 'Space' }}" class="mt-2 rounded" style="max-height: 90px;">
                                                @endif
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-danger remove-space">Remove Space</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-space" class="btn btn-secondary mb-3">Add Space</button>
                        <button type="submit" class="btn btn-primary">Update Spaces</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Amenities</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.banquets.update-amenities') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section Label</label>
                                <input type="text" name="amenities_label" class="form-control" value="{{ $banquetSetting->amenities_label ?? 'Our Amenities' }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section Title</label>
                                <input type="text" name="amenities_title" class="form-control" value="{{ $banquetSetting->amenities_title ?? 'Premium Amenities for Seamless Celebrations' }}">
                            </div>
                        </div>
                        <div id="amenities-wrapper">
                            @foreach($amenities as $index => $amenity)
                                <div class="card mb-3 amenity-item">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="amenities[{{ $index }}][title]" class="form-control" value="{{ $amenity['title'] ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea name="amenities[{{ $index }}][description]" class="form-control" rows="2">{{ $amenity['description'] ?? '' }}</textarea>
                                        </div>
                                        <button type="button" class="btn btn-danger remove-amenity">Remove Amenity</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" id="add-amenity" class="btn btn-secondary mb-3">Add Amenity</button>
                        <button type="submit" class="btn btn-primary">Update Amenities</button>
                    </form>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Call To Action</h5></div>
                <div class="card-body">
                    <form action="{{ route('admin.banquets.update-cta') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">CTA Title</label>
                            <input type="text" name="cta_title" class="form-control" value="{{ $banquetSetting->cta_title ?? 'Let us Plan Your Perfect Event Today' }}">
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
    document.getElementById('add-point')?.addEventListener('click', function() {
        document.getElementById('points-wrapper').insertAdjacentHTML('beforeend', `
            <div class="input-group mb-2 point-item">
                <input type="text" name="about_points[]" class="form-control">
                <button type="button" class="btn btn-danger remove-point">Remove</button>
            </div>
        `);
    });

    let spaceIndex = {{ count($spaces) }};
    document.getElementById('add-space')?.addEventListener('click', function() {
        document.getElementById('spaces-wrapper').insertAdjacentHTML('beforeend', `
            <div class="card mb-3 space-item">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3"><label class="form-label">Name</label><input type="text" name="spaces[${spaceIndex}][name]" class="form-control"></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Guests</label><input type="text" name="spaces[${spaceIndex}][guests]" class="form-control"></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Badge</label><input type="text" name="spaces[${spaceIndex}][badge]" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Image</label><input type="file" name="spaces[${spaceIndex}][image]" class="form-control" accept="image/*"></div>
                    </div>
                    <button type="button" class="btn btn-danger remove-space">Remove Space</button>
                </div>
            </div>
        `);
        spaceIndex++;
    });

    let amenityIndex = {{ count($amenities) }};
    document.getElementById('add-amenity')?.addEventListener('click', function() {
        document.getElementById('amenities-wrapper').insertAdjacentHTML('beforeend', `
            <div class="card mb-3 amenity-item">
                <div class="card-body">
                    <div class="mb-3"><label class="form-label">Title</label><input type="text" name="amenities[${amenityIndex}][title]" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Description</label><textarea name="amenities[${amenityIndex}][description]" class="form-control" rows="2"></textarea></div>
                    <button type="button" class="btn btn-danger remove-amenity">Remove Amenity</button>
                </div>
            </div>
        `);
        amenityIndex++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-point')) {
            e.target.closest('.point-item')?.remove();
        }
        if (e.target.classList.contains('remove-space')) {
            e.target.closest('.space-item')?.remove();
        }
        if (e.target.classList.contains('remove-amenity')) {
            e.target.closest('.amenity-item')?.remove();
        }
    });
</script>
@endpush
