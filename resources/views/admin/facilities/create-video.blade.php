@extends('layouts.app')

@section('title', 'Facility Video Section')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Facility Video Section</h3>
                    <a href="{{ route('admin.facilities.index') }}" class="btn btn-secondary">Back</a>
                </div>
                <form action="{{ $video ? route('admin.facilities.video.update', $video->id) : route('admin.facilities.video.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if($video)
                        @method('PUT')
                    @endif
                    <div class="card-body">
                        @include('admin.facilities.partials.errors')

                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $video->title ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="video_url" class="form-label">Video URL <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" id="video_url" name="video_url" value="{{ old('video_url', $video->video_url ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $video->description ?? '') }}</textarea>
                        </div>
                        @if($video && $video->background_image_path)
                            <div class="mb-3">
                                <label class="form-label">Current Background</label>
                                <div><img src="{{ asset($video->background_image_path) }}" alt="{{ $video->title }}" style="max-width: 320px; max-height: 180px; object-fit: cover;"></div>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="background_image" class="form-label">Background Image {{ $video ? '' : '*' }}</label>
                            <input type="file" class="form-control" id="background_image" name="background_image" accept="image/*" {{ $video ? '' : 'required' }}>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="active" {{ old('status', $video->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $video->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">{{ $video ? 'Update' : 'Save' }} Video Section</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
@endsection
