<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
    ];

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
