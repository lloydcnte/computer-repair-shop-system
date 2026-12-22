<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountRequest extends Model
{
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'phone',
        'username',
        'email',
        'password',
        'status',
        'reject_reason',
        'reviewed_by',
        'reviewed_at',
        'user_id',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
