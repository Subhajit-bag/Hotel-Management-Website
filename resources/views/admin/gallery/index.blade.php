@extends('layouts.app')

@section('title', 'Manage Gallery')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Images --}}
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Gallery images</h3>
                    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add images
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        @forelse($galleries as $gallery)
                            <div class="col-sm-6 col-xl-4">
                                <div class="card h-100">
                                    <img src="{{ asset($gallery->image_path) }}" class="card-img-top" alt="{{ $gallery->image_alt ?: 'Gallery image' }}" style="height: 220px; object-fit: cover;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <small class="text-muted">Image #{{ $gallery->id }}</small>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.gallery.edit', $gallery->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info mb-0">No gallery images found.</div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4">
                        {{ $galleries->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>

            {{-- Add video --}}
            <div class="card mt-4" id="gallery-videos">
                <div class="card-header">
                    <h3 class="card-title mb-0"><i class="fas fa-video me-2"></i>Add gallery video</h3>
                </div>
                <form action="{{ route('admin.gallery.videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <p class="text-muted small mb-3">Upload a file (stored under <code>uplodes/gallery/video</code>) <strong>or</strong> paste a video URL (YouTube, Vimeo, direct link, etc.). Use one or the other. Very large uploads may still be limited by your server <code>upload_max_filesize</code> / <code>post_max_size</code> settings.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Title (optional)</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}" maxlength="255" placeholder="e.g. Pool area tour">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Video file (any format)</label>
                                <input type="file" name="video" class="form-control" accept="video/*,.mkv,.avi,.mov,.mp4,.webm,.m4v,.wmv,.flv,.ogv">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Video URL (optional alternative to file)</label>
                                <textarea name="video_url" class="form-control" rows="2" placeholder="https://...">{{ old('video_url') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save video
                        </button>
                    </div>
                </form>
            </div>

            {{-- Video list --}}
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">Gallery videos</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        @forelse($galleryVideos as $gv)
                            <div class="col-sm-6 col-xl-4">
                                <div class="card h-100">
                                    <div class="ratio ratio-16x9 bg-dark">
                                        @if($gv->isFile())
                                            <video controls class="w-100 h-100" style="object-fit: contain;" src="{{ $gv->file_playback_url }}" title="{{ $gv->title ?? 'Video' }}"></video>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center text-white small p-2 text-center">
                                                <div>
                                                    <i class="fas fa-link fa-2x mb-2 d-block"></i>
                                                    <span>External URL</span><br>
                                                    <a href="{{ $gv->video_url }}" target="_blank" rel="noopener noreferrer" class="link-light text-break">Open link</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between gap-2">
                                            <div>
                                                <strong>{{ $gv->title ?: 'Video #'.$gv->id }}</strong>
                                                <div class="small text-muted mt-1">
                                                    @if($gv->isFile())
                                                        File · {{ basename($gv->video_path) }}
                                                    @else
                                                        URL
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="btn-group flex-shrink-0">
                                                <a href="{{ route('admin.gallery.videos.edit', $gv) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <form action="{{ route('admin.gallery.videos.destroy', $gv) }}" method="POST" onsubmit="return confirm('Delete this video?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info mb-0">No gallery videos yet. Add one above.</div>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-4">
                        {{ $galleryVideos->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
