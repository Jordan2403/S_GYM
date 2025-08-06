<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogsController extends Controller
{
    public function index(){
       $sessionLogs = AuditLog::with('user')
        ->whereNotNull('login_at')
        ->orderByDesc('login_at')
        ->get();

    $actionLogs = AuditLog::with('user')
        ->whereNotNull('action')
        ->orderByDesc('created_at')
        ->get();

    return view('admin.audit_logs.index', compact('sessionLogs', 'actionLogs'));
    }
}
