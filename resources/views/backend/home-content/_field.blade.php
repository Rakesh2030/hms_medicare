{{--
    Renders one schema field.
    $field = field definition, $name = input name, $value = current value, $top = true for top-level fields
--}}
@php
    $type = $field['type'];
    $label = $field['label'] ?? '';
    $dotted = str_replace(['[', ']'], ['.', ''], $name);
    $inputId = $top ?? false ? $name : null;
@endphp

@if ($type === 'heading')

    <h5 class="mt-4 mb-3 border-bottom pb-2">{{ $label }}</h5>
@elseif ($type === 'note')
    <div class="alert alert-info">
        <i class="mdi mdi-information-outline"></i> {{ $label }}
    </div>
@elseif ($type === 'repeater')
    @php
        $rows = old($dotted, $value);
        $rows = is_array($rows) ? array_values($rows) : [];
        $itemLabel = $field['item_label'] ?? 'Item';
    @endphp

    <div class="form-group repeater" data-max="{{ $field['max'] ?? 20 }}" data-next="{{ count($rows) + 100 }}"
        data-item-label="{{ $itemLabel }}">
        <label class="font-weight-bold">
            {{ $label }}
            <small class="text-muted font-weight-normal">
                ({{ $field['min'] ?? 0 }} to {{ $field['max'] ?? 20 }} items)
            </small>
        </label>

        @if (!empty($field['help']))
            <small class="text-muted d-block mb-2">{{ $field['help'] }}</small>
        @endif

        @error($dotted)
            <small class="text-danger d-block mb-2">{{ $message }}</small>
        @enderror

        <div class="rep-rows">
            @foreach ($rows as $i => $row)
                @include('backend.home-content._row', [
                    'field' => $field,
                    'name' => $name,
                    'index' => $i,
                    'row' => $row,
                ])
            @endforeach
        </div>

        <button type="button" class="btn btn-outline-primary btn-sm rep-add">
            <i class="mdi mdi-plus"></i> Add {{ $itemLabel }}
        </button>

        <template class="rep-template">
            @include('backend.home-content._row', [
                'field' => $field,
                'name' => $name,
                'index' => '__INDEX__',
                'row' => [],
            ])
        </template>
    </div>
@else
    <div class="form-group">
        <label @if ($inputId) for="{{ $inputId }}" @endif>
            {{ $label }}
            @if (!empty($field['required']))
                <span class="text-danger">*</span>
            @endif
        </label>

        @if ($type === 'textarea')
            <textarea name="{{ $name }}" @if ($inputId) id="{{ $inputId }}" @endif
                class="form-control" rows="3">{{ old($dotted, $value) }}</textarea>
        @elseif ($type === 'number')
            <input type="number" step="any" name="{{ $name }}"
                @if ($inputId) id="{{ $inputId }}" @endif class="form-control"
                min="{{ $field['min'] ?? 0 }}" max="{{ $field['max'] ?? 1000000 }}"
                value="{{ old($dotted, $value) }}">
        @elseif ($type === 'image')
            @php
                $existingName = str_ends_with($name, ']') ? substr($name, 0, -1) . '__existing]' : $name . '__existing';
                $existing = old($dotted . '__existing', $value);
            @endphp

            <input type="hidden" name="{{ $existingName }}" value="{{ $existing }}">
            <input type="file" name="{{ $name }}"
                @if ($inputId) id="{{ $inputId }}" @endif class="form-control"
                accept="image/jpeg,image/png,image/webp" data-preview="1">
            <small class="text-muted d-block mt-1">
                JPG, PNG or WEBP, up to 3 MB. Leave empty to keep the current image.
            </small>

            <img class="js-preview mt-2" src="{{ \App\Support\HomePage::image($existing) }}" alt="Preview"
                style="max-height: 90px; max-width: 220px; object-fit: cover; border-radius: 6px; {{ $existing ? '' : 'display:none;' }}">
        @else
            {{-- text, link, icon --}}
            <input type="text" name="{{ $name }}"
                @if ($inputId) id="{{ $inputId }}" @endif class="form-control"
                value="{{ old($dotted, $value) }}"
                @if ($type === 'icon') placeholder="bi-heart-pulse" @endif>
        @endif

        @if (!empty($field['help']))
            <small class="text-muted d-block">{{ $field['help'] }}</small>
        @endif

        @if ($type === 'icon')
            <small class="text-muted d-block">
                Icon names: <a href="https://icons.getbootstrap.com" target="_blank"
                    rel="noopener">icons.getbootstrap.com</a>
            </small>
        @endif

        @error($dotted)
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror
    </div>

@endif
