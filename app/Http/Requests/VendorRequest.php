<?php

namespace App\Http\Requests;

use App\Support\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendorRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'vendor_name' => [
                'required', 'string', 'max:100',
                Rule::unique('m_vendor', 'vendor_name')->ignore($this->route('vendor')?->id_vendor, 'id_vendor'),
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
            'vendor_name' => 'nama vendor',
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
