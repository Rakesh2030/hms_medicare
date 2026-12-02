@extends('backend.layouts.app')

@section('title', 'Edit ' . $definition['title'])

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                            <div>
                                <h4 class="card-title mb-1">{{ $definition['title'] }}</h4>
                                <small class="text-muted">{{ $definition['description'] }}</small>
                            </div>

                            <div class="mt-3 mt-md-0">
                                <a href="{{ url('/') }}" target="_blank" rel="noopener"
                                    class="btn btn-outline-primary btn-sm mr-2">
                                    <i class="mdi mdi-open-in-new"></i> View Website
                                </a>
                                <a href="{{ route('home-content.index') }}" class="btn btn-light btn-sm">Back</a>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('home-content.update', $section) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            @foreach ($definition['fields'] as $field)
                                @include('backend.home-content._field', [
                                    'field' => $field,
                                    'name' => $field['name'] ?? '',
                                    'value' => isset($field['name']) ? $content[$field['name']] ?? '' : '',
                                    'top' => true,
                                ])
                            @endforeach

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Changes</button>
                                <a href="{{ route('home-content.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                        <hr class="my-4">

                        <form action="{{ route('home-content.reset', $section) }}" method="POST"
                            onsubmit="return confirm('Reset this section to the original default content? Your changes and uploaded images for this section will be lost.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="mdi mdi-restore"></i> Reset to Default Content
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            // ----- repeaters: add / remove / renumber rows -----
            function renumber(rep) {
                const label = rep.dataset.itemLabel || 'Item';
                rep.querySelectorAll(':scope > .rep-rows > .rep-row').forEach(function(row, i) {
                    row.querySelector('.rep-title').textContent = label + ' ' + (i + 1);
                });
            }

            document.querySelectorAll('.repeater').forEach(function(rep) {
                const rows = rep.querySelector(':scope > .rep-rows');
                const tpl = rep.querySelector(':scope > .rep-template');
                const max = parseInt(rep.dataset.max, 10);
                let next = parseInt(rep.dataset.next, 10);

                rep.querySelector(':scope > .rep-add').addEventListener('click', function() {
                    if (rows.children.length >= max) {
                        alert('You can add up to ' + max + ' items here.');
                        return;
                    }
                    rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replace(/__INDEX__/g, next++));
                    renumber(rep);
                });

                rep.addEventListener('click', function(e) {
                    const btn = e.target.closest('.rep-remove');
                    if (btn && btn.closest('.repeater') === rep) {
                        btn.closest('.rep-row').remove();
                        renumber(rep);
                    }
                });

                renumber(rep);
            });

            // ----- image preview -----
            document.addEventListener('change', function(e) {
                if (e.target.matches('input[type=file][data-preview]')) {
                    const img = e.target.closest('.form-group').querySelector('.js-preview');
                    if (img && e.target.files && e.target.files[0]) {
                        img.src = URL.createObjectURL(e.target.files[0]);
                        img.style.display = 'block';
                    }
                }
            });
        })();
    </script>

@endsection
