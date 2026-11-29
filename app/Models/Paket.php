<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'jenis_layanan_id',
        'harga_dasar',
        'satuan',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga_dasar' => 'decimal:2',
        ];
    }

    public function jenisLayanan(): BelongsTo
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }

    public function proyek(): HasMany
    {
        return $this->hasMany(Proyek::class, 'paket_id');
    }
}
