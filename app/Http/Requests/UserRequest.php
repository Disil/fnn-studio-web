<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $managedUser = $this->route('user');

        return $this->user()?->can(
            $managedUser instanceof User ? 'update' : 'create',
            $managedUser instanceof User ? $managedUser : User::class,
        ) ?? false;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($this->route('user'))],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'password' => [$this->isMethod('POST') ? 'required' : 'sometimes', 'nullable', 'string', Password::defaults()],
            'role' => ['required', Rule::in(['owner', 'staff', 'freelancer', 'klien'])],
            'unit_id' => ['exclude_unless:role,staff', 'required', 'integer', Rule::exists('unit_bisnis', 'id')],
            'contact_id' => ['exclude_unless:role,klien', 'required', 'integer', Rule::exists('contact', 'id')],
            'keahlian' => ['exclude_unless:role,freelancer', 'nullable', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return [
            'username' => 'username',
            'email' => 'email',
            'password' => 'kata sandi',
            'role' => 'peran',
            'unit_id' => 'unit bisnis',
            'contact_id' => 'kontak klien',
            'keahlian' => 'keahlian',
        ];
    }
}
