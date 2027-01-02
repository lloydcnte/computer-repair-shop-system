<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Repair extends Model
{
    protected $fillable = [
        'code',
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
        'parts_eta_end',
    ];

    // Every repair gets a random, unique 6-digit ID (never starts with 0)
    public static function newCode(): string
    {
        do {
            $code = (string) random_int(100000, 999999);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    protected static function booted(): void
    {
        static::creating(function (Repair $repair) {
            if (! $repair->code) {
                $repair->code = static::newCode();
            }
        });
    }

    protected $casts = [
        'picked_up_at' => 'datetime',
        'archived_at' => 'datetime',
        'parts_eta' => 'date',
        'parts_eta_end' => 'date',
    ];

    // "Jan 10, 2027" or "Jan 10 - 15, 2027" or "Jan 28 - Feb 2, 2027"
    public function partsEtaText(): ?string
    {
        $from = $this->parts_eta;
        $to = $this->parts_eta_end;

        if (! $from) {
            return null;
        }

        if (! $to || $to->isSameDay($from)) {
            return $from->format('M d, Y');
        }

        if ($from->year !== $to->year) {
            return $from->format('M d, Y') . ' - ' . $to->format('M d, Y');
        }

        if ($from->month !== $to->month) {
            return $from->format('M d') . ' - ' . $to->format('M d, Y');
        }

        return $from->format('M d') . ' - ' . $to->format('d, Y');
    }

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

    // True when the bill has been fully paid
    public function isPaid(): bool
    {
        $total = $this->services->sum('cost')
            + $this->parts->sum(fn ($p) => $p->quantity * $p->unit_price);
        $paid = $this->billing->amount_paid ?? 0;

        return $total > 0 && $paid >= $total;
    }

    // Completed repairs that still have an unpaid balance (ready for pickup, to pay).
    public static function awaitingPayment()
    {
        return static::with(['customer', 'services', 'parts', 'billing'])
            ->where('status', 'Completed')
            ->get()
            ->filter(function ($r) {
                $total = $r->services->sum('cost')
                    + $r->parts->sum(fn ($p) => $p->quantity * $p->unit_price);
                $paid = $r->billing->amount_paid ?? 0;
                $r->balance_due = $total - $paid;
                return $total > 0 && $paid < $total;
            })
            ->values();
    }
}
