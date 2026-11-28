<?php

namespace App\Http\Requests;

use App\Models\UnitBisnis;
use Illuminate\Foundation\Http\FormRequest;

class UnitBisnisRequest extends FormRequest
{
    public function authorize(): bool
    {
        $unitBisnis = $this->route('unitBisnis');

        return $this->user()?->can(
            $unitBisnis instanceof UnitBisnis ? 'update' : 'create',
            $unitBisnis instanceof UnitBisnis ? $unitBisnis : UnitBisnis::class,
        ) ?? false;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'nama_unit' => ['required', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_unit' => 'nama unit bisnis',
            'lokasi' => 'lokasi',
        ];
    }
}
