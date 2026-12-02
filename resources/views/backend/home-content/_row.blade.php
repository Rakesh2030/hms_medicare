{{-- One row of a repeater. $field = the repeater, $name = its input name, $index, $row --}}
<div class="rep-row border rounded p-3 mb-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong class="rep-title">{{ $field['item_label'] ?? 'Item' }}</strong>
        <button type="button" class="btn btn-outline-danger btn-sm rep-remove">
            <i class="mdi mdi-delete"></i> Remove
        </button>
    </div>

    @foreach ($field['fields'] as $sub)
        @include('backend.home-content._field', [
            'field' => $sub,
            'name' => $name . '[' . $index . '][' . $sub['name'] . ']',
            'value' => $row[$sub['name']] ?? '',
            'top' => false,
        ])
    @endforeach
</div>
