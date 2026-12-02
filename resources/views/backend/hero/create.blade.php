@extends('backend.layouts.app')

@section('title', 'Add Hero Section')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Add Hero Section</h4>

                            <a href="{{ route('hero.index') }}" class="btn btn-light btn-sm">
                                Back to List
                            </a>
                        </div>

                        <form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            {{-- Title --}}
                            <div class="form-group">
                                <label for="title">Title</label>

                                <input type="text" name="title" id="title" class="form-control"
                                    placeholder="Enter hero title" value="{{ old('title') }}" required>

                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="form-group">
                                <label for="description">Description</label>

                                <textarea name="description" id="description" class="form-control" rows="5" placeholder="Enter hero description">{{ old('description') }}</textarea>

                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Hero Image --}}
                            <div class="form-group">
                                <label for="image">Hero Image</label>

                                <input type="file" name="image" id="image" class="form-control"
                                    accept="image/jpeg,image/png,image/webp" required>

                                <small class="text-muted">
                                    JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
                                </small>

                                @error('image')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror

                                <div class="mt-3">
                                    <img id="imagePreview" src="" alt="Hero image preview"
                                        style="display:none; max-width:200px; max-height:150px; object-fit:contain;">
                                </div>
                            </div>

                            {{-- Buttons --}}
                            <button type="submit" class="btn btn-success mr-2">
                                Save Hero Section
                            </button>

                            <a href="{{ route('hero.index') }}" class="btn btn-light">
                                Cancel
                            </a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Image Preview --}}
    <script>
        document.getElementById('image').addEventListener('change', function() {
            const preview = document.getElementById('imagePreview');

            if (this.files && this.files[0]) {
                preview.src = URL.createObjectURL(this.files[0]);
                preview.style.display = 'block';
            } else {
                preview.removeAttribute('src');
                preview.style.display = 'none';
            }
        });
    </script>

@endsection
