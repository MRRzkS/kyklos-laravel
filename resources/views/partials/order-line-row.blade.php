{{-- Shared by the purchase and sales order forms: both price their lines the same way. --}}
<tr>
    <td>
        <select name="lines[{{ $index }}][id_item]" class="input">
            <option value="">— pilih barang —</option>
            @foreach ($items as $item)
                <option value="{{ $item->id_item }}" @selected(($line['id_item'] ?? null) == $item->id_item)>
                    {{ $item->sku }} · {{ $item->item_name }}
                </option>
            @endforeach
        </select>
        @error("lines.{$index}.id_item") <p class="field-error">{{ $message }}</p> @enderror
    </td>

    <td class="w-28">
        <input type="number" min="1" step="1" name="lines[{{ $index }}][quantity]"
               value="{{ $line['quantity'] ?? 1 }}" class="input">
        @error("lines.{$index}.quantity") <p class="field-error">{{ $message }}</p> @enderror
    </td>

    <td class="w-40">
        <input type="number" min="0" step="0.01" name="lines[{{ $index }}][price]"
               value="{{ $line['price'] ?? 0 }}" class="input">
        @error("lines.{$index}.price") <p class="field-error">{{ $message }}</p> @enderror
    </td>

    <td class="w-28">
        <input type="number" min="0" max="100" step="0.01" name="lines[{{ $index }}][discount_percent]"
               value="{{ $line['discount_percent'] ?? 0 }}" class="input">
        @error("lines.{$index}.discount_percent") <p class="field-error">{{ $message }}</p> @enderror
    </td>

    <td class="w-24 text-right">
        <button type="button" data-remove-line class="btn btn-danger">Hapus</button>
    </td>
</tr>
