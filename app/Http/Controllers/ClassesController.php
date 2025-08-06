<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classes;
use App\Models\Sesion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Helpers\AuditHelper;

class ClassesController extends Controller
{

    public function obtener(){
        $clases = Classes::with('sesiones')->get(); // Asegúrate de que la relación esté definida
        return view('admin.clases.index', compact('clases'));
    }
    public function index(){
        $clases = Classes::with('sesiones')->get();

        $userId = auth()->id();

        $sesiones = Sesion::whereIn('id', function ($query) use ($userId) {
            $query->select('sesion_id')
                ->from('inscripciones')
                ->where('user_id', $userId);
        })->with('clase')->get();

        return view('client.clases.index', compact('clases', 'sesiones'));

    }

    public function inscribirse(Request $request){
        $user = auth()->user();
        $sesion = Sesion::with('clase.sesiones')->find($request->sesion_id);

        if (!$sesion) {
            return response()->json(['status' => 'error', 'message' => 'Sesión no encontrada']);
        }

        if ($sesion->plazas <= 0) {
            return response()->json(['status' => 'error', 'message' => 'No hay plazas disponibles']);
        }

        // IDs de todas las sesiones de la misma clase
        $sesionesDeLaClase = $sesion->clase->sesiones->pluck('id');

        // Verificar si usuario ya está inscrito en cualquier sesión de esta clase
        $yaInscrito = DB::table('inscripciones')
            ->where('user_id', $user->id)
            ->whereIn('sesion_id', $sesionesDeLaClase)
            ->exists();

        if ($yaInscrito) {
            return response()->json(['status' => 'error', 'message' => 'Ya estás inscrito en una sesión de esta clase']);
        }

        
        DB::table('inscripciones')->insert([
            'user_id' => $user->id,
            'sesion_id' => $sesion->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        $sesion->decrement('plazas');
        // 📝 Bitácora: inscripción
        AuditHelper::log('inscripciones', 'crear'. $user->name . ' se inscribió en la sesión ID = ' . $sesion->id . ' de la clase "' . $sesion->clase->tipo . '"');
        
        return response()->json([
            'status' => 'ok',
            'message' => 'Inscripción exitosa',
            'clase' => [
                'tipo' => $sesion->clase->tipo,
                'dia' => $sesion->dia,
                'hora' => $sesion->hora,
                'ubicacion' => $sesion->ubicacion
            ]
        ]);
    }

    public function cancelar(Request $request){
        $user = auth()->user();
        $sesion = Sesion::find($request->sesion_id);

        if (!$sesion) {
            return response()->json(['status' => 'error', 'message' => 'Sesión no encontrada']);
        }

        // Verificar si estaba inscrito antes de eliminar
        $inscrito = DB::table('inscripciones')
            ->where('user_id', $user->id)
            ->where('sesion_id', $sesion->id)
            ->exists();

        if (!$inscrito) {
            return response()->json(['status' => 'error', 'message' => 'No estás inscrito en esta clase']);
        }

        // Eliminar inscripción y liberar plaza
        DB::table('inscripciones')
            ->where('user_id', $user->id)
            ->where('sesion_id', $sesion->id)
            ->delete();

        $sesion->increment('plazas');
        // 📝 Bitácora: cancelación
        AuditHelper::log('inscripciones', 'eliminar', 'Usuario ' . $user->name . ' canceló inscripción en la sesión ID = ' . $sesion->id . ' de la clase "' . $sesion->clase->tipo . '"');

        return response()->json(['status' => 'ok', 'message' => 'Inscripción cancelada']);
    }

    public function create(){
        return view('admin.clases.create');
    }

    public function store(Request $request){
        $request->validate([
            'tipo' => 'required|string|max:255',
            'sesiones.*.instructor' => 'required|string',
            'sesiones.*.dia' => 'required|string',
            'sesiones.*.hora' => 'required|string',
            'sesiones.*.ubicacion' => 'required|string',
            'sesiones.*.plazas' => 'required|integer|min:1',
        ]);

        // Crear clase
        $clase = Classes::create(['tipo' => $request->tipo]);

        // Guardar cada sesión
        foreach ($request->sesiones as $sesion) {
            $clase->sesiones()->create([
                'instructor' => $sesion['instructor'],
                'dia' => $sesion['dia'],
                'hora' => $sesion['hora'],
                'ubicacion' => $sesion['ubicacion'],
                'plazas' => $sesion['plazas'],
            ]);
        }

        // 📝 Bitácora: crear clase
        AuditHelper::log('classes', 'crear', 'Se creó la clase "' . $clase->tipo . '" con ID = ' . $clase->id);

        return redirect()->route('admin.clases.index')
        ->with('message', 'Clases y sesiones registradas correctamente')
        ->with('icon','success');;
    }

    public function edit($id)
    {
        $clase = Classes::with('sesiones')->findOrFail($id);
        return view('admin.clases.edit', compact('clase'));
    }

    // Guardar los cambios
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo' => 'required|string|max:255',
            'sesiones.*.instructor' => 'required|string|max:255',
            'sesiones.*.dia' => 'required|string|max:255',
            'sesiones.*.hora' => 'required|string|max:255',
            'sesiones.*.ubicacion' => 'required|string|max:255',
            'sesiones.*.plazas' => 'required|integer|min:1',
        ]);

        $clase = Classes::findOrFail($id);
        $clase->tipo = $request->input('tipo');
        $clase->save();

        // Borrar sesiones anteriores (o actualizarlas si prefieres)
        $clase->sesiones()->delete();
        
        // 📝 Bitácora: actualizar clase
        AuditHelper::log('classes', 'actualizar', 'Se actualizó la clase "' . $clase->tipo . '" con ID = ' . $id);

        // Crear las nuevas sesiones
        foreach ($request->input('sesiones') as $sesionData) {
            $clase->sesiones()->create($sesionData);
        }

        return redirect('/admin/clases')
        ->with('message', 'Clase actualizada correctamente')
        ->with('icon','success');
    }
    
    public function confirmDelete($id){
        $clase = Classes::findorfail($id);
        return view('admin.clases.delete', compact('clase'));
    }
    public function destroy($id){
        $clase = Classes::findOrFail($id);

        // Opcional: eliminar sesiones relacionadas si tienes relación en cascada
        $clase->delete();

        // 📝 Bitácora: eliminar clase
        AuditHelper::log('classes', 'eliminar', 'Se eliminó la clase "' . $nombre . '" con ID = ' . $id);

        return redirect('/admin/clases')
        ->with('message', 'Clase eliminada correctamente.')
        ->with('icon','success');
    }

}


