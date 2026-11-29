<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Klien extends Model
{
    protected $table = 'klien';

    protected $fillable = [
        'nama',
        'email',
        'nomor_telepon',
        'instagram',
        'lokasi',
        'catatan',
    ];

    public function proyek(): HasMany
    {
        return $this->hasMany(Proyek::class, 'klien_id');
    }
}
