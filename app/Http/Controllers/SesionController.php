<?php

namespace App\Http\Controllers;

use App\Models\Sesion;
use App\Models\Members;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class SesionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('client.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function vista()
    {
        $user = Auth::user();

    // Buscar la membresía más reciente del usuario (o actual)
        $member = Members::where('user_id', $user->id)->latest('start_date')->first();
        return view('client.membresia.index', compact('member', 'user')); // La ruta Blade que creaste
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Sesion $sesion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sesion $sesion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sesion $sesion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sesion $sesion)
    {
        //
    }
}
