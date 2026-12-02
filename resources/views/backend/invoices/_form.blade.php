{{-- $invoice is null on create, an Invoice (Draft) on edit --}}
@php
    $inv = $invoice ?? null;
    $rows = old('items', $items ?? []);
@endphp

@if ($appointment)
    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
    <div class="alert alert-info py-2">
        <i class="mdi mdi-calendar-check"></i>
        Billing for appointment <strong>{{ $appointment->appointment_no }}</strong>
    </div>
@endif

@if ($admission)
    <input type="hidden" name="admission_id" value="{{ $admission->id }}">
    <div class="alert alert-info py-2">
        <i class="mdi mdi-hospital-building"></i>
        Billing for admission <strong>{{ $admission->admission_no }}</strong>.
        Bed charges are filled in from the bed history. Check them before issuing.
    </div>
@endif

@if ($existing->isNotEmpty())
    <div class="alert alert-warning">
        <i class="mdi mdi-alert-outline"></i>
        This visit already has an invoice:
        @foreach ($existing as $other)
            <a href="{{ route('invoices.show', $other->id) }}">{{ $other->invoice_no }}</a>
            ({{ $other->status }}){{ !$loop->last ? ',' : '' }}
        @endforeach
        &mdash; create another only for extra charges.
    </div>
@endif

{{-- ================= Patient & date ================= --}}
<h5 class="mb-3">Patient</h5>

<div class="row">
    <div class="col-md-8 form-group">
        @if ($inv)
            <label>Patient</label>
            <div class="alert alert-secondary mb-0">
                <strong>{{ $inv->patient->full_name }}</strong> &bull; MRN: {{ $inv->patient->mrn }}
            </div>
        @else
            <label for="patient_id">Patient <span class="text-danger">*</span></label>
            <select name="patient_id" id="patient_id" class="form-control" required>
                <option value="">Select patient</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                        {{ old('patient_id', $selectedPatientId) == $patient->id ? 'selected' : '' }}>
                        {{ $patient->full_name }} &mdash; {{ $patient->mrn }} ({{ $patient->phone }})
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    <div class="col-md-4 form-group">
        <label for="invoice_date">Invoice Date <span class="text-danger">*</span></label>
        <input type="date" name="invoice_date" id="invoice_date" class="form-control" max="{{ date('Y-m-d') }}"
            value="{{ old('invoice_date', $inv?->invoice_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
    </div>
</div>

