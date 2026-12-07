<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceFunctionMap;
use Illuminate\Http\Request;

class DeviceFunctionMapController extends Controller
{
    public function index()
    {
        return view('admin.device-function-maps.index', [
            'maps' => DeviceFunctionMap::orderBy('model')->orderBy('function_code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'model' => ['required', 'string', 'max:255'],
            'function_code' => ['required', 'string', 'max:255'],
            'on_value' => ['required', 'string', 'max:128'],
            'off_value' => ['required', 'string', 'max:128'],
        ]);

        DeviceFunctionMap::updateOrCreate(
            ['model' => $validated['model'], 'function_code' => $validated['function_code']],
            $validated
        );

        return to_route('admin.device-function-maps.index')->with('status', 'Pemetaan fungsi disimpan.');
    }
}
