<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Active repairmen, for assigning repairs
    public static function repairmen()
    {
        return static::where('role', 'repairman')->where('is_active', true)->orderBy('name')->get();
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    // Page this user lands on after logging in
    public function homePath(): string
    {
        return match ($this->role) {
            'customer' => '/my-repairs',
            'repairman' => '/repairman',
            'admin' => '/admin/users',
            default => '/dashboard',
        };
    }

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
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
