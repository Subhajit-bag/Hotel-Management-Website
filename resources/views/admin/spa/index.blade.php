@extends('layouts.app')

@section('title', 'SPA Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">SPA Management</h4>
            </div>
        </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Section 1: Hero Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Section 1: Hero Section</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.spa.update-hero') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="hero_title" class="form-control" value="{{ $spaSetting->hero_title ?? '' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="hero_image" class="form-control" accept="image/*">
                        @if($spaSetting->hero_image ?? false)
                            <div class="mt-2">
                                <img src="{{ asset($spaSetting->hero_image) }}" alt="Hero Image" style="max-height: 100px;">
                            </div>
                        @endif
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description 1</label>
                        <textarea name="hero_description" class="form-control" rows="3">{{ $spaSetting->hero_description ?? '' }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description 2</label>
                        <textarea name="hero_description_2" class="form-control" rows="3">{{ $spaSetting->hero_description_2 ?? '' }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Timings (Day based)</label>
                        <div id="timings-wrapper">
                            @php
                                $timings = $spaSetting->hero_timings ?? [];
                            @endphp
                            @if(count($timings) > 0)
                                @foreach($timings as $index => $timing)
                                    <div class="row mb-2 timing-row">
                                        <div class="col-md-5">
                                            <input type="text" name="hero_timings[{{ $index }}][day]" class="form-control" placeholder="Day (e.g., Mon-Fri)" value="{{ $timing['day'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="hero_timings[{{ $index }}][time]" class="form-control" placeholder="Time (e.g., 10:30am – 8:30pm)" value="{{ $timing['time'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger remove-timing">×</button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row mb-2 timing-row">
                                    <div class="col-md-5">
                                        <input type="text" name="hero_timings[0][day]" class="form-control" placeholder="Day (e.g., Mon-Fri)">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="hero_timings[0][time]" class="form-control" placeholder="Time (e.g., 10:30am – 8:30pm)">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger remove-timing">×</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary mt-2" id="add-timing">Add More Timing</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Hero Section</button>
            </form>
        </div>
    </div>

    <!-- Section 2: Cards Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Section 2: Cards Section</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.spa.update-cards') }}" method="POST" enctype="multipart/form-data" id="cards-form">
                @csrf
                <div id="cards-wrapper">
                    @php
                        $cards = $spaSetting->cards ?? [];
                    @endphp
                    @if(count($cards) > 0)
                        @foreach($cards as $index => $card)
                            <div class="card mb-3 card-item">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="cards[{{ $index }}][title]" class="form-control" value="{{ $card['title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Time Duration</label>
                                            <input type="text" name="cards[{{ $index }}][time]" class="form-control" value="{{ $card['time'] ?? '' }}" placeholder="e.g., 60 min">
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea name="cards[{{ $index }}][description]" class="form-control" rows="2">{{ $card['description'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Price From ($)</label>
                                            <input type="text" name="cards[{{ $index }}][price]" class="form-control" value="{{ $card['price'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Image</label>
                                            <input type="file" name="cards[{{ $index }}][image]" class="form-control" accept="image/*">
                                            @if(isset($card['image']))
                                                <div class="mt-2">
                                                    <img src="{{ asset($card['image']) }}" alt="Card Image" style="max-height: 80px;">
                                                    <button type="button" class="btn btn-sm btn-danger delete-card-image" data-index="{{ $index }}">Remove Image</button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger remove-card">Remove Card</button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="card mb-3 card-item">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="cards[0][title]" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Time Duration</label>
                                        <input type="text" name="cards[0][time]" class="form-control" placeholder="e.g., 60 min">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="cards[0][description]" class="form-control" rows="2"></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Price From ($)</label>
                                        <input type="text" name="cards[0][price]" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="cards[0][image]" class="form-control" accept="image/*">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-danger remove-card">Remove Card</button>
                            </div>
                        </div>
                    @endif
                </div>
                <button type="button" class="btn btn-secondary mb-3" id="add-card">Add New Card</button>
                <button type="submit" class="btn btn-primary">Update Cards Section</button>
            </form>
        </div>
    </div>

    <!-- Section 3: Video Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Section 3: Video Section</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.spa.update-video') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="video_title" class="form-control" value="{{ $spaSetting->video_title ?? '' }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="video_description" class="form-control" rows="3">{{ $spaSetting->video_description ?? '' }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Video URL (YouTube/Vimeo)</label>
                        <input type="url" name="video_url" class="form-control" value="{{ $spaSetting->video_url ?? '' }}" placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Video Background Image</label>
                        <input type="file" name="video_bg_image" class="form-control" accept="image/*">
                        @if($spaSetting->video_bg_image ?? false)
                            <div class="mt-2">
                                <img src="{{ asset($spaSetting->video_bg_image) }}" alt="Video BG" style="max-height: 100px;">
                            </div>
                        @endif
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Video Section</button>
            </form>
        </div>
    </div>

    <!-- Section 4: Features Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Section 4: Features Section (with Icons)</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.spa.update-features') }}" method="POST" enctype="multipart/form-data" id="features-form">
                @csrf
                <div id="features-wrapper">
                    @php
                        $features = $spaSetting->features ?? [];
                    @endphp
                    @if(count($features) > 0)
                        @foreach($features as $index => $feature)
                            <div class="card mb-3 feature-item">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Title</label>
                                            <input type="text" name="features[{{ $index }}][title]" class="form-control" value="{{ $feature['title'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Icon (Image)</label>
                                            <input type="file" name="features[{{ $index }}][icon]" class="form-control" accept="image/*">
                                            @if(isset($feature['icon']))
                                                <div class="mt-2">
                                                    <img src="{{ asset($feature['icon']) }}" alt="Icon" style="max-height: 50px;">
                                                    <button type="button" class="btn btn-sm btn-danger delete-feature-icon" data-index="{{ $index }}">Remove Icon</button>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea name="features[{{ $index }}][description]" class="form-control" rows="2">{{ $feature['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger remove-feature">Remove Feature</button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="card mb-3 feature-item">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="features[0][title]" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Icon (Image)</label>
                                        <input type="file" name="features[0][icon]" class="form-control" accept="image/*">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="features[0][description]" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-danger remove-feature">Remove Feature</button>
                            </div>
                        </div>
                    @endif
                </div>
                <button type="button" class="btn btn-secondary mb-3" id="add-feature">Add New Feature</button>
                <button type="submit" class="btn btn-primary">Update Features Section</button>
            </form>
        </div>
    </div>
        </main>
    </div>
</div>

@push('scripts')
<script>
    // Dynamic timing rows
    let timingIndex = {{ count($spaSetting->hero_timings ?? []) }};
    document.getElementById('add-timing')?.addEventListener('click', function() {
        const wrapper = document.getElementById('timings-wrapper');
        const newRow = document.createElement('div');
        newRow.className = 'row mb-2 timing-row';
        newRow.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="hero_timings[${timingIndex}][day]" class="form-control" placeholder="Day (e.g., Mon-Fri)">
            </div>
            <div class="col-md-6">
                <input type="text" name="hero_timings[${timingIndex}][time]" class="form-control" placeholder="Time (e.g., 10:30am – 8:30pm)">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger remove-timing">×</button>
            </div>
        `;
        wrapper.appendChild(newRow);
        timingIndex++;
        attachRemoveTimingEvents();
    });

    function attachRemoveTimingEvents() {
        document.querySelectorAll('.remove-timing').forEach(btn => {
            btn.removeEventListener('click', removeTimingHandler);
            btn.addEventListener('click', removeTimingHandler);
        });
    }

    function removeTimingHandler(e) {
        e.target.closest('.timing-row').remove();
    }

    // Dynamic cards
    let cardIndex = {{ count($spaSetting->cards ?? []) }};
    document.getElementById('add-card')?.addEventListener('click', function() {
        const wrapper = document.getElementById('cards-wrapper');
        const newCard = document.createElement('div');
        newCard.className = 'card mb-3 card-item';
        newCard.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="cards[${cardIndex}][title]" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Time Duration</label>
                        <input type="text" name="cards[${cardIndex}][time]" class="form-control" placeholder="e.g., 60 min">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="cards[${cardIndex}][description]" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price From ($)</label>
                        <input type="text" name="cards[${cardIndex}][price]" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="cards[${cardIndex}][image]" class="form-control" accept="image/*">
                    </div>
                </div>
                <button type="button" class="btn btn-danger remove-card">Remove Card</button>
            </div>
        `;
        wrapper.appendChild(newCard);
        cardIndex++;
        attachRemoveCardEvents();
    });

    function attachRemoveCardEvents() {
        document.querySelectorAll('.remove-card').forEach(btn => {
            btn.removeEventListener('click', removeCardHandler);
            btn.addEventListener('click', removeCardHandler);
        });
    }

    function removeCardHandler(e) {
        e.target.closest('.card-item').remove();
    }

    // Dynamic features
    let featureIndex = {{ count($spaSetting->features ?? []) }};
    document.getElementById('add-feature')?.addEventListener('click', function() {
        const wrapper = document.getElementById('features-wrapper');
        const newFeature = document.createElement('div');
        newFeature.className = 'card mb-3 feature-item';
        newFeature.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="features[${featureIndex}][title]" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Icon (Image)</label>
                        <input type="file" name="features[${featureIndex}][icon]" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="features[${featureIndex}][description]" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-danger remove-feature">Remove Feature</button>
            </div>
        `;
        wrapper.appendChild(newFeature);
        featureIndex++;
        attachRemoveFeatureEvents();
    });

    function attachRemoveFeatureEvents() {
        document.querySelectorAll('.remove-feature').forEach(btn => {
            btn.removeEventListener('click', removeFeatureHandler);
            btn.addEventListener('click', removeFeatureHandler);
        });
    }

    function removeFeatureHandler(e) {
        e.target.closest('.feature-item').remove();
    }

    // Delete card image AJAX
    document.querySelectorAll('.delete-card-image').forEach(btn => {
        btn.addEventListener('click', function() {
            const index = this.dataset.index;
            if(confirm('Are you sure you want to delete this image?')) {
                fetch(`{{ route('admin.spa.delete-card-image', ['cardIndex' => '__INDEX__']) }}`.replace('__INDEX__', index), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    // Delete feature icon AJAX
    document.querySelectorAll('.delete-feature-icon').forEach(btn => {
        btn.addEventListener('click', function() {
            const index = this.dataset.index;
            if(confirm('Are you sure you want to delete this icon?')) {
                fetch(`{{ route('admin.spa.delete-feature-icon', ['featureIndex' => '__INDEX__']) }}`.replace('__INDEX__', index), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    attachRemoveTimingEvents();
    attachRemoveCardEvents();
    attachRemoveFeatureEvents();
</script>
@endpush

@push('styles')
<style>
    .card-item, .feature-item {
        background-color: #f8f9fa;
    }
    .remove-card, .remove-feature, .remove-timing {
        margin-top: 10px;
    }
</style>
@endpush
@endsection
