<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UsageSession extends Model
{
    protected $fillable = [
        'machine_id',
        'initial_transaction_id',
        'started_at',
        'ends_at',
        'ended_at',
        'status',
        'version',
        'duration_minutes',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ends_at' => 'datetime',
            'ended_at' => 'datetime',
            'version' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function initialTransaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'initial_transaction_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function deviceCommands(): HasMany
    {
        return $this->hasMany(DeviceCommand::class);
    }
}
