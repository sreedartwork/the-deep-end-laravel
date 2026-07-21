<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'fname',
        'lname',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Roles assigned to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

        /**
     * Determine whether the user has a specific role.
     */
    public function hasRole(string $roleTitle): bool
    {
        return $this->roles()
            ->where('title', $roleTitle)
            ->exists();
    }

    /**
     * Determine whether the user has any of the supplied roles.
     */
    public function hasAnyRole(array $roleTitles): bool
    {
        return $this->roles()
            ->whereIn('title', $roleTitles)
            ->exists();
    }

    /**
     * Determine whether the user is the restaurant owner.
     */
    public function isOwner(): bool
    {
        return $this->hasRole('Owner');
    }

    /**
     * Determine whether the user is an owner or manager.
     */
    public function canManageRestaurant(): bool
    {
        return $this->hasAnyRole([
            'Owner',
            'Manager',
        ]);
    }
}