<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid',
        'role_id',
        'name',
        'email',
        'phone',
        'avatar',
        'address',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->uuid)) {
                $user->uuid = (string) Str::ulid();
            }
        });
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function gorStaff(): HasMany
    {
        return $this->hasMany(GorStaff::class);
    }

    public function assignedGors(): BelongsToMany
    {
        return $this->belongsToMany(Gor::class, 'gor_staff')
            ->withPivot(['position', 'is_active'])
            ->wherePivot('is_active', true)
            ->withTimestamps();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roleName = $this->role?->name;
        if (! $roleName) {
            return false;
        }

        return in_array($roleName, (array) $roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(Role::SUPER_ADMIN);
    }

    public function isAdminGor(): bool
    {
        return $this->hasRole(Role::ADMIN_GOR);
    }

    public function isPetugas(): bool
    {
        return $this->hasRole(Role::PETUGAS);
    }

    public function isPelanggan(): bool
    {
        return $this->hasRole(Role::PELANGGAN);
    }

    public function assignedGorIds(): array
    {
        if ($this->isSuperAdmin()) {
            return Gor::pluck('id')->all();
        }

        return $this->assignedGors()->pluck('gor.id')->all();
    }

    public function dashboardRoute(): string
    {
        return match ($this->role?->name) {
            Role::SUPER_ADMIN => 'admin.dashboard',
            Role::ADMIN_GOR => 'admin-gor.dashboard',
            Role::PETUGAS => 'petugas.dashboard',
            default => 'pelanggan.dashboard',
        };
    }
}
