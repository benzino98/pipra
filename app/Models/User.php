<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'designation',
        'department',
        'is_staff',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_staff' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function organisations(): BelongsToMany
    {
        return $this->belongsToMany(Organisation::class, 'organisation_users')
            ->withPivot('role', 'is_primary_contact')
            ->withTimestamps();
    }

    public function primaryOrganisation(): ?Organisation
    {
        return $this->organisations()->first();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function assignedApplications(): HasMany
    {
        return $this->hasMany(Application::class, 'assigned_to_user_id');
    }

    public function hasRole(string|array $roles): bool
    {
        $roleSlugs = is_array($roles) ? $roles : [$roles];
        return $this->roles->pluck('slug')->intersect($roleSlugs)->isNotEmpty();
    }

    public function hasPermission(string $permissionSlug): bool
    {
        foreach ($this->roles as $role) {
            if ($role->permissions->pluck('slug')->contains($permissionSlug)) {
                return true;
            }
        }
        return false;
    }

    public function isStaff(): bool
    {
        return $this->is_staff || $this->hasRole(['system_admin', 'intake_officer', 'technical_reviewer', 'inspection_officer', 'security_liaison', 'finance_officer', 'approving_director', 'ppp_officer', 'executive_viewer']);
    }

    public function isApplicant(): bool
    {
        return !$this->is_staff && ($this->hasRole(['applicant_admin', 'applicant_agent']) || $this->organisations()->exists());
    }
}
