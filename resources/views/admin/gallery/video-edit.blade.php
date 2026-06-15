@extends('layouts.app')

@section('title', 'Edit gallery video')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit gallery video</h3>
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <form action="{{ route('admin.gallery.videos.update', $galleryVideo) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Title (optional)</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $galleryVideo->title) }}" maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Current</label>
                            <div class="border rounded p-3 bg-light">
                                @if($galleryVideo->isFile())
                                    <p class="mb-2 small text-muted">{{ $galleryVideo->video_path }}</p>
                                    <video controls class="w-100" style="max-height: 280px;" src="{{ $galleryVideo->file_playback_url }}"></video>
                                @else
                                    <p class="mb-0"><a href="{{ $galleryVideo->video_url }}" target="_blank" rel="noopener noreferrer">{{ $galleryVideo->video_url }}</a></p>
                                @endif
                            </div>
                        </div>

                        <p class="text-muted small">Replace with a <strong>new file</strong> (stored under <code>uplodes/gallery/video</code>) or a <strong>new URL</strong>. Leave both empty to keep the current video.</p>

                        <div class="mb-3">
                            <label class="form-label">New video file</label>
                            <input type="file" name="video" class="form-control" accept="video/*,.mkv,.avi,.mov,.mp4,.webm,.m4v,.wmv,.flv,.ogv">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New video URL</label>
                            <textarea name="video_url" class="form-control" rows="3" placeholder="Leave empty to keep current URL">{{ old('video_url', $galleryVideo->video_url) }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update video
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
@endsection
