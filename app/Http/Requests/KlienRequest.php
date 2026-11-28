<?php

namespace App\Http\Requests;

use App\Models\Klien;
use Illuminate\Foundation\Http\FormRequest;

class KlienRequest extends FormRequest
{
    public function authorize(): bool
    {
        $klien = $this->route('klien');

        return $this->user()?->can(
            $klien instanceof Klien ? 'update' : 'create',
            $klien instanceof Klien ? $klien : Klien::class,
        ) ?? false;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'nama_perusahaan' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_perusahaan' => 'nama perusahaan',
            'alamat' => 'alamat',
        ];
    }
}
