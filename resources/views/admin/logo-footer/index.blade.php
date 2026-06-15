@extends('layouts.app')

@section('title', 'Logo & Footer Settings')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Logo & Footer Settings</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.logo-footer.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Logo Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="border-bottom pb-2">Logo Settings</h4>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="logo" class="form-label">Main Logo</label>
                                <input type="file" class="form-control @error('logo') is-invalid @enderror"
                                       id="logo" name="logo" accept="image/*">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Supported formats: JPG, PNG, GIF, SVG, WEBP. Max size: 5MB</div>

                                @if(isset($settings) && $settings->logo_path && file_exists(base_path($settings->logo_path)))
                                    <div class="mt-2">
                                        <strong>Current Logo:</strong><br>
                                        <img src="{{ asset($settings->logo_path) }}" alt="Current Logo"
                                             style="max-height: 100px; border: 1px solid #ddd; padding: 5px;">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h4 class="border-bottom pb-2">Footer Settings</h4>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="footer_text" class="form-label">Footer Text/Description</label>
                                <textarea class="form-control @error('footer_text') is-invalid @enderror"
                                          id="footer_text" name="footer_text" rows="3"
                                          placeholder="Enter footer description text">{{ old('footer_text', $settings->footer_text ?? '') }}</textarea>
                                @error('footer_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Settings
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Reset
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    .form-label {
        font-weight: 500;
    }
    .border-bottom {
        border-bottom: 2px solid #dee2e6 !important;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .card-header {
        background-color: #f8f9fa;
    }
</style>
@endsection