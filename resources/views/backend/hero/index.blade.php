@extends('backend.layouts.app')
@section('title', 'Hero Section Table')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Hero Section List</h4>

                    <a href="{{ route('hero.create') }}" class="btn btn-outline-primary">
                        <i class="mdi mdi-plus"></i> Add Hero Section
                    </a>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Message --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Hero Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table id="order-listing" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($heroes as $hero)
                                    <tr>
                                        {{-- Serial Number --}}
                                        <td>{{ $heroes->firstItem() + $loop->index }}</td>

                                        {{-- Title --}}
                                        <td>{{ $hero->title }}</td>

                                        {{-- Image --}}
                                        <td>
                                            @if ($hero->image)
                                                <img src="{{ asset('storage/' . $hero->image) }}" alt="{{ $hero->title }}"
                                                    style="width: 65px; height: 45px; object-fit: cover; border-radius: 5px;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>

                                        {{-- Description --}}
                                        <td>{{ \Illuminate\Support\Str::limit($hero->description, 80) }}</td>

                                        {{-- Actions --}}
                                        <td>
                                            <div class="d-flex align-items-center">

                                                {{-- Edit --}}
                                                <a href="{{ route('hero.edit', $hero->id) }}"
                                                    class="btn btn-outline-primary btn-sm mr-2">
                                                    <i class="mdi mdi-pencil"></i> Edit
                                                </a>

                                                {{-- Delete --}}
                                                <form action="{{ route('hero.destroy', $hero->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this hero section?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="mdi mdi-delete"></i> Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No hero sections found.
                                            <a href="{{ route('hero.create') }}">
                                                Add Hero Section
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination (remove if you use DataTables paging and ->get() in controller) --}}
                <div class="mt-3">
                    {{ $heroes->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
