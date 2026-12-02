@extends('backend.layouts.app')
@section('title', 'Homepage Content')
@section('content')
<div class="content-wrapper">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div><h4 class="mb-1">Homepage Content</h4><p class="text-muted mb-0">{{ $types[$type] }}</p></div>
        <a href="{{ route('admin.content.create', ['type' => $type]) }}" class="btn btn-primary">Add Content</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="card"><div class="card-body">
        <form method="GET" action="{{ route('admin.content.index') }}" class="form-inline mb-4">
            <label class="mr-2" for="type">Section</label>
            <select name="type" id="type" class="form-control mr-2" onchange="this.form.submit()">
                @foreach($types as $key => $label)<option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>@endforeach
            </select>
            <noscript><button class="btn btn-secondary">Show</button></noscript>
        </form>
        <div class="table-responsive"><table class="table table-striped">
            <thead><tr><th>Order</th><th>Title</th><th>Image</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
            <tbody>@forelse($items as $item)
                <tr><td>{{ $item->sort_order }}</td><td>{{ $item->title }}</td><td>@if($item->image)<img src="{{ asset($item->image) }}" alt="" style="height:40px;width:60px;object-fit:cover">@endif</td>
                <td><span class="badge badge-{{ $item->is_active ? 'success' : 'secondary' }}">{{ $item->is_active ? 'Published' : 'Unpublished' }}</span></td>
                <td class="text-right"><a class="btn btn-sm btn-info" href="{{ route('admin.content.edit', $item) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('admin.content.toggle', $item) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-warning">{{ $item->is_active ? 'Unpublish' : 'Publish' }}</button></form>
                    <form class="d-inline" method="POST" action="{{ route('admin.content.destroy', $item) }}" onsubmit="return confirm('Delete this content item?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                </td></tr>
            @empty<tr><td colspan="5" class="text-center text-muted">No content has been added for this section.</td></tr>@endforelse</tbody>
        </table></div>
    </div></div>
</div>
@endsection
