@include('partials.validation-summary')

<div class="card mt-4 space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="sku" class="label">SKU</label>
            <input id="sku" type="text" name="sku" value="{{ old('sku', $item->sku) }}" class="input" required>
            @error('sku') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="item_name" class="label">Nama barang</label>
            <input id="item_name" type="text" name="item_name" value="{{ old('item_name', $item->item_name) }}" class="input" required>
            @error('item_name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="unit" class="label">Satuan</label>
            <input id="unit" type="text" name="unit" value="{{ old('unit', $item->unit) }}" class="input" placeholder="rim, botol, batang" required>
            @error('unit') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach (\App\Support\RecordStatus::masterDataChoices() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $item->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="purchase_price" class="label">Harga beli</label>
            <input id="purchase_price" type="number" step="0.01" min="0" name="purchase_price"
                   value="{{ old('purchase_price', $item->purchase_price) }}" class="input" required>
            @error('purchase_price') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="selling_price" class="label">Harga jual</label>
            <input id="selling_price" type="number" step="0.01" min="0" name="selling_price"
                   value="{{ old('selling_price', $item->selling_price) }}" class="input" required>
            @error('selling_price') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="input">{{ old('description', $item->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('items.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</div>
