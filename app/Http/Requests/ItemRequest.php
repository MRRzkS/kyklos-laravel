<?php

namespace App\Http\Requests;

use App\Support\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'sku' => [
                'required', 'string', 'max:30',
                Rule::unique('m_item', 'sku')->ignore($this->route('item')?->id_item, 'id_item'),
            ],
            'item_name' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            // Selling below cost is almost always a typing slip, so it is rejected here.
            'selling_price' => ['required', 'numeric', 'min:0', 'gte:purchase_price'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(RecordStatus::masterDataChoices()))],
        ];
    }

    public function attributes(): array
    {
        return [
            'sku' => 'SKU',
            'item_name' => 'nama barang',
            'unit' => 'satuan',
            'purchase_price' => 'harga beli',
            'selling_price' => 'harga jual',
            'description' => 'keterangan',
            'status' => 'status',
        ];
    }
}
