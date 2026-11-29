<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revisi extends Model
{
    protected $table = 'revisi';

    protected $fillable = [
        'proyek_id',
        'revisi_ke',
        'tautan_preview',
        'catatan_klien',
        'status_revisi',
        'submitted_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'revisi_ke' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public function proyek(): BelongsTo
    {
        return $this->belongsTo(Proyek::class, 'proyek_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
