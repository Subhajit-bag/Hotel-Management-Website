@extends('layouts.app')

@section('title', 'Manage Social Links')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Social Media & Contact Links</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Social Links</li>
                    </ol>
                </div>
            </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Company Contact Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.social-links.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                       id="company_name" name="company_name" 
                                       value="{{ old('company_name', $socialLinks->company_name ?? '') }}" required>
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" 
                                       value="{{ old('phone', $socialLinks->phone ?? '') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" 
                                       value="{{ old('email', $socialLinks->email ?? '') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="whatsapp_url" class="form-label">WhatsApp Number/URL</label>
                                <input type="text" class="form-control @error('whatsapp_url') is-invalid @enderror" 
                                       id="whatsapp_url" name="whatsapp_url" 
                                       placeholder="https://wa.me/1234567890 or +1234567890"
                                       value="{{ old('whatsapp_url', $socialLinks->whatsapp_url ?? '') }}">
                                <small class="text-muted">Enter phone number with country code or full WhatsApp URL</small>
                                @error('whatsapp_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="3">{{ old('address', $socialLinks->address ?? '') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="map_embed_code" class="form-label">Google Maps Embed Code</label>
                                <textarea class="form-control @error('map_embed_code') is-invalid @enderror" 
                                          id="map_embed_code" name="map_embed_code" rows="4" 
                                          placeholder="<iframe src='...'></iframe>">{{ old('map_embed_code', $socialLinks->map_embed_code ?? '') }}</textarea>
                                <small class="text-muted">Paste the Google Maps iframe embed code here</small>
                                @error('map_embed_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Social Media Links</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="facebook_url" class="form-label">
                                            <i class="fab fa-facebook text-primary"></i> Facebook
                                        </label>
                                        <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" 
                                               id="facebook_url" name="facebook_url" 
                                               placeholder="https://facebook.com/yourpage"
                                               value="{{ old('facebook_url', $socialLinks->facebook_url ?? '') }}">
                                        @error('facebook_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="twitter_url" class="form-label">
                                            <i class="fab fa-twitter text-info"></i> Twitter/X
                                        </label>
                                        <input type="url" class="form-control @error('twitter_url') is-invalid @enderror" 
                                               id="twitter_url" name="twitter_url" 
                                               placeholder="https://twitter.com/yourprofile"
                                               value="{{ old('twitter_url', $socialLinks->twitter_url ?? '') }}">
                                        @error('twitter_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="instagram_url" class="form-label">
                                            <i class="fab fa-instagram text-danger"></i> Instagram
                                        </label>
                                        <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" 
                                               id="instagram_url" name="instagram_url" 
                                               placeholder="https://instagram.com/yourprofile"
                                               value="{{ old('instagram_url', $socialLinks->instagram_url ?? '') }}">
                                        @error('instagram_url')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Information
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @if($socialLinks && ($socialLinks->map_embed_code || $socialLinks->address))
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Preview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Contact Information:</h6>
                            <p>
                                <strong>{{ $socialLinks->company_name ?? '' }}</strong><br>
                                @if($socialLinks->address)
                                    <i class="fas fa-map-marker-alt"></i> {{ $socialLinks->address }}<br>
                                @endif
                                @if($socialLinks->phone)
                                    <i class="fas fa-phone"></i> {{ $socialLinks->phone }}<br>
                                @endif
                                @if($socialLinks->email)
                                    <i class="fas fa-envelope"></i> {{ $socialLinks->email }}
                                @endif
                            </p>
                            
                            @if($socialLinks->facebook_url || $socialLinks->twitter_url || $socialLinks->instagram_url)
                            <h6>Social Media:</h6>
                            <div class="d-flex gap-3">
                                @if($socialLinks->facebook_url)
                                    <a href="{{ $socialLinks->facebook_url }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fab fa-facebook"></i> Facebook
                                    </a>
                                @endif
                                @if($socialLinks->twitter_url)
                                    <a href="{{ $socialLinks->twitter_url }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fab fa-twitter"></i> Twitter
                                    </a>
                                @endif
                                @if($socialLinks->instagram_url)
                                    <a href="{{ $socialLinks->instagram_url }}" target="_blank" class="btn btn-sm btn-danger">
                                        <i class="fab fa-instagram"></i> Instagram
                                    </a>
                                @endif
                                @if($socialLinks->whatsapp_url)
                                    <a href="{{ $socialLinks->whatsapp_url }}" target="_blank" class="btn btn-sm btn-success">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </a>
                                @endif
                            </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if($socialLinks->map_embed_code)
                                <h6>Map Location:</h6>
                                <div class="map-preview">
                                    {!! $socialLinks->map_embed_code !!}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
        </main>
    </div>
</div>

<style>
    .map-preview iframe {
        width: 100%;
        height: 300px;
        border: 0;
    }
</style>
@endsection