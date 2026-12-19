<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Part extends Model
{
    protected $fillable = [
        'repair_id',
        'added_by',
        'part_name',
        'brand',
        'description',
        'quantity',
        'unit_price',
    ];

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function repair(): BelongsTo
    {
        return $this->belongsTo(Repair::class);
    }
}
