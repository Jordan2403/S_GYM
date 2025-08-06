<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Helpers\AuditHelper;

class UserController extends Controller
{
    public function index()
    {
        // Mostrar solo los usuarios con rol 'admin'
        $usuarios = User::role('admin')->get();
        return view('admin.users.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:250',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);

        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request['password']);
        $usuario->save();

        $usuario->assignRole('admin');

        // 📝 Bitácora: crear usuario
        AuditHelper::log('users', 'crear', 'Se creó el usuario "' . $usuario->name . '" con ID = ' . $usuario->id);

        return redirect()->route('admin.users.index')
            ->with('message', 'Administrador registrado correctamente')
            ->with('icon', 'success');
    }

    public function show($id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.users.show', compact('usuario'));
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.users.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        $request->validate([
            'name' => 'required|max:250',
            'email' => 'required|max:250|unique:users,email,' . $usuario->id,
            'password' => 'nullable|max:250|confirmed',
        ]);

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request['password']);
        }
        $usuario->save();
        
         // 📝 Bitácora: actualizar usuario
        AuditHelper::log('users', 'actualizar', 'Se actualizó el usuario con ID = ' . $usuario->id);

        return redirect()->route('admin.users.index')
            ->with('message', 'Administrador actualizado correctamente')
            ->with('icon', 'success');
    }

    public function confirmDelete($id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.users.delete', compact('usuario'));
    }

    public function destroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuarioNombre = $usuario->name;
        $usuario->delete();

        // 📝 Bitácora: eliminar usuario
        AuditHelper::log('users', 'eliminar', 'Se eliminó el usuario "' . $usuarioNombre . '" con ID = ' . $id);

        return redirect()->route('admin.users.index')
            ->with('message', 'Administrador eliminado correctamente')
            ->with('icon', 'success');
    }
}
