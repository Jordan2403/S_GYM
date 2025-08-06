<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sesion extends Model
{
    use HasFactory;

    protected $table = 'sesiones';
    protected $fillable = ['classes_id', 'instructor', 'dia', 'hora', 'ubicacion', 'plazas'];

 public function clase()
{
    return $this->belongsTo(Classes::class, 'classes_id');
}

public function inscripciones()
{
    return $this->hasMany(Inscripcion::class);
}

public function usuarios()
{
    return $this->belongsToMany(User::class, 'inscripciones');
}
}
