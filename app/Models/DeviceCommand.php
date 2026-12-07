<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceCommand extends Model
{
    protected $fillable = [
        'smart_device_id',
        'usage_session_id',
        'action',
        'status',
        'attempts',
        'request_payload',
        'response_payload',
        'error_message',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'smart_device_id' => 'integer',
            'usage_session_id' => 'integer',
            'attempts' => 'integer',
            'request_payload' => 'array',
            'response_payload' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function smartDevice(): BelongsTo
    {
        return $this->belongsTo(SmartDevice::class);
    }

    public function usageSession(): BelongsTo
    {
        return $this->belongsTo(UsageSession::class);
    }
}
