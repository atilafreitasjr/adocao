<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserLog;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(): View
    {
        $logs = UserLog::with('user')
            ->latest()
            ->take(1000)
            ->get();

        return view('admin.logs.index', compact('logs'));
    }
}
