@extends('layouts.app')

@section('title', 'Edit Blog Post')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.sidebar')

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Blog Post: {{ $blog->title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $blog->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="10" required>{{ old('description', $blog->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tags">Tags (comma separated)</label>
                            <input type="text" class="form-control @error('tags') is-invalid @enderror" 
                                   id="tags" name="tags" value="{{ old('tags', implode(', ', $blog->tags)) }}" 
                                   placeholder="e.g., hotel, luxury, travel">
                            @error('tags')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Separate tags with commas</small>
                        </div>

                        <div class="form-group">
                            <label>Current Image</label>
                            <div>
                                <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" style="max-width: 300px; max-height: 200px;">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="image">Change Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Supported formats: JPEG, PNG, JPG, GIF, WEBP. Max size: 2MB</small>
                            <div id="imagePreview" class="mt-2"></div>
                        </div>

                        <div class="form-group">
                            <label for="published_date">Published Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('published_date') is-invalid @enderror" 
                                   id="published_date" name="published_date" value="{{ old('published_date', $blog->published_date->format('Y-m-d')) }}" required>
                            @error('published_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr>
                        <h5>Blog Details</h5>

                        <div class="form-group">
                            <label for="detail_description">Description</label>
                            <textarea class="form-control @error('detail_description') is-invalid @enderror" 
                                      id="detail_description" name="detail_description" rows="3">{{ old('detail_description', $blogDetail->description ?? '') }}</textarea>
                            @error('detail_description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_description2">Description 2</label>
                            <textarea class="form-control @error('detail_description2') is-invalid @enderror" 
                                      id="detail_description2" name="detail_description2" rows="3">{{ old('detail_description2', $blogDetail->description2 ?? '') }}</textarea>
                            @error('detail_description2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_description3">Description 3</label>
                            <textarea class="form-control @error('detail_description3') is-invalid @enderror" 
                                      id="detail_description3" name="detail_description3" rows="3">{{ old('detail_description3', $blogDetail->description3 ?? '') }}</textarea>
                            @error('detail_description3')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_dialog">Dialog</label>
                            <textarea class="form-control @error('detail_dialog') is-invalid @enderror" 
                                      id="detail_dialog" name="detail_dialog" rows="3">{{ old('detail_dialog', $blogDetail->dialog ?? '') }}</textarea>
                            @error('detail_dialog')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_speaker">Speaker</label>
                            <input type="text" class="form-control @error('detail_speaker') is-invalid @enderror" 
                                   id="detail_speaker" name="detail_speaker" value="{{ old('detail_speaker', $blogDetail->speaker ?? '') }}">
                            @error('detail_speaker')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_title">Detail Title</label>
                            <input type="text" class="form-control @error('detail_title') is-invalid @enderror" 
                                   id="detail_title" name="detail_title" value="{{ old('detail_title', $blogDetail->title ?? '') }}">
                            @error('detail_title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_description4">Description 4</label>
                            <textarea class="form-control @error('detail_description4') is-invalid @enderror" 
                                      id="detail_description4" name="detail_description4" rows="3">{{ old('detail_description4', $blogDetail->description4 ?? '') }}</textarea>
                            @error('detail_description4')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_description5">Description 5</label>
                            <textarea class="form-control @error('detail_description5') is-invalid @enderror" 
                                      id="detail_description5" name="detail_description5" rows="3">{{ old('detail_description5', $blogDetail->description5 ?? '') }}</textarea>
                            @error('detail_description5')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="detail_description6">Description 6</label>
                            <textarea class="form-control @error('detail_description6') is-invalid @enderror" 
                                      id="detail_description6" name="detail_description6" rows="3">{{ old('detail_description6', $blogDetail->description6 ?? '') }}</textarea>
                            @error('detail_description6')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        @if(isset($blogDetail) && $blogDetail->pic1)
                        <div class="form-group">
                            <label>Current Detail Pic 1</label>
                            <div>
                                <img src="{{ route('uploads.blog-cards-details.show', ['filename' => basename($blogDetail->pic1)]) }}" alt="Detail Pic 1" style="max-width: 300px; max-height: 200px;">
                            </div>
                        </div>
                        @endif

                        <div class="form-group">
                            <label for="detail_pic1">Detail Pic 1</label>
                            <input type="file" class="form-control @error('detail_pic1') is-invalid @enderror" 
                                   id="detail_pic1" name="detail_pic1" accept="image/*">
                            @error('detail_pic1')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Supported formats: JPEG, PNG, JPG, GIF, WEBP. Max size: 5MB</small>
                        </div>

                        @if(isset($blogDetail) && $blogDetail->pic2)
                        <div class="form-group">
                            <label>Current Detail Pic 2</label>
                            <div>
                                <img src="{{ route('uploads.blog-cards-details.show', ['filename' => basename($blogDetail->pic2)]) }}" alt="Detail Pic 2" style="max-width: 300px; max-height: 200px;">
                            </div>
                        </div>
                        @endif

                        <div class="form-group">
                            <label for="detail_pic2">Detail Pic 2</label>
                            <input type="file" class="form-control @error('detail_pic2') is-invalid @enderror" 
                                   id="detail_pic2" name="detail_pic2" accept="image/*">
                            @error('detail_pic2')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Supported formats: JPEG, PNG, JPG, GIF, WEBP. Max size: 5MB</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Blog Post
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.maxWidth = '300px';
            img.style.maxHeight = '200px';
            img.style.marginTop = '10px';
            preview.appendChild(img);
        }
        reader.readAsDataURL(this.files[0]);
    }
});
</script>
@endsection
