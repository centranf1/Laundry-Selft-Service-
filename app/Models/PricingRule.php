<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingRule extends Model
{
    protected $fillable = [
        'machine_id',
        'category_id',
        'minimum_amount',
        'maximum_amount',
        'duration_minutes',
        'priority',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'machine_id' => 'integer',
            'category_id' => 'integer',
            'minimum_amount' => 'integer',
            'maximum_amount' => 'integer',
            'duration_minutes' => 'integer',
            'priority' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MachineCategory::class, 'category_id');
    }
}
