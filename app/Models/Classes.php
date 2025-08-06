<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $fillable = ['tipo'];

    public function sesiones()
    {
        return $this->hasMany(Sesion::class);
    }
    public function members(){
        return $this->belongsToMany(Members::class, 'member_class')->withTimestamps();
    }
}
