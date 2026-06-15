@extends('layouts.app')

@section('title', 'Edit Facility')

@section('content')
<div class="container-fluid">
    <div class="row">
        @include('admin.sidebar')

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Edit Facility</h3>
                    <a href="{{ route('admin.facilities.index') }}" class="btn btn-secondary">Back</a>
                </div>
                <form action="{{ route('admin.facilities.update', $facility->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        @include('admin.facilities.partials.errors')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $facility->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $facility->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Icon</label>
                            <div><img src="{{ asset($facility->icon_path) }}" alt="{{ $facility->name }}" style="width: 90px; height: 90px; object-fit: contain;"></div>
                        </div>
                        <div class="mb-3">
                            <label for="icon" class="form-label">Change Icon</label>
                            <input type="file" class="form-control" id="icon" name="icon" accept="image/*,.svg">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="order" class="form-label">Order</label>
                                <input type="number" class="form-control" id="order" name="order" value="{{ old('order', $facility->order) }}" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" {{ old('status', $facility->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $facility->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Facility</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
@endsection
