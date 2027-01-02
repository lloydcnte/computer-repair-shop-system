<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repair extends Model
{
    protected $fillable = [
        'customer_id',
        'repairman_id',
        'device_type',
        'brand',
        'model',
        'service_type',
        'problem_description',
        'status',
        'date_received',
        'picked_up_at',
        'archived_at',
        'parts_eta',
    ];

    protected $casts = [
        'picked_up_at' => 'datetime',
        'archived_at' => 'datetime',
        'parts_eta' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function repairman(): BelongsTo
    {
        return $this->belongsTo(User::class, 'repairman_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function parts()
    {
        return $this->hasMany(Part::class);
    }

    public function histories()
    {
        return $this->hasMany(RepairHistory::class)->latest()->latest('id');
    }

    /**
     * Change the status and record it in the repair history.
     */
    public function recordStatus(string $status, ?User $by = null, ?string $note = null): void
    {
        $from = $this->status;

        if ($status !== $from) {
            $this->update(['status' => $status]);
        }

        $this->histories()->create([
            'user_id' => $by?->id,
            'from_status' => $from,
            'to_status' => $status,
            'note' => $note,
        ]);
    }

    public function billing()
    {
        return $this->hasOne(Billing::class);
    }
}
