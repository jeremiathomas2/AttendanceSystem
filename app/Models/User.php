<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'is_active',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'two_factor_recovery_codes' => 'array',
        ];
    }

    /**
     * Role constants
     */
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';
    const ROLE_MANAGER = 'manager';
    const ROLE_SUPERVISOR = 'supervisor';
    const ROLE_USER = 'user';

    /**
     * Get all available roles
     */
    public static function getRoles(): array
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_SUPERVISOR => 'Supervisor',
            self::ROLE_USER => 'User',
        ];
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Check if user is admin (admin or super admin)
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN]);
    }

    /**
     * Check if user is manager or higher
     */
    public function isManager(): bool
    {
        return in_array($this->role, [self::ROLE_MANAGER, self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN]);
    }

    /**
     * Check if user has two-factor authentication enabled
     */
    public function hasTwoFactorAuth(): bool
    {
        return !is_null($this->two_factor_secret) && !is_null($this->two_factor_confirmed_at);
    }

    /**
     * Get user permissions based on role
     */
    public function getPermissions(): array
    {
        return match($this->role) {
            self::ROLE_SUPER_ADMIN => ['*'], // All permissions
            self::ROLE_ADMIN => [
                'users.view', 'users.create', 'users.edit', 'users.delete',
                'employees.view', 'employees.create', 'employees.edit', 'employees.delete',
                'devices.view', 'devices.create', 'devices.edit', 'devices.delete',
                'attendances.view', 'attendances.create', 'attendances.edit', 'attendances.delete',
                'reports.view', 'reports.create', 'reports.export',
                'settings.view', 'settings.edit',
            ],
            self::ROLE_MANAGER => [
                'employees.view', 'employees.create', 'employees.edit',
                'devices.view', 'devices.create', 'devices.edit',
                'attendances.view', 'attendances.create', 'attendances.edit',
                'reports.view', 'reports.export',
            ],
            self::ROLE_SUPERVISOR => [
                'employees.view', 'employees.edit',
                'attendances.view', 'attendances.create',
                'reports.view',
            ],
            self::ROLE_USER => [
                'attendances.view', 'attendances.create',
                'reports.view',
            ],
            default => [],
        };
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission(string $permission): bool
    {
        $permissions = $this->getPermissions();
        
        // Super admin has all permissions
        if (in_array('*', $permissions)) {
            return true;
        }
        
        return in_array($permission, $permissions);
    }
}
