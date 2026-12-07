<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceFunctionMap extends Model
{
    protected $fillable = ['model', 'function_code', 'on_value', 'off_value'];
}
