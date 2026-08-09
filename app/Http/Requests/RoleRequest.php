<?php

namespace App\Http\Requests;

use App\Support\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'role_name' => [
                'required', 'string', 'max:50',
                Rule::unique('m_role', 'role_name')->ignore($this->route('role')?->id_role, 'id_role'),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(RecordStatus::masterDataChoices()))],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => [Rule::exists('m_permission', 'id_permission')],
        ];
    }

    public function attributes(): array
    {
        return [
            'role_name' => 'nama peran',
            'description' => 'keterangan',
            'status' => 'status',
            'permissions' => 'hak akses',
        ];
    }

    public function messages(): array
    {
        return [
            'permissions.required' => 'Pilih minimal satu hak akses untuk peran ini.',
        ];
    }
}
