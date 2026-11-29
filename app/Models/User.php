<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'password',
        'role',
        'email',
        'keahlian',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function assignedProjects(): HasMany
    {
        return $this->hasMany(Proyek::class, 'assigned_user_id');
    }

    public function submittedRevisions(): HasMany
    {
        return $this->hasMany(Revisi::class, 'submitted_by');
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isFreelance(): bool
    {
        return $this->role === 'freelance';
    }

    /**
     * Scope: freelancers yang aktif dan tidak sedang memegang proyek aktif (in_progress/revisi).
     */
    public function scopeAvailableFreelancers(Builder $query): Builder
    {
        return $query
            ->where('role', 'freelance')
            ->where('is_active', true)
            ->whereDoesntHave('assignedProjects', function (Builder $q) {
                $q->whereIn('status', ['in_progress', 'revisi']);
            });
    }

    /**
     * Scope: kru aktif (freelance/staff) yang tidak sedang memegang proyek aktif (in_progress/revisi).
     */
    public function scopeAvailableForAssignment(Builder $query): Builder
    {
        return $query
            ->whereIn('role', ['freelance', 'staff'])
            ->where('is_active', true)
            ->whereDoesntHave('assignedProjects', function (Builder $q) {
                $q->whereIn('status', ['in_progress', 'revisi']);
            });
    }
}
