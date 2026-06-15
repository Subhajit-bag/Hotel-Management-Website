@extends('layouts.app')

@section('title', 'View Blog Post')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Blog Post Details</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2>{{ $blog->title }}</h2>
                            <div class="mb-3">
                                <span class="text-muted">
                                    <i class="far fa-calendar"></i> Published: {{ $blog->published_date->format('F d, Y') }}
                                </span>
                                <span class="text-muted ms-3">
                                    <i class="fas fa-eye"></i> Views: {{ $blog->views }}
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <span class="badge bg-{{ $blog->status == 'published' ? 'success' : 'warning' }}">
                                    {{ ucfirst($blog->status) }}
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>Tags:</strong>
                                @foreach($blog->tags as $tag)
                                    <span class="badge bg-info">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="mt-4">
                                <strong>Description:</strong>
                                <div class="mt-2">
                                    {!! nl2br(e($blog->description)) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Featured Image</h4>
                                </div>
                                <div class="card-body">
                                    <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
