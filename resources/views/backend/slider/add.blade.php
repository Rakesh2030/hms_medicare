@extends('backend.layouts.app')
@section('title', 'Add Slider')
@section('content')

    <div class="content-wrapper">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Slider</h4>
                    <p class="card-description">
                        Add slider details
                    </p>

                    <form class="forms-sample" action="{{ route('admin.slider.store') }}" method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="form-group">
                            <label for="title">Slider Title</label>
                            <input type="text" class="form-control" id="title" name="title"
                                placeholder="Enter slider title" value="{{ old('title') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Slider Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter slider description"
                                required>{{ old('description') }}</textarea>
                        </div>



                        <div class="form-group">
                            <label>Slider Image</label>

                            <input type="file" name="image" id="sliderImage" class="file-upload-default"
                                accept="image/*" required>

                            <div class="input-group col-xs-12">
                                <input type="text" class="form-control file-upload-info"
                                    placeholder="Upload Slider Image" disabled>

                                <span class="input-group-append">
                                    <button class="file-upload-browse btn btn-info" type="button">
                                        Upload
                                    </button>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="Active" selected>Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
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
                document.querySelector('#sliderImage').click();
            });

        document.querySelector('#sliderImage')
            .addEventListener('change', function() {
                document.querySelector('.file-upload-info').value =
                    this.files[0]?.name || '';
            });
    </script>

@endsection
