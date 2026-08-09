<?php

namespace App\Http\Requests;

use App\Support\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'customer_name' => [
                'required', 'string', 'max:100',
                Rule::unique('m_customer', 'customer_name')->ignore($this->route('customer')?->id_customer, 'id_customer'),
            ],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^[0-9()+\- ]+$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(RecordStatus::masterDataChoices()))],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nama pelanggan',
            'contact_person' => 'narahubung',
            'phone' => 'telepon',
            'email' => 'email',
            'address' => 'alamat',
            'description' => 'keterangan',
            'status' => 'status',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Kolom telepon hanya boleh berisi angka, spasi, dan tanda + ( ) -.',
        ];
    }
}
