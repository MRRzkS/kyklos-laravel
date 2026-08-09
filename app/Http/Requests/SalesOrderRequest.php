<?php

namespace App\Http\Requests;

use App\Support\MasterDataRule;
use App\Support\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalesOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'so_no' => [
                'required', 'string', 'max:30',
                Rule::unique('sales_order', 'so_no')
                    ->ignore($this->route('sales_order')?->id_sales_order, 'id_sales_order'),
            ],
            'id_customer' => ['required', MasterDataRule::notArchived('m_customer', 'id_customer')],
            'order_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:order_date'],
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
            'so_no' => 'nomor SO',
            'id_customer' => 'pelanggan',
            'order_date' => 'tanggal order',
            'due_date' => 'tanggal jatuh tempo',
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
            'lines.required' => 'Sales order harus memuat minimal satu baris barang.',
            'lines.*.id_item.distinct' => 'Barang yang sama tidak boleh dipilih pada dua baris.',
        ];
    }
}
