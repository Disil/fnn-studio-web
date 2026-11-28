<?php

namespace App\Http\Requests;

use App\Models\JenisLayanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JenisLayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        $jenisLayanan = $this->route('jenisLayanan');

        return $this->user()?->can(
            $jenisLayanan instanceof JenisLayanan ? 'update' : 'create',
            $jenisLayanan instanceof JenisLayanan ? $jenisLayanan : JenisLayanan::class,
        ) ?? false;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'unit_id' => ['required', 'integer', Rule::exists('unit_bisnis', 'id')],
            'kode' => ['required', 'string', 'max:50', Rule::unique('jenis_layanan', 'kode')->ignore($this->route('jenisLayanan'))],
            'nama' => ['required', 'string', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'unit_id' => 'unit bisnis',
            'kode' => 'kode layanan',
            'nama' => 'nama layanan',
        ];
    }
}
