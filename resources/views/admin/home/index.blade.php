@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')
        
        <!-- Main Content Area -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="page-title-box">
                <h4 class="page-title">Home Page Settings</h4>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.admin.home.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="heading" class="form-label">Heading</label>
                                    <input type="text" class="form-control @error('heading') is-invalid @enderror" 
                                           id="heading" name="heading" value="{{ old('heading', $homeSetting->heading ?? '') }}">
                                    @error('heading')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title / Main Text</label>
                                    <textarea class="form-control @error('title') is-invalid @enderror" 
                                              id="title" name="title" rows="4">{{ old('title', $homeSetting->title ?? '') }}</textarea>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="background_image" class="form-label">Background Image</label>
                                    <input type="file" class="form-control @error('background_image') is-invalid @enderror" 
                                           id="background_image" name="background_image" accept="image/*">
                                    @error('background_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    
                                    @if(isset($homeSetting->background_image) && $homeSetting->background_image)
                                        <div class="mt-2">
                                            <img src="{{ asset($homeSetting->background_image) }}" alt="Current Background Image" 
                                                 style="max-width: 200px; height: auto;" class="img-thumbnail">
                                            <p class="text-muted mt-1 small">Current Background Image</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="background_image_2" class="form-label">Background Image 2</label>
                                    <input type="file" class="form-control @error('background_image_2') is-invalid @enderror"
                                           id="background_image_2" name="background_image_2" accept="image/*">
                                    @error('background_image_2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    @if(isset($homeSetting->background_image_2) && $homeSetting->background_image_2)
                                        <div class="mt-2">
                                            <img src="{{ asset($homeSetting->background_image_2) }}" alt="Current Background Image 2"
                                                 style="max-width: 200px; height: auto;" class="img-thumbnail">
                                            <p class="text-muted mt-1 small">Current Background Image 2</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Save Settings</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-label {
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    
    .img-thumbnail {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .alert {
        border-radius: 8px;
    }
    
    .card {
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 10px 30px;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
</style>
@endsection
