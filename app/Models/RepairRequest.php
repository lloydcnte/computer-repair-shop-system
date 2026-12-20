<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairRequest extends Model
{
    protected $fillable = [
        'customer_id',
        'device_type',
        'brand',
        'model',
        'service_type',
        'problem_description',
        'status',
        'reject_reason',
        'reviewed_by',
        'reviewed_at',
        'repair_id',
    ];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function repair(): BelongsTo
    {
        return $this->belongsTo(Repair::class);
    }
}
