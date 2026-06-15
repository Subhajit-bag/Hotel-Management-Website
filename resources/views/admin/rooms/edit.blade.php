@extends('layouts.app')

@section('title', 'Edit Room')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Edit Room: {{ $room->title }}</h3>
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group mb-3">
                                        <label>Room Title *</label>
                                        <input type="text" name="title" class="form-control" value="{{ $room->title }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Description *</label>
                                        <textarea name="description" rows="6" class="form-control" required>{{ $room->description }}</textarea>
                                    </div>

                                    <!-- Key Points with Icons -->
                                    <div class="form-group mb-3">
                                        <label>Key Points with Icons</label>
                                        <div id="key-points-container">
                                            @php
                                                $keyPoints = $room->key_points ?? [];
                                                $keyPointsIcons = $room->key_points_icons ?? [];
                                                if(empty($keyPoints) || count($keyPoints) == 0) {
                                                    $keyPoints = [''];
                                                }
                                            @endphp
                                            @foreach($keyPoints as $index => $keyPoint)
                                            <div class="key-point-item card mb-3 p-3">
                                                <div class="row align-items-center">
                                                    <div class="col-md-6">
                                                        <label>Key Point Text</label>
                                                        <input type="text" name="key_points[{{ $index }}]" class="form-control" value="{{ $keyPoint }}" placeholder="Enter key point">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <label>Icon</label>
                                                        @if(isset($keyPointsIcons[$index]) && $keyPointsIcons[$index])
                                                            <div class="mb-2">
                                                                <img src="{{ asset($keyPointsIcons[$index]) }}" alt="Current icon" style="width: 40px; height: 40px; object-fit: contain;">
                                                                <br>
                                                                <small class="text-muted">Current icon</small>
                                                            </div>
                                                        @endif
                                                        <input type="file" name="key_points_icons[{{ $index }}]" class="form-control" accept="image/*,image/x-icon">
                                                        <small class="text-muted">Upload new icon to replace</small>
                                                    </div>
                                                    <div class="col-md-1">
                                                        <label>&nbsp;</label>
                                                        <button type="button" class="btn btn-danger remove-key-point form-control">×</button>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-sm btn-success" id="add-key-point">Add More Key Point</button>
                                    </div>

                                    <!-- Room Details Section -->
                                    <div class="form-group mt-4">
                                        <h4>Room Details</h4>
                                        <hr>
                                        
                                        <!-- Main Feature Points (Title only with Icon) -->
                                        <div class="form-group mb-3">
                                            <label>Main Feature Points (with Icons)</label>
                                            <div id="big-points-container">
                                                @php
                                                    $bigPoints = $room->big_points ?? [];
                                                    $bigPointsIcons = $room->big_points_icons ?? [];
                                                    if(empty($bigPoints) || count($bigPoints) == 0) {
                                                        $bigPoints = [['title' => '']];
                                                    }
                                                @endphp
                                                @foreach($bigPoints as $index => $point)
                                                <div class="big-point-item card mb-3 p-3">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-6">
                                                            <label>Title {{ $index + 1 }}</label>
                                                            <input type="text" name="big_points[{{ $index }}][title]" class="form-control" value="{{ $point['title'] ?? '' }}" placeholder="e.g., Spacious Room">
                                                        </div>
                                                        <div class="col-md-5">
                                                            <label>Icon</label>
                                                            @if(isset($bigPointsIcons[$index]) && $bigPointsIcons[$index])
                                                                <div class="mb-2">
                                                                    <img src="{{ asset($bigPointsIcons[$index]) }}" alt="Current icon" style="width: 40px; height: 40px; object-fit: contain;">
                                                                    <br>
                                                                    <small class="text-muted">Current icon</small>
                                                                </div>
                                                            @endif
                                                            <input type="file" name="big_points_icons[{{ $index }}]" class="form-control" accept="image/*,image/x-icon">
                                                            <small class="text-muted">Upload new icon to replace</small>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <label>&nbsp;</label>
                                                            <button type="button" class="btn btn-danger remove-big-point form-control">×</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-sm btn-success" id="add-big-point">Add More Feature Point</button>
                                        </div>

                                        <!-- Description 1 -->
                                        <div class="form-group mb-3">
                                            <label>Description 1</label>
                                            <textarea name="description_1" rows="4" class="form-control" placeholder="Enter first detailed description">{{ $room->description_1 ?? '' }}</textarea>
                                        </div>

                                        <!-- Description 2 -->
                                        <div class="form-group mb-3">
                                            <label>Description 2</label>
                                            <textarea name="description_2" rows="4" class="form-control" placeholder="Enter second detailed description">{{ $room->description_2 ?? '' }}</textarea>
                                        </div>

                                        <!-- Dynamic Key-Value Points -->
                                        <div class="form-group mb-3">
                                            <label>Key-Value Points (Left text & Right text with number/special features)</label>
                                            <div id="key-value-container">
                                                @php
                                                    $keyValuePoints = $room->key_value_points ?? [];
                                                    if(empty($keyValuePoints) || count($keyValuePoints) == 0) {
                                                        $keyValuePoints = [['left_text' => '', 'right_text' => '']];
                                                    }
                                                @endphp
                                                @foreach($keyValuePoints as $index => $kvPoint)
                                                <div class="key-value-item card mb-2 p-3">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <label>Left Text</label>
                                                            <input type="text" name="key_value_points[{{ $index }}][left_text]" class="form-control" value="{{ $kvPoint['left_text'] ?? '' }}" placeholder="e.g., Room Size">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>Right Text (Number/Special)</label>
                                                            <input type="text" name="key_value_points[{{ $index }}][right_text]" class="form-control" value="{{ $kvPoint['right_text'] ?? '' }}" placeholder="e.g., 450 sq ft">
                                                        </div>
                                                        <div class="col-md-1">
                                                            <label>&nbsp;</label>
                                                            <button type="button" class="btn btn-danger remove-key-value form-control">×</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-sm btn-success" id="add-key-value">Add More Key-Value Point</button>
                                        </div>

                                        <!-- Description 3 -->
                                        <div class="form-group mb-3">
                                            <label>Description 3</label>
                                            <textarea name="description_3" rows="4" class="form-control" placeholder="Enter third detailed description">{{ $room->description_3 ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mb-3">
                                        <label>Discount Percentage (%)</label>
                                        <input type="number" name="discount_percentage" class="form-control" min="0" max="100" value="{{ $room->discount_percentage }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Price *</label>
                                        <input type="number" name="price" class="form-control" step="0.01" value="{{ $room->price }}" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Price Unit *</label>
                                        <select name="price_unit" class="form-control" required>
                                            <option value="Per Night" {{ $room->price_unit == 'Per Night' ? 'selected' : '' }}>Per Night</option>
                                            <option value="Per Day" {{ $room->price_unit == 'Per Day' ? 'selected' : '' }}>Per Day</option>
                                            <option value="Per Week" {{ $room->price_unit == 'Per Week' ? 'selected' : '' }}>Per Week</option>
                                            <option value="Per Month" {{ $room->price_unit == 'Per Month' ? 'selected' : '' }}>Per Month</option>
                                        </select>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Sort Order</label>
                                        <input type="number" name="sort_order" class="form-control" value="{{ $room->sort_order }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Current Featured Image</label>
                                        @if($room->featured_image)
                                            <div class="mb-3">
                                                <img src="{{ asset($room->featured_image) }}" alt="{{ $room->title }}" style="width:100%; max-width:220px; border-radius:10px; object-fit:cover;">
                                            </div>
                                        @endif
                                        <label>Change Featured Image</label>
                                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                                        <small class="text-muted">Leave empty to keep current image</small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ $room->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isActive">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update Room</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

@push('scripts')
<script>
let keyPointIndex = {{ count($room->key_points ?? []) }};
let bigPointIndex = {{ count($room->big_points ?? []) }};
let keyValueIndex = {{ count($room->key_value_points ?? []) }};

// Key Points with Icon functionality
document.getElementById('add-key-point').addEventListener('click', function() {
    const container = document.getElementById('key-points-container');
    const newItem = document.createElement('div');
    newItem.className = 'key-point-item card mb-3 p-3';
    newItem.innerHTML = `
        <div class="row align-items-center">
            <div class="col-md-6">
                <label>Key Point Text</label>
                <input type="text" name="key_points[${keyPointIndex}]" class="form-control" placeholder="Enter key point">
            </div>
            <div class="col-md-5">
                <label>Icon (any type, any size)</label>
                <input type="file" name="key_points_icons[${keyPointIndex}]" class="form-control" accept="image/*,image/x-icon">
                <small class="text-muted">Upload icon for this point</small>
            </div>
            <div class="col-md-1">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger remove-key-point form-control">×</button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    keyPointIndex++;
    
    newItem.querySelector('.remove-key-point').addEventListener('click', function() {
        newItem.remove();
    });
});

// Big Points with Icon functionality
document.getElementById('add-big-point').addEventListener('click', function() {
    const container = document.getElementById('big-points-container');
    const newItem = document.createElement('div');
    newItem.className = 'big-point-item card mb-3 p-3';
    newItem.innerHTML = `
        <div class="row align-items-center">
            <div class="col-md-6">
                <label>Title ${bigPointIndex + 1}</label>
                <input type="text" name="big_points[${bigPointIndex}][title]" class="form-control" placeholder="e.g., Spacious Room">
            </div>
            <div class="col-md-5">
                <label>Icon (any type, any size)</label>
                <input type="file" name="big_points_icons[${bigPointIndex}]" class="form-control" accept="image/*,image/x-icon">
                <small class="text-muted">Upload icon for this feature</small>
            </div>
            <div class="col-md-1">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger remove-big-point form-control">×</button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    bigPointIndex++;
    
    newItem.querySelector('.remove-big-point').addEventListener('click', function() {
        newItem.remove();
    });
});

// Key-Value Points functionality
document.getElementById('add-key-value').addEventListener('click', function() {
    const container = document.getElementById('key-value-container');
    const newItem = document.createElement('div');
    newItem.className = 'key-value-item card mb-2 p-3';
    newItem.innerHTML = `
        <div class="row">
            <div class="col-md-5">
                <label>Left Text</label>
                <input type="text" name="key_value_points[${keyValueIndex}][left_text]" class="form-control" placeholder="e.g., Room Size">
            </div>
            <div class="col-md-6">
                <label>Right Text (Number/Special)</label>
                <input type="text" name="key_value_points[${keyValueIndex}][right_text]" class="form-control" placeholder="e.g., 450 sq ft">
            </div>
            <div class="col-md-1">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger remove-key-value form-control">×</button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    keyValueIndex++;
    
    newItem.querySelector('.remove-key-value').addEventListener('click', function() {
        newItem.remove();
    });
});

// Remove buttons for existing items
document.querySelectorAll('.remove-key-point').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.key-point-item').remove();
    });
});

document.querySelectorAll('.remove-big-point').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.big-point-item').remove();
    });
});

document.querySelectorAll('.remove-key-value').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.key-value-item').remove();
    });
});
</script>
@endpush
@endsection