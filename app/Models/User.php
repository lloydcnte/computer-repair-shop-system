<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // The admin role is shown as "Manager" everywhere in the interface
    public static function labelFor(?string $role): string
    {
        return $role === 'admin' ? 'Manager' : ucfirst((string) $role);
    }

    // Public URL of the profile picture (null when none was uploaded)
    public function avatarUrl(): ?string
    {
        return $this->avatar ? asset('avatars/' . $this->avatar) : null;
    }

    public function roleLabel(): string
    {
        return static::labelFor($this->role);
    }

    // Active repairmen, for assigning repairs
    public static function repairmen()
    {
        return static::where('role', 'repairman')
            ->where('is_active', true)
            ->withCount(['repairs as active_jobs' => fn ($q) => $q->whereIn('status', ['Pending', 'In Progress'])])
            ->orderBy('active_jobs')
            ->orderBy('name')
            ->get();
    }

    // Repairs assigned to this user (when they are a repairman)
    public function repairs()
    {
        return $this->hasMany(Repair::class, 'repairman_id');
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
