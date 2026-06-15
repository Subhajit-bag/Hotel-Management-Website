@extends('layouts.app')

@section('title', 'Manage Rooms')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Rooms</h3>
                <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Room
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Discount</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Sort Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rooms as $room)
                                <tr>
                                    <td>{{ $room->id }}</td>
                                    <td>
                                        @if($room->featured_image)
                                            <img
                                                src="{{ asset($room->featured_image) }}"
                                                alt="{{ $room->title }}"
                                                style="
                                                    width:60px;
                                                    height:60px;
                                                    object-fit:cover;
                                                    border-radius:8px;
                                                "
                                            >
                                        @else
                                            No image
                                        @endif
                                    </td>
                                    <td>{{ $room->title }}</td>
                                    <td>{{ $room->discount_percentage }}%</td>
                                    <td>{{ $room->price }} / {{ $room->price_unit }}</td>
                                    <td>
                                        <span class="badge badge-{{ $room->is_active ? 'success' : 'danger' }}">
                                            {{ $room->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $room->sort_order }}</td>
                                    <td>
                                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-info">Edit</a>
                                        <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No rooms found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection