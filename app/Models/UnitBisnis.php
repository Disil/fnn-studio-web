<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitBisnis extends Model
{
    public $timestamps = false;

    protected $table = 'unit_bisnis';

    protected $fillable = [
        'nama_unit',
        'lokasi',
    ];

    public function jenisLayanan(): HasMany
    {
        return $this->hasMany(JenisLayanan::class, 'unit_id');
    }
}
