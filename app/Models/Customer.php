<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'code',
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'archived_at',
    ];

    protected $casts = [
        'archived_at' => 'datetime',
    ];

    // Every customer gets a random, unique 6-digit ID (never starts with 0)
    public static function newCode(): string
    {
        do {
            $code = (string) random_int(100000, 999999);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    protected static function booted(): void
    {
        static::creating(function (Customer $customer) {
            if (! $customer->code) {
                $customer->code = static::newCode();
            }
        });
    }

    public function repairs()
    {
        return $this->hasMany(Repair::class);
    }

    /**
     * Delete the customer together with everything that belongs to them:
     * repairs (and their parts, services, billing, history), repair requests,
     * sign-up requests and the customer's login account.
     */
    public function purge(): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () {
            \App\Models\RepairRequest::where('customer_id', $this->id)->delete();

            $this->repairs()->each(fn ($repair) => $repair->delete());

            if ($this->email) {
                $email = strtolower($this->email);

                \App\Models\AccountRequest::whereRaw('LOWER(email) = ?', [$email])->delete();
                \App\Models\User::where('role', 'customer')->whereRaw('LOWER(email) = ?', [$email])->delete();
            }

            $this->delete();
        });
    }
}