{{-- ================= Line items ================= --}}
<h5 class="mt-4 mb-3">Items</h5>

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Service</th>
                <th>Description</th>
                <th>Qty</th>
                <th>Unit Price (&#8377;)</th>
                <th class="text-right">Amount (&#8377;)</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="itemsBody"></tbody>
    </table>
</div>

<button type="button" id="addRowBtn" class="btn btn-outline-primary btn-sm mb-4">
    <i class="mdi mdi-plus"></i> Add Item
</button>

{{-- ================= Totals ================= --}}
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="4"
                placeholder="Optional notes shown on the invoice">{{ old('notes', $inv?->notes) }}</textarea>
        </div>
    </div>

    <div class="col-md-6">
        <table class="table table-borderless">
            <tr>
                <th>Subtotal</th>
                <td class="text-right">&#8377;<span id="subtotalText">0.00</span></td>
            </tr>
            <tr>
                <th class="align-middle">Discount (&#8377;)</th>
                <td class="text-right">
                    <input type="number" step="0.01" min="0" name="discount_amount" id="discount_amount"
                        class="form-control form-control-sm d-inline-block" style="width: 140px;"
                        value="{{ old('discount_amount', $inv ? (float) $inv->discount_amount : 0) }}">
                </td>
            </tr>
            <tr>
                <th class="align-middle">Tax (%)</th>
                <td class="text-right">
                    <input type="number" step="0.01" min="0" max="100" name="tax_percent"
                        id="tax_percent" class="form-control form-control-sm d-inline-block" style="width: 140px;"
                        value="{{ old('tax_percent', $inv ? (float) $inv->tax_percent : 0) }}">
                    <small class="text-muted d-block">Tax amount: &#8377;<span id="taxText">0.00</span></small>
                </td>
            </tr>
            <tr>
                <th>
                    <h5 class="mb-0">Total</h5>
                </th>
                <td class="text-right">
                    <h5 class="mb-0">&#8377;<span id="totalText">0.00</span></h5>
                </td>
            </tr>
        </table>
        <small class="text-muted">The final amounts are recalculated on the server when you save.</small>
    </div>
</div>

<script>
    (function() {
        const services = @json($services);
        const initialRows = @json(array_values($rows));

        const body = document.getElementById('itemsBody');
        const discountEl = document.getElementById('discount_amount');
        const taxEl = document.getElementById('tax_percent');
        let index = 0;

        const money = n => (Math.round(n * 100) / 100).toFixed(2);

        function recalc() {
            let subtotal = 0;

            body.querySelectorAll('tr').forEach(function(tr) {
                const qty = parseFloat(tr.querySelector('.js-qty').value) || 0;
                const price = parseFloat(tr.querySelector('.js-price').value) || 0;
                const amount = qty * price;
                tr.querySelector('.js-amount').textContent = money(amount);
                subtotal += amount;
            });

            let discount = parseFloat(discountEl.value) || 0;
            if (discount > subtotal) discount = subtotal;

            const taxPercent = parseFloat(taxEl.value) || 0;
            const tax = (subtotal - discount) * taxPercent / 100;

            document.getElementById('subtotalText').textContent = money(subtotal);
            document.getElementById('taxText').textContent = money(tax);
            document.getElementById('totalText').textContent = money(subtotal - discount + tax);
        }

        function addRow(data) {
            data = data || {};
            const i = index++;
            const tr = document.createElement('tr');

            tr.innerHTML =
                '<td style="min-width:190px;"><select class="form-control form-control-sm js-service"></select>' +
                '<input type="hidden" class="js-type"></td>' +
                '<td><input type="text" class="form-control form-control-sm js-desc" maxlength="255" required></td>' +
                '<td style="width:90px;"><input type="number" min="1" class="form-control form-control-sm js-qty" required></td>' +
                '<td style="width:140px;"><input type="number" min="0" step="0.01" class="form-control form-control-sm js-price" required></td>' +
                '<td class="js-amount text-right align-middle" style="width:110px;">0.00</td>' +
                '<td style="width:50px;"><button type="button" class="btn btn-outline-danger btn-sm js-remove">&times;</button></td>';

            const select = tr.querySelector('.js-service');
            const type = tr.querySelector('.js-type');
            const desc = tr.querySelector('.js-desc');
            const qty = tr.querySelector('.js-qty');
            const price = tr.querySelector('.js-price');

            select.name = 'items[' + i + '][hospital_service_id]';
            type.name = 'items[' + i + '][item_type]';
            desc.name = 'items[' + i + '][description]';
            qty.name = 'items[' + i + '][quantity]';
            price.name = 'items[' + i + '][unit_price]';

            select.appendChild(new Option('Custom / other', ''));
            services.forEach(function(service) {
                select.appendChild(new Option(service.name, service.id));
            });

            select.value = data.hospital_service_id ? String(data.hospital_service_id) : '';
            type.value = data.item_type || (select.value ? 'service' : 'custom');
            desc.value = data.description || '';
            qty.value = data.quantity || 1;
            price.value = (data.unit_price !== undefined && data.unit_price !== null) ? data.unit_price : '';

            select.addEventListener('change', function() {
                const chosen = services.find(s => String(s.id) === select.value);

                if (chosen) {
                    desc.value = chosen.name;
                    price.value = chosen.price;
                    type.value = 'service';
                } else if (type.value === 'service') {
                    type.value = 'custom';
                }
                recalc();
            });

            [qty, price].forEach(el => el.addEventListener('input', recalc));

            tr.querySelector('.js-remove').addEventListener('click', function() {
                // always keep at least one row
                if (body.querySelectorAll('tr').length > 1) {
                    tr.remove();
                    recalc();
                }
            });

            body.appendChild(tr);
        }

        document.getElementById('addRowBtn').addEventListener('click', function() {
            addRow({});
        });

        [discountEl, taxEl].forEach(el => el.addEventListener('input', recalc));

        if (initialRows.length) {
            initialRows.forEach(addRow);
        } else {
            addRow({});
        }

        recalc();
    })();
</script>
