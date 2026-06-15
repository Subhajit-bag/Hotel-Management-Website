@extends('layouts.app')

@section('content')
<div class="wrapper">
    @include('admin.sidebar')
    
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <h4 class="page-title">Manage About Us</h4>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Section 1: About Us -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Section 1: About Us</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.about.section1.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="heading" class="form-label">Heading *</label>
                                <input type="text" class="form-control @error('heading') is-invalid @enderror" 
                                       id="heading" name="heading" value="{{ old('heading', $section1->heading ?? '') }}" required>
                                @error('heading')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $section1->title ?? '') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" required>{{ old('description', $section1->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description2" class="form-label">Description 2</label>
                                <textarea class="form-control @error('description2') is-invalid @enderror" 
                                          id="description2" name="description2" rows="3">{{ old('description2', $section1->description2 ?? '') }}</textarea>
                                @error('description2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description3" class="form-label">Description 3</label>
                                <textarea class="form-control @error('description3') is-invalid @enderror" 
                                          id="description3" name="description3" rows="3">{{ old('description3', $section1->description3 ?? '') }}</textarea>
                                @error('description3')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="image" class="form-label">Upload Image</label>
                                @if(isset($section1) && $section1 && $section1->image_path)
                                    <div class="mb-2">
                                        <img src="{{ asset($section1->image_path) }}" alt="Current Image" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                        <p class="text-muted mt-1">Current Image</p>
                                        <small class="text-muted">Path: {{ $section1->image_path }}</small>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <small class="text-muted">Allowed formats: jpeg, png, jpg, gif, svg, webp. Max size: 5MB</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Section 1</button>
                    </form>
                </div>
            </div>

            <!-- Section 2: Our Experience -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Section 2: Our Experience</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.about.section2.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $section2->title ?? '') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="title2" class="form-label">Title 2</label>
                                <input type="text" class="form-control @error('title2') is-invalid @enderror" 
                                       id="title2" name="title2" value="{{ old('title2', $section2->title2 ?? '') }}">
                                @error('title2')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" required>{{ old('description', $section2->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="image1" class="form-label">Upload Image 1</label>
                                @if(isset($section2) && $section2 && $section2->image1_path)
                                    <div class="mb-2">
                                        <img src="{{ asset($section2->image1_path) }}" alt="Current Image 1" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                        <p class="text-muted mt-1">Current Image 1</p>
                                        <small class="text-muted">Path: {{ $section2->image1_path }}</small>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('image1') is-invalid @enderror" 
                                       id="image1" name="image1" accept="image/*">
                                <small class="text-muted">Allowed formats: jpeg, png, jpg, gif, svg, webp. Max size: 5MB</small>
                                @error('image1')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="bg_image" class="form-label">Upload Background Image</label>
                                @if(isset($section2) && $section2 && $section2->bg_image_path)
                                    <div class="mb-2">
                                        <img src="{{ asset($section2->bg_image_path) }}" alt="Current Background" style="max-width: 200px; max-height: 200px; object-fit: cover;">
                                        <p class="text-muted mt-1">Current Background</p>
                                        <small class="text-muted">Path: {{ $section2->bg_image_path }}</small>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('bg_image') is-invalid @enderror" 
                                       id="bg_image" name="bg_image" accept="image/*">
                                <small class="text-muted">Allowed formats: jpeg, png, jpg, gif, svg, webp. Max size: 5MB</small>
                                @error('bg_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Section 2</button>
                    </form>
                    
                    <!-- Keypoints Management -->
                    <hr class="my-4">
                    <h6>Experience Keypoints</h6>
                    
                    <!-- Add Keypoint Form -->
                    <form action="{{ route('admin.about.keypoint.add') }}" method="POST" class="row g-3 mb-4">
                        @csrf
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="label" placeholder="Label (e.g., Years of Experience)" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="value" placeholder="Value (e.g., 15+ Years)" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100">Add Keypoint</button>
                        </div>
                    </form>
                    
                    <!-- Keypoints List -->
                    @if(isset($section2) && $section2 && $section2->keypoints && $section2->keypoints->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Label</th>
                                        <th>Value</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable-keypoints">
                                    @foreach($section2->keypoints as $keypoint)
                                        <tr data-id="{{ $keypoint->id }}">
                                            <td class="drag-handle" style="cursor: move; width: 50px;">
                                                <i class="fas fa-grip-vertical"></i>
                                              </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" 
                                                       value="{{ $keypoint->label }}" 
                                                       id="label_{{ $keypoint->id }}">
                                              </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" 
                                                       value="{{ $keypoint->value }}" 
                                                       id="value_{{ $keypoint->id }}">
                                              </td>
                                            <td style="width: 150px;">
                                                <button type="button" class="btn btn-sm btn-primary" 
                                                        onclick="updateKeypoint({{ $keypoint->id }})">
                                                    <i class="fas fa-save"></i> Update
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        onclick="deleteKeypoint({{ $keypoint->id }})">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                              </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No keypoints added yet. Add your first keypoint above.</p>
                    @endif
                </div>
            </div>

            <!-- Section 3: Call To Action -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Section 3: Call To Action</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.about.section3.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="cta_title" class="form-label">CTA Title *</label>
                                <input type="text" class="form-control @error('cta_title') is-invalid @enderror" 
                                       id="cta_title" name="cta_title" value="{{ old('cta_title', $section3->cta_title ?? '') }}" required>
                                @error('cta_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Section 3</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<script>
    // Make keypoints sortable
    $(function() {
        $("#sortable-keypoints").sortable({
            handle: ".drag-handle",
            update: function(event, ui) {
                var orders = [];
                $('#sortable-keypoints tr').each(function(index) {
                    orders.push({
                        id: $(this).data('id'),
                        order: index
                    });
                });
                
                $.ajax({
                    url: "{{ route('admin.about.keypoints.reorder') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        orders: orders
                    },
                    success: function(response) {
                        if(response.success) {
                            toastr.success('Keypoints reordered successfully!');
                        }
                    },
                    error: function() {
                        toastr.error('Error reordering keypoints');
                    }
                });
            }
        });
    });
    
    // Update keypoint
    function updateKeypoint(id) {
        var label = $('#label_' + id).val();
        var value = $('#value_' + id).val();
        
        $.ajax({
            url: "{{ route('admin.about.keypoint.update', ':id') }}".replace(':id', id),
            type: "PUT",
            data: {
                _token: "{{ csrf_token() }}",
                label: label,
                value: value
            },
            success: function(response) {
                toastr.success('Keypoint updated successfully!');
            },
            error: function(xhr) {
                var errorMsg = 'Error updating keypoint';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                toastr.error(errorMsg);
            }
        });
    }
    
    // Delete keypoint
    function deleteKeypoint(id) {
        if(confirm('Are you sure you want to delete this keypoint?')) {
            $.ajax({
                url: "{{ route('admin.about.keypoint.delete', ':id') }}".replace(':id', id),
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    toastr.success('Keypoint deleted successfully!');
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                },
                error: function(xhr) {
                    toastr.error('Error deleting keypoint');
                }
            });
        }
    }
</script>

@if(session('success'))
<script>
    toastr.success("{{ session('success') }}");
</script>
@endif

@if(session('error'))
<script>
    toastr.error("{{ session('error') }}");
</script>
@endif
@endpush

<style>
    .wrapper {
        display: flex;
        width: 100%;
        align-items: stretch;
    }
    
    .content-wrapper {
        flex: 1;
        padding: 20px;
        min-height: 100vh;
        overflow-x: hidden;
    }
    
    .drag-handle {
        cursor: move;
        text-align: center;
    }
    
    .card {
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }
    
    /* Adjust for responsive design */
    @media (max-width: 768px) {
        .wrapper {
            flex-direction: column;
        }
        
        .content-wrapper {
            padding: 15px;
        }
    }
</style>
@endsection