@extends('backend.layouts.app')
@section('title', $item->exists ? 'Edit Homepage Content' : 'Add Homepage Content')
@section('content')
<div class="content-wrapper"><div class="card"><div class="card-body">
    <h4 class="card-title">{{ $item->exists ? 'Edit' : 'Add' }} {{ $types[$type] }}</h4>
    <p class="text-muted">Text is escaped on the public site. Use the optional JSON metadata field for section-specific labels, icons, links, and metrics.</p>
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.content.update', $item) : route('admin.content.store') }}">
        @csrf @if($item->exists) @method('PUT') @endif
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="form-group"><label>Title</label><input class="form-control" name="title" value="{{ old('title', $item->title) }}" required></div>
        <div class="form-group"><label>Subtitle / label</label><input class="form-control" name="subtitle" value="{{ old('subtitle', $item->subtitle) }}"></div>
        <div class="form-group"><label>Description</label><textarea class="form-control" name="description" rows="4">{{ old('description', $item->description) }}</textarea></div>
        <div class="form-group"><label>Additional text</label><textarea class="form-control" name="body" rows="5">{{ old('body', $item->body) }}</textarea></div>
        <div class="form-group"><label>Image</label>@if($item->image)<div class="mb-2"><img src="{{ asset($item->image) }}" alt="" style="max-height:120px"></div>@endif<input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
        <div class="form-group"><label>Metadata (valid JSON)</label><textarea class="form-control font-monospace" name="meta" rows="7" placeholder='{"icon":"bi bi-heart-pulse","link":"/medinova/appointment"}'>{{ old('meta', json_encode($item->meta ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea></div>
        <div class="form-row"><div class="form-group col-md-3"><label>Display order</label><input class="form-control" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}"></div>
        <div class="form-group col-md-3 pt-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked(old('is_active', $item->is_active))><label class="form-check-label" for="active">Published</label></div></div></div>
        <button class="btn btn-success">Save Content</button> <a class="btn btn-light" href="{{ route('admin.content.index', ['type' => $type]) }}">Cancel</a>
    </form>
</div></div></div>
@endsection
