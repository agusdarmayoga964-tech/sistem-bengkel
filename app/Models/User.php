<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'is_active'])]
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

    public function workOrdersAsMechanic(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'mechanic_id');
    }

        public function createdWorkOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'created_by');
    }

        public function receivedWorkOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'received_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

        public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

        public function isMekanik(): bool
    {
        return $this->role === 'mekanik';
    }
    protected function casts(): array
    {
        return [
            'is_active' =>'boolean',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
