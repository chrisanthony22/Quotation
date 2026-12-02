@csrf

@php
    $items = old('items', $quotation->exists
        ? $quotation->items->map(fn ($i) => [
            'item_type'  => $i->item_type,
            'description' => $i->description,
            'unit'       => $i->unit,
            'quantity'   => (float) $i->quantity,
            'unit_price' => (float) $i->unit_price,
        ])->all()
        : [['item_type' => 'service', 'description' => '', 'unit' => '', 'quantity' => 1, 'unit_price' => 0]]);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Client <span class="text-danger">*</span></label>
        <select name="client_id" class="form-select" required>
            <option value="">Select client...</option>
            @foreach ($clients as $c)
                <option value="{{ $c->id }}" @selected((string) old('client_id', $quotation->client_id) === (string) $c->id)>
                    {{ $c->company_name }} ({{ $c->client_code }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Date <span class="text-danger">*</span></label>
        <input type="date" name="quotation_date" class="form-control"
               value="{{ old('quotation_date', optional($quotation->quotation_date)->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-2">
        <label class="form-label">Valid until</label>
        <input type="date" name="valid_until" class="form-control"
               value="{{ old('valid_until', optional($quotation->valid_until)->format('Y-m-d')) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach ($statuses as $s)
                <option value="{{ $s }}" @selected(old('status', $quotation->status) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
</div>

<h5 class="mt-4">Items</h5>
<div class="table-responsive">
    <table class="table table-sm align-middle" id="itemsTable">
        <thead class="table-light">
        <tr>
            <th style="width:130px">Type</th>
            <th>Description</th>
            <th style="width:90px">Unit</th>
            <th style="width:110px">Qty</th>
            <th style="width:140px">Unit price</th>
            <th style="width:140px" class="money">Amount</th>
            <th style="width:50px"></th>
        </tr>
        </thead>
        <tbody id="itemsBody">
        @foreach ($items as $i => $item)
            <tr class="item-row">
                <td>
                    <select name="items[{{ $i }}][item_type]" class="form-select form-select-sm">
                        <option value="service" @selected(($item['item_type'] ?? '') === 'service')>Service</option>
                        <option value="material" @selected(($item['item_type'] ?? '') === 'material')>Material</option>
                    </select>
                </td>
                <td><input type="text" name="items[{{ $i }}][description]" class="form-control form-control-sm" value="{{ $item['description'] ?? '' }}" required></td>
                <td><input type="text" name="items[{{ $i }}][unit]" class="form-control form-control-sm" value="{{ $item['unit'] ?? '' }}"></td>
                <td><input type="number" step="0.001" min="0" name="items[{{ $i }}][quantity]" class="form-control form-control-sm qty" value="{{ $item['quantity'] ?? 0 }}" required></td>
                <td><input type="number" step="0.01" min="0" name="items[{{ $i }}][unit_price]" class="form-control form-control-sm price" value="{{ $item['unit_price'] ?? 0 }}" required></td>
                <td class="money line-amount">0.00</td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove">&times;</button></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<button type="button" class="btn btn-sm btn-outline-primary" id="addRow">+ Add item</button>

<div class="row justify-content-end mt-4">
    <div class="col-md-5 col-lg-4">
        <table class="table table-sm mb-0">
            <tr>
                <td>Subtotal</td>
                <td class="money" id="subtotalCell">0.00</td>
            </tr>
            <tr>
                <td class="align-middle">Discount</td>
                <td><input type="number" step="0.01" min="0" name="discount" id="discount" class="form-control form-control-sm text-end"
                           value="{{ old('discount', (float) $quotation->discount) }}"></td>
            </tr>
            <tr>
                <td class="align-middle">Tax</td>
                <td><input type="number" step="0.01" min="0" name="tax_amount" id="tax" class="form-control form-control-sm text-end"
                           value="{{ old('tax_amount', (float) $quotation->tax_amount) }}"></td>
            </tr>
            <tr class="fw-bold">
                <td>Total</td>
                <td class="money" id="totalCell">0.00</td>
            </tr>
        </table>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-md-6">
        <label class="form-label">Terms &amp; conditions</label>
        <textarea name="terms_conditions" rows="3" class="form-control">{{ old('terms_conditions', $quotation->terms_conditions) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Remarks</label>
        <textarea name="remarks" rows="3" class="form-control">{{ old('remarks', $quotation->remarks) }}</textarea>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary">Save quotation</button>
    <a href="{{ route('quotations.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>

@push('scripts')
<script>
(function () {
    var body = document.getElementById('itemsBody');
    var nextIndex = {{ count($items) }};

    function fmt(n) {
        return n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function recalc() {
        var subtotal = 0;
        body.querySelectorAll('.item-row').forEach(function (row) {
            var qty = parseFloat(row.querySelector('.qty').value) || 0;
            var price = parseFloat(row.querySelector('.price').value) || 0;
            var amount = Math.round(qty * price * 100) / 100;
            row.querySelector('.line-amount').textContent = fmt(amount);
            subtotal += amount;
        });
        var discount = parseFloat(document.getElementById('discount').value) || 0;
        var tax = parseFloat(document.getElementById('tax').value) || 0;
        document.getElementById('subtotalCell').textContent = fmt(subtotal);
        document.getElementById('totalCell').textContent = fmt(Math.max(0, subtotal - discount + tax));
    }

    function rowHtml(i) {
        return '<tr class="item-row">' +
            '<td><select name="items[' + i + '][item_type]" class="form-select form-select-sm">' +
            '<option value="service">Service</option><option value="material">Material</option></select></td>' +
            '<td><input type="text" name="items[' + i + '][description]" class="form-control form-control-sm" required></td>' +
            '<td><input type="text" name="items[' + i + '][unit]" class="form-control form-control-sm"></td>' +
            '<td><input type="number" step="0.001" min="0" name="items[' + i + '][quantity]" class="form-control form-control-sm qty" value="1" required></td>' +
            '<td><input type="number" step="0.01" min="0" name="items[' + i + '][unit_price]" class="form-control form-control-sm price" value="0" required></td>' +
            '<td class="money line-amount">0.00</td>' +
            '<td><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove">&times;</button></td>' +
            '</tr>';
    }

    document.getElementById('addRow').addEventListener('click', function () {
        body.insertAdjacentHTML('beforeend', rowHtml(nextIndex++));
        recalc();
    });

    body.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            if (body.querySelectorAll('.item-row').length > 1) {
                e.target.closest('tr').remove();
                recalc();
            }
        }
    });

    document.addEventListener('input', function (e) {
        if (e.target.matches('.qty, .price, #discount, #tax')) { recalc(); }
    });

    recalc();
})();
</script>
@endpush
