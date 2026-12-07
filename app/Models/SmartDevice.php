<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmartDevice extends Model
{
    protected $fillable = [
        'smart_connection_id',
        'machine_id',
        'device_id',
        'model',
        'connectivity_status',
        'power_status',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return ['last_seen_at' => 'datetime'];
    }

    public function connection(): BelongsTo
    {
        return $this->belongsTo(SmartConnection::class, 'smart_connection_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function commands(): HasMany
    {
        return $this->hasMany(DeviceCommand::class);
    }
}
