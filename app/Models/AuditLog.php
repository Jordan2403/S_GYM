<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'login_at', 'logout_at', 'ip_address',
        'user_agent', 'host_name', 'table_name', 'action', 'description'
    ];


    public function user(){
        return $this->belongsTo(User::class);
    }
}
