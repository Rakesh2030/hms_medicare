@extends('backend.layouts.app')
@section('title', 'slider table')
@section('content')


    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Data table</h4>
                    <a href="{{ route('admin.slider.create') }}" class="btn btn-outline-primary">
                        Add Slider
                    </a>
                </div>
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table id="order-listing" class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($sliders as $slider)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $slider->title }}</td>
                                        <td>{{ $slider->description }}</td>

                                        <td><img src="{{ asset($slider->image) }}" alt="img" width="20px"></td>
                                        <td>
                                            @if ($slider->status == 'Active')
                                                <span class="badge badge-success">Active</span>
                                            @elseif ($slider->status == 'Inactive')
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="d-flex align-items-center ">
                                            <a class="btn btn-outline-primary mr-2"
                                                href="{{ route('admin.slider.edit', $slider->id) }}">Edit</a>
                                            <form action="{{ route('admin.slider.delete', $slider->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this slider?')">
                                                @csrf
                                                <button class="btn btn-outline-danger">Delete</button>
                                            </form>
                                        </td>


                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
