<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Machine extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'qr_token',
        'status',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (Machine $machine) {
            if (! $machine->qr_token) {
                do {
                    $token = Str::random(32);
                } while (static::where('qr_token', $token)->exists());
                $machine->qr_token = $token;
            }
        });
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MachineCategory::class, 'category_id');
    }

    public function smartDevice(): HasOne
    {
        return $this->hasOne(SmartDevice::class);
    }
}
