@extends('backend.layouts.app')
@section('title', 'Add Slider')
@section('content')

    <div class="content-wrapper">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">General Settings </h4> <br>
                    {{-- <p class="card-description">
                        Add/edit details
                    </p> --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{session('success')}}
                        </div>
                    @endif

                    <form class="forms-sample" action="{{ route('admin.settings.post') }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="form-group">
                            <label>Website Logo</label>

                            @if (!empty($settings?->logo_image))
                                <div class="mb-3">
                                    <img src="{{ asset($settings->logo_image) }}" alt="Website Logo"
                                        style="max-width: 180px; max-height: 100px; object-fit: contain;">

                                    <p class="text-muted mt-1 mb-0">Current Logo</p>
                                </div>
                            @endif

                            <input type="file" name="logo_image" id="logo" class="file-upload-default"
                                accept="image/*">

                            <div class="input-group col-xs-12">
                                <input type="text" class="form-control file-upload-info"
                                    placeholder="Upload Website Logo Image" disabled>

                                <span class="input-group-append">
                                    <button class="file-upload-browse btn btn-info" type="button">
                                        Upload
                                    </button>
                                </span>
                            </div>

                            @error('logo_image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="name">Website Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Enter Website Name" value="{{ old('name', $settings->name ?? '') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="title">Website Title</label>
                            <input type="text" class="form-control" id="title" name="title"
                                placeholder="Enter Website Title" value="{{ old('title', $settings->title ?? '') }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="email">Contact Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter Email Address" value="{{ old('email', $settings->email ?? '') }}"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="mobile">Mobile Number</label>
                            <input type="text" class="form-control" id="mobile" name="mobile"
                                value="{{ old('mobile', $settings->mobile ?? '') }}" placeholder="Enter Mobile Number"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="whatsapp">WhatsApp Number</label>
                            <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                value="{{ old('whatsapp', $settings->whatsapp ?? '') }}"
                                placeholder="Enter WhatsApp Number">
                        </div>

                        <div class="form-group">
                            <label for="address">Office Address</label>
                            <textarea class="form-control" id="address" name="address" rows="4" placeholder="Enter Office Address">{{ old('address', $settings->address ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="facebook">Facebook URL</label>
                            <input type="url" class="form-control" id="facebook" name="facebook"
                                placeholder="Enter Facebook URL" value="{{ old('facebook', $settings->facebook ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="instagram">Instagram URL</label>
                            <input type="url" class="form-control" id="instagram" name="instagram"
                                placeholder="Enter Instagram URL"
                                value="{{ old('instagram', $settings->instagram ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="twitter">Twitter (X) URL</label>
                            <input type="url" class="form-control" id="twitter" name="twitter"
                                placeholder="Enter Twitter (X) URL" value="{{ old('twitter', $settings->twitter ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="youtube">YouTube URL</label>
                            <input type="url" class="form-control" id="youtube" name="youtube"
                                placeholder="Enter YouTube URL" value="{{ old('youtube', $settings->youtube ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="linkedin">LinkedIn URL</label>
                            <input type="url" class="form-control" id="linkedin" name="linkedin"
                                placeholder="Enter LinkedIn URL"
                                value="{{ old('linkedin', $settings->linkedin ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="google_map">Google Map URL</label>
                            <input type="text" class="form-control" id="google_map" name="google_map"
                                placeholder="Enter Google Map URL"
                                value="{{ old('google_map', $settings->google_map ?? '') }}">
                        </div>

                        <button type="submit" class="btn btn-success mr-2">
                            Submit
                        </button>

                        <a href="{{ url()->previous() }}" class="btn btn-light">
                            Cancel
                        </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('.file-upload-browse')
            .addEventListener('click', function() {
                document.querySelector('#logo').click();
            });

        document.querySelector('#logo')
            .addEventListener('change', function() {
                document.querySelector('.file-upload-info').value =
                    this.files[0]?.name || '';
            });
    </script>

@endsection
