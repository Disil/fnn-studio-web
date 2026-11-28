<?php

namespace App\Http\Requests;

use App\Models\Contact;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        $contact = $this->route('contact');

        return $this->user()?->can(
            $contact instanceof Contact ? 'update' : 'create',
            $contact instanceof Contact ? $contact : Contact::class,
        ) ?? false;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'klien_id' => ['nullable', 'integer', Rule::exists('klien', 'id')],
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['nullable', 'string', 'max:50'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('contact', 'email')->ignore($this->route('contact'))],
        ];
    }

    public function attributes(): array
    {
        return [
            'klien_id' => 'klien',
            'nama' => 'nama kontak',
            'jabatan' => 'jabatan',
            'nomor_telepon' => 'nomor telepon',
            'email' => 'email',
        ];
    }
}
