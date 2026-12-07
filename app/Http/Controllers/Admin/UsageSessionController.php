<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UsageSession;

class UsageSessionController extends Controller
{
    public function index()
    {
        return view('admin.usage-sessions.index', [
            'sessions' => UsageSession::with(['machine', 'initialTransaction'])
                ->latest('id')
                ->paginate(30),
        ]);
    }
}
