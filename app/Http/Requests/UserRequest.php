<?php

namespace App\Http\Requests;

use App\Support\RecordStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function rules(): array
    {
        $editedUser = $this->route('user');

        return [
            'full_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('m_user', 'email')->ignore($editedUser?->id_user, 'id_user'),
            ],
            // On edit an empty password means "leave the existing one alone".
            'password' => [$editedUser ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'id_role' => ['required', Rule::exists('m_role', 'id_role')],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(RecordStatus::masterDataChoices()))],
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'nama lengkap',
            'email' => 'email',
            'password' => 'kata sandi',
            'id_role' => 'peran',
            'description' => 'keterangan',
            'status' => 'status',
        ];
    }
}
