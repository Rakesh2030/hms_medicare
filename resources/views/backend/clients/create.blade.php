@extends('backend.layouts.app')

@section('title', 'Add Client')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Add Client</h4>

                            <a href="{{ route('admin.clients.index') }}" class="btn btn-light btn-sm">
                                Back to List
                            </a>
                        </div>

                        <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            <div class="form-group">
                                <label for="title">Client Name</label>

                                <input type="text" name="title" id="title" class="form-control"
                                    placeholder="Enter client name" value="{{ old('title') }}" required>

                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="image">Client Logo</label>

                                <input type="file" name="image" id="image" class="form-control"
                                    accept="image/jpeg,image/png,image/webp">

                                <small class="text-muted">
                                    JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
                                </small>

                                @error('image')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror

                                <div class="mt-3">
                                    <img id="imagePreview" src="" alt="Logo preview"
                                        style="display:none; max-width:150px; max-height:100px; object-fit:contain;">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success mr-2">
                                Save Client
                            </button>

                            <a href="{{ route('admin.clients.index') }}" class="btn btn-light">
                                Cancel
                            </a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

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
