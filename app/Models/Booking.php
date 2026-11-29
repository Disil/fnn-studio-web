<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'proyek_id',
        'tanggal_sesi',
        'jam_mulai',
        'jam_selesai',
        'lokasi_sesi',
        'status_kehadiran',
        'catatan_booking',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sesi' => 'date',
        ];
    }

    public function proyek(): BelongsTo
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }
}
