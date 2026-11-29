<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proyek extends Model
{
    protected $table = 'proyek';

    protected $fillable = [
        'kode_proyek',
        'klien_id',
        'paket_id',
        'assigned_user_id',
        'judul_proyek',
        'kuantitas',
        'total_harga',
        'maks_revisi',
        'status',
        'tenggat_waktu',
        'catatan_brief',
    ];

    protected function casts(): array
    {
        return [
            'kuantitas' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'maks_revisi' => 'integer',
            'tenggat_waktu' => 'date',
        ];
    }

    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class, 'klien_id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class, 'proyek_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'proyek_id');
    }

    public function revisi(): HasMany
    {
        return $this->hasMany(Revisi::class, 'proyek_id');
    }

    /**
     * Scope: batasi visibilitas proyek untuk freelancer hanya proyek yang ditugaskan padanya.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isFreelance()) {
            return $query->where('assigned_user_id', $user->id);
        }

        return $query;
    }

    public function isStudio(): bool
    {
        $unitName = $this->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '';

        return str_contains(strtolower($unitName), 'studio');
    }

    public function isInnovation(): bool
    {
        $unitName = $this->paket?->jenisLayanan?->unitBisnis?->nama_unit ?? '';

        return str_contains(strtolower($unitName), 'innovation');
    }

    public function totalLunas(): float
    {
        return (float) $this->pembayaran()
            ->where('status_pembayaran', 'lunas')
            ->sum('jumlah');
    }

    public function sisaTagihan(): float
    {
        return max(0.0, (float) $this->total_harga - $this->totalLunas());
    }
}
