<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'emp_id',
        'full_name',
        'address',
        'phone',
        'email',
        'username',
        'password',
        'photo',
        'factory_id',
        'location_id',
        'department_id',
        'designation_id',
        'is_active',

        // CHAT MODULE FIELDS
        'status',            // online, offline, busy, dnd
        'custom_status',     // text status
        'last_seen',         // last online timestamp
        'chat_theme',        // light, dark, custom
        'last_activity_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
        'last_seen_at'     => 'datetime',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'last_seen'         => 'datetime',
        ];
    }

    /**
     * Relationships
     */
    public function factoryRelation()
    {
        return $this->belongsTo(\App\Models\System\Factory::class, 'factory_id');
    }

    // Backward compatibility: keep $user->factory property working while avoiding method name collision with HasFactory
    public function getFactoryAttribute()
    {
        return $this->factoryRelation()->getResults();
    }

    public function location()
    {
        return $this->belongsTo(\App\Models\System\Location::class, 'factory_id');
    }

    public function department()
    {
        return $this->belongsTo(\App\Models\System\Department::class, 'department_id', 'id');
    }

    public function designation()
    {
        return $this->belongsTo(\App\Models\System\Designation::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($role)
    {
        // Super Admin bypass - has all roles
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (is_string($role)) {
            return $this->roles->contains('name', $role);
        }

        if (is_array($role)) {
            return $this->roles->whereIn('name', $role)->count() > 0;
        }

        return collect($role)
            ->intersect($this->roles->pluck('name'))
            ->count() > 0;
    }

    /**
     * Check if user is Super Admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->id == 1 || $this->roles->contains('name', 'Super Admin');
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission($permission)
    {
        // Super Admin has all permissions
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->roles->flatMap->permissions->contains('name', $permission);
    }

    /**
     * Accessor for name
     */
    public function getNameAttribute()
    {
        return $this->full_name;
    }

    /**
     * User Avatar URL
     */
    public function getPhotoUrlAttribute(): string
    {
        if (!empty($this->photo)) {
            return asset('storage/' . ltrim($this->photo, '/'));
        }

        return asset('images/users/user-2.jpg');
    }


    /**
     * Last Seen (human readable)
     */
    public function getLastSeenForHumansAttribute()
    {
        return $this->last_seen ? $this->last_seen->diffForHumans() : 'N/A';
    }

    public function getIsOnlineAttribute(): bool
    {
        static $onlineThreshold = null;

        if ($onlineThreshold === null) {
            $onlineThreshold = now()->subMinutes(5);
        }

        return $this->last_activity_at !== null
            && $this->last_activity_at->gt($onlineThreshold);
    }

    /**
     * Get daily works for this user
     */
    public function dailyWorks()
    {
        return $this->hasMany(\App\Models\DailyWork\DailyWork::class);
    }
}
