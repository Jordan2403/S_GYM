<?php

namespace App\Http\Controllers;

use App\Models\Reception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Helpers\AuditHelper;

class ReceptionController extends Controller
{
   public function index(){
        $secretarias = Reception::whereHas('user.roles', function($query) {
            $query->where('name', 'entrenador');
        })->with('user')->get();

        return view('admin.reception.index', compact('secretarias'));
    }

    public function create()
    {
        return view('admin.reception.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'lastname' => 'required',
            'ci' => 'required|unique:receptions,ci',
            'phone' => 'required',
            'birthdate' => 'required',
            'address' => 'required',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);

        $usuario = new User();
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request['password']);
        $usuario->save();

        // ✅ Asignar rol de entrenador
        $usuario->assignRole('entrenador');

        $secretaria = new Reception();
        $secretaria->user_id = $usuario->id;
        $secretaria->name = $request->name;
        $secretaria->lastname = $request->lastname;
        $secretaria->ci = $request->ci;
        $secretaria->phone = $request->phone;
        $secretaria->birthdate = $request->birthdate;
        $secretaria->address = $request->address;
        $secretaria->save();
        // 📝 Bitácora: crear entrenador
        AuditHelper::log('receptions', 'crear', 'Se registró entrenador "' . $secretaria->name . ' ' . $secretaria->lastname . '" con ID = ' . $secretaria->id);

        return redirect()->route('admin.reception.index')
            ->with('message', 'Entrenador registrado correctamente')
            ->with('icon', 'success');
    }

    public function show($id)
    {
        $secretaria = Reception::with('user')->findOrFail($id);
        return view('admin.reception.show', compact('secretaria'));
    }

    public function edit($id)
    {
        $secretaria = Reception::with('user')->findOrFail($id);
        return view('admin.reception.edit', compact('secretaria'));
    }

    public function update(Request $request, $id)
    {
        $secretaria = Reception::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'lastname' => 'required',
            'ci' => 'required|unique:receptions,ci,' . $secretaria->id,
            'phone' => 'required',
            'birthdate' => 'required',
            'address' => 'required',
            'email' => 'required|max:250|unique:users,email,' . $secretaria->user->id,
            'password' => 'nullable|max:250|confirmed',
        ]);

        $secretaria->name = $request->name;
        $secretaria->lastname = $request->lastname;
        $secretaria->ci = $request->ci;
        $secretaria->phone = $request->phone;
        $secretaria->birthdate = $request->birthdate;
        $secretaria->address = $request->address;
        $secretaria->save();

        $usuario = User::find($secretaria->user->id);
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request['password']);
        }
        $usuario->save();

        // 📝 Bitácora: actualizar entrenador
        AuditHelper::log('receptions', 'actualizar', 'Se actualizó entrenador con ID = ' . $secretaria->id);

        return redirect()->route('admin.reception.index')
            ->with('message', 'Entrenador actualizado correctamente')
            ->with('icon', 'success');
    }

    public function confirmDelete($id)
    {
        $secretaria = Reception::with('user')->findOrFail($id);
        return view('admin.reception.delete', compact('secretaria'));
    }

    public function destroy($id)
    {
        $secretaria = Reception::find($id);
        $nombre = $secretaria->name . ' ' . $secretaria->lastname;
        $user = $secretaria->user;

        $user->delete();
        $secretaria->delete();

        // 📝 Bitácora: eliminar entrenador
        AuditHelper::log('receptions', 'eliminar', 'Se eliminó entrenador "' . $nombre . '" con ID = ' . $id);


        $user->delete();
        $secretaria->delete();

        return redirect()->route('admin.reception.index')
            ->with('message', 'Entrenador eliminado correctamente')
            ->with('icon', 'success');
    }
}
