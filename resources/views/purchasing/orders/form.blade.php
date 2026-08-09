@php
    $lineRows = old('lines', $purchaseOrder->exists
        ? $purchaseOrder->details->map(fn ($detail) => [
            'id_item' => $detail->id_item,
            'quantity' => $detail->quantity,
            'price' => $detail->price,
            'discount_percent' => $detail->discount_percent,
        ])->all()
        : []);

    if (count($lineRows) === 0) {
        $lineRows = [['id_item' => null, 'quantity' => 1, 'price' => 0, 'discount_percent' => 0]];
    }
@endphp

@include('partials.validation-summary')

<div class="card mt-4 space-y-4">
    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="po_no" class="label">Nomor PO</label>
            <input id="po_no" type="text" name="po_no" value="{{ old('po_no', $purchaseOrder->po_no) }}"
                   class="input" placeholder="PO-2026-0001" required>
            @error('po_no') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="id_vendor" class="label">Vendor</label>
            <select id="id_vendor" name="id_vendor" class="input" required>
                <option value="">— pilih vendor —</option>
                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->id_vendor }}" @selected(old('id_vendor', $purchaseOrder->id_vendor) == $vendor->id_vendor)>
                        {{ $vendor->vendor_name }}
                    </option>
                @endforeach
            </select>
            @error('id_vendor') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach (\App\Support\RecordStatus::documentChoices() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $purchaseOrder->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="order_date" class="label">Tanggal order</label>
            <input id="order_date" type="date" name="order_date"
                   value="{{ old('order_date', $purchaseOrder->order_date?->format('Y-m-d')) }}"
                   class="input" required>
            @error('order_date') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="expected_date" class="label">Tanggal diharapkan</label>
            <input id="expected_date" type="date" name="expected_date"
                   value="{{ old('expected_date', $purchaseOrder->expected_date?->format('Y-m-d')) }}" class="input">
            @error('expected_date') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="vat_percent" class="label">PPN (%)</label>
            <input id="vat_percent" type="number" min="0" max="100" step="0.01" name="vat_percent"
                   value="{{ old('vat_percent', $purchaseOrder->vat_percent) }}" class="input" required>
            @error('vat_percent') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="2" class="input">{{ old('description', $purchaseOrder->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="card mt-4">
    <div class="mb-3 flex items-center justify-between">
        <p class="font-medium text-white">Baris barang</p>
        <button type="button" id="add-order-line" class="btn btn-ghost">Tambah baris</button>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Kuantitas</th>
                <th>Harga satuan</th>
                <th>Diskon (%)</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="order-lines" data-next-index="{{ count($lineRows) }}">
            @foreach ($lineRows as $index => $line)
                @include('partials.order-line-row', ['index' => $index, 'line' => $line, 'items' => $items])
            @endforeach
        </tbody>
    </table>

    <p class="mt-3 text-xs text-slate-500">Subtotal, PPN, dan grand total dihitung ulang di server saat disimpan.</p>

    <div class="mt-4 flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('purchase-orders.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</div>

<template id="order-line-template">
    @include('partials.order-line-row', [
        'index' => '__INDEX__',
        'line' => ['id_item' => null, 'quantity' => 1, 'price' => 0, 'discount_percent' => 0],
        'items' => $items,
    ])
</template>

@include('partials.order-line-script')
