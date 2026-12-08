<?php

namespace App\Models;

use App\Models\Concerns\HasAudit;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Traits\HasRoles;

/**
 * Klever admin users (/admin). Roles: super_admin, staff (PLAN decision #15).
 */
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasAudit, HasFactory, HasRoles, Notifiable;

    public const SYSTEM_EMAIL = 'system@klever.internal';

    protected $fillable = ['name', 'email', 'password', 'phone', 'timezone', 'is_active', 'last_login_at', 'last_login_ip'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin'
            && $this->is_active
            && $this->email !== self::SYSTEM_EMAIL
            && $this->roles->isNotEmpty(); // Super Admin or a role from System → Roles
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /** Seeded System user that owns changes made by scheduled jobs. */
    public static function systemId(): ?int
    {
        return Cache::rememberForever('user.system_id', fn () => static::withTrashed()->where('email', self::SYSTEM_EMAIL)->value('id'));
    }
}
