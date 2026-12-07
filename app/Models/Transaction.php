<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'machine_id',
        'usage_session_id',
        'pricing_rule_id',
        'external_id',
        'provider',
        'amount',
        'duration_minutes',
        'purpose',
        'status',
        'qr_string',
        'qr_url',
        'expires_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'machine_id' => 'integer',
            'usage_session_id' => 'integer',
            'pricing_rule_id' => 'integer',
            'amount' => 'integer',
            'duration_minutes' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function paymentEvents(): HasMany
    {
        return $this->hasMany(PaymentEvent::class);
    }

    public function usageSession(): BelongsTo
    {
        return $this->belongsTo(UsageSession::class);
    }
}
