@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Eliminar Clase</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-danger">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title">¿Estás seguro de que deseas eliminar esta clase?</h3>
            </div>
            <div class="card-body">
                <p><strong>Nombre de la clase:</strong> {{ $clase->tipo }}</p>

                <h5>Sesiones asociadas:</h5>
                <ul>
                    @foreach ($clase->sesiones as $sesion)
                        <li>
                            <strong>Día:</strong> {{ $sesion->dia }},
                            <strong>Hora:</strong> {{ $sesion->hora }},
                            <strong>Ubicación:</strong> {{ $sesion->ubicacion }}
                        </li>
                    @endforeach
                </ul>

                <form action="{{ url('/admin/clases/' . $clase->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta clase y todas sus sesiones?');">
                    @csrf
                    @method('DELETE')

                    <a href="{{ url('/admin/clases') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
