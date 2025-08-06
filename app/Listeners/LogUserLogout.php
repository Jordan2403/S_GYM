<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\DB;

class LogUserLogout
{
    public function handle(Logout $event)
    {
        DB::table('audit_logs')
            ->where('user_id', $event->user->id)
            ->whereNull('logout_time')
            ->orderByDesc('id')
            ->limit(1)
            ->update(['logout_time' => now()]);
    }
}
