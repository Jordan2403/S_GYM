<?php

namespace App\Helpers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditHelper
{
    public static function log($table, $action, $description)
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
            'host_name' => gethostname(),
            'table_name' => $table,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
