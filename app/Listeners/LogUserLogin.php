<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class LogUserLogin
{
    public function handle(Login $event)
{
    try {
        DB::table('audit_logs')->insert([
            'user_id'     => $event->user->id,
            'username'    => $event->user->name,
            'login_time'  => now(),
            'ip_address'  => Request::ip(),
            'device_name' => gethostname(),
            'browser'     => Request::header('User-Agent'),
            'table_name'  => 'users',
            'action_type' => 'LOGIN',
            'description' => 'Inicio de sesión',
            'created_at'  => now(),
        ]);
    } catch (\Exception $e) {
        \Log::error('Error al insertar en audit_logs: ' . $e->getMessage());
    }
}
}
