<?php

namespace App\Http\Controllers;

use App\Models\Members;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Helpers\AuditHelper;


class MembersController extends Controller
{
    public function index()
{
    $members = Members::whereHas('user', function($query) {
        $query->role('usuario');
    })->with('user')->paginate(10);

    return view('admin.members.index', compact('members'));
}

    public function create()
    {
        $users = User::role('usuario')->whereDoesntHave('member')->get();
        return view('admin.members.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'membership_type' => 'required|in:mensual,trimestral,anual',
            'status' => 'required|in:activo,suspendido'
        ]);

        Members::create($request->all());

        // 📝 Registrar acción en bitácora
        AuditHelper::log('members', 'crear', 'Se registró miembro con ID = ' . $member->id . ' para usuario ID = ' . $request->user_id);

        return redirect()->route('admin.members.index')
        ->with('message','Miembro registrado correctamente')
        ->with('icon','success');
    }

    public function edit($id){
        $member = Members::with('user')->findOrFail($id);
        $users = User::all();
        return view('admin.members.edit', compact('member', 'users'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'membership_type' => 'required|in:mensual,trimestral,anual',
            'status' => 'required|in:activo,suspendido'
        ]);
        $member = Members::findOrFail($id); 
        $member->update([
            'user_id' => $request->user_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'membership_type' => $request->membership_type,
            'status' => $request->status,
        ]);

        // 📝 Registrar acción en bitácora
        AuditHelper::log('members', 'actualizar', 'Se actualizó miembro con ID = ' . $id);

        return redirect()->route('admin.members.index')
        ->with('message','Miembro uctualizado correctamente')
        ->with('icon','success');
    }


    public function confirmDelete($id){
        $member = Members::findOrFail($id);
        return view('admin.members.delete', compact('member'));
    }

    public function destroy($id){
        $member = Members::findOrFail($id);
        $member->delete();

        // 📝 Registrar acción en bitácora
        AuditHelper::log('members', 'eliminar', 'Se eliminó miembro con ID = ' . $id);

        return redirect()->route('admin.members.index')
        ->with('message','Miembro eliminado correctamente')
        ->with('icon','success');
    }
}
