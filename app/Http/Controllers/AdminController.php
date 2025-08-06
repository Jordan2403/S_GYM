<?php

namespace App\Http\Controllers;

use App\Models\Reception;
use App\Models\Classes;
use App\Models\Members;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
//crearemos una funcion que retorne una vista, sera nuestra funcion principal
    public function index(){
        $total_user = User::role('admin')->count();
        $total_reception = Reception::whereHas('user.roles', function($query) {
            $query->where('name', 'entrenador');
            })->count();
        $total_clase = Classes::count();
        $total_members = Members::count();
         $total_audit = AuditLog::count();
        
        //ingresamos a la carpeta view para ingresar a la carpeta admin y al archivo
        //de esta forma retornaremos esta vista del controlador que hemos creado
        return view('admin.index',compact(
            'total_user',
            'total_reception',
            'total_clase',
            'total_members',
            'total_audit'
        ));
    }
}
