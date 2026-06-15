@extends('layouts.app')

@section('title', 'Manage Facilities')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Facilities</h3>
                <div>
                    <a href="{{ route('admin.facilities.video.create') }}" class="btn btn-secondary">
                        <i class="fas fa-video"></i> Video Section
                    </a>
                    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Facility
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($video)
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Video Section</h5>
                        <span class="badge bg-{{ $video->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($video->status) }}</span>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-3">
                                <img src="{{ asset($video->background_image_path) }}" alt="{{ $video->title }}" class="img-fluid rounded" style="max-height: 140px; object-fit: cover;">
                            </div>
                            <div class="col-md-7">
                                <h5>{{ $video->title }}</h5>
                                <p class="mb-1">{{ $video->description }}</p>
                                <a href="{{ $video->video_url }}" target="_blank">{{ $video->video_url }}</a>
                            </div>
                            <div class="col-md-2 text-md-end">
                                <a href="{{ route('admin.facilities.video.create') }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.facilities.video.destroy', $video->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete video section?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($facilities as $facility)
                                    <tr>
                                        <td>{{ $facility->id }}</td>
                                        <td><img src="{{ asset($facility->icon_path) }}" alt="{{ $facility->name }}" style="width: 56px; height: 56px; object-fit: contain;"></td>
                                        <td>{{ $facility->name }}</td>
                                        <td>{{ Str::limit($facility->description, 80) }}</td>
                                        <td>{{ $facility->order }}</td>
                                        <td><span class="badge bg-{{ $facility->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($facility->status) }}</span></td>
                                        <td>
                                            <a href="{{ route('admin.facilities.edit', $facility->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.facilities.destroy', $facility->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this facility?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No facilities found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $facilities->links() }}</div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
