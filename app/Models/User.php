<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    /**
     * Get the role that this user belongs to.
     *
     * @return BelongsTo<Role, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Check if user has a specific role.
     *
     * @param int|array<int> $roles
     * @return bool
     */
    public function hasRole(int|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role_id, $roles, true);
        }
        return $this->role_id === $roles;
    }

    /**
     * Check if user is Admin.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role_id === Role::ADMIN;
    }

    /**
     * Check if user is Front Office.
     *
     * @return bool
     */
    public function isFO(): bool
    {
        return $this->role_id === Role::FRONT_OFFICE;
    }

    /**
     * Check if user is Housekeeping.
     *
     * @return bool
     */
    public function isHK(): bool
    {
        return $this->role_id === Role::HOUSEKEEPING;
    }

    /**
     * Check if user is Food & Beverage.
     *
     * @return bool
     */
    public function isFB(): bool
    {
        return $this->role_id === Role::FOOD_BEVERAGE;
    }
}
