<?php

namespace App\Http\Requests;

use App\Models\Paket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaketRequest extends FormRequest
{
    public function authorize(): bool
    {
        $paket = $this->route('paket');

        return $this->user()?->can(
            $paket instanceof Paket ? 'update' : 'create',
            $paket instanceof Paket ? $paket : Paket::class,
        ) ?? false;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'jenis_layanan_id' => ['required', 'integer', Rule::exists('jenis_layanan', 'id')],
            'harga_dasar' => ['required', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'satuan' => ['required', Rule::in(['paket', 'menit', 'modul'])],
            'tipe' => ['required', Rule::in(['utama', 'tambahan'])],
            'deskripsi' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'jenis_layanan_id' => 'jenis layanan',
            'harga_dasar' => 'harga dasar',
            'satuan' => 'satuan',
            'tipe' => 'tipe paket',
            'deskripsi' => 'deskripsi',
            'is_active' => 'status aktif',
        ];
    }
}
