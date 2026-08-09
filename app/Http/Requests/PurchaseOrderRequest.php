<?php

namespace App\Http\Requests;

use App\Support\RecordStatus;
use App\Support\MasterDataRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PurchaseOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'po_no' => [
                'required', 'string', 'max:30',
                Rule::unique('purchase_order', 'po_no')
                    ->ignore($this->route('purchase_order')?->id_purchase_order, 'id_purchase_order'),
            ],
            'id_vendor' => ['required', MasterDataRule::notArchived('m_vendor', 'id_vendor')],
            'order_date' => ['required', 'date'],
            'expected_date' => ['nullable', 'date', 'after_or_equal:order_date'],
            'vat_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(RecordStatus::documentChoices()))],

            'lines' => ['required', 'array', 'min:1'],
            // `distinct` keeps one item from appearing on two lines of the same order.
            'lines.*.id_item' => ['required', 'distinct', MasterDataRule::notArchived('m_item', 'id_item')],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.price' => ['required', 'numeric', 'min:0'],
            'lines.*.discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'po_no' => 'nomor PO',
            'id_vendor' => 'vendor',
            'order_date' => 'tanggal order',
            'expected_date' => 'tanggal diharapkan',
            'vat_percent' => 'PPN',
            'description' => 'keterangan',
            'status' => 'status',
            'lines' => 'baris barang',
            'lines.*.id_item' => 'barang',
            'lines.*.quantity' => 'kuantitas',
            'lines.*.price' => 'harga',
            'lines.*.discount_percent' => 'diskon',
        ];
    }

    public function messages(): array
    {
        return [
            'lines.required' => 'Purchase order harus memuat minimal satu baris barang.',
            'lines.*.id_item.distinct' => 'Barang yang sama tidak boleh dipilih pada dua baris.',
        ];
    }
}
