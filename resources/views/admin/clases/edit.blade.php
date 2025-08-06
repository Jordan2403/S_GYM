@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Editar Clase</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Modificar los datos de la Clase y sus Sesiones</h3>
            </div>
            <div class="card-body">
                <form action="{{ url('/admin/clases', $clase->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Nombre de la Clase</label> <b>*</b>
                                <input type="text" name="tipo" value="{{ old('tipo', $clase->tipo) }}" class="form-control" required>
                                @error('tipo')
                                    <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5>Sesiones de esta clase</h5>
                    <div id="sesiones-container">
                        @foreach ($clase->sesiones as $i => $sesion)
                        <div class="row sesion-group">
                            <div class="col-md-2">
                                <label>Instructor</label>
                                <input type="text" name="sesiones[{{ $i }}][instructor]" class="form-control" value="{{ old("sesiones.$i.instructor", $sesion->instructor) }}" required>
                            </div>
                            <div class="col-md-2">
                                <label>Día</label>
                                <input type="text" name="sesiones[{{ $i }}][dia]" class="form-control" value="{{ old("sesiones.$i.dia", $sesion->dia) }}" required>
                            </div>
                            <div class="col-md-2">
                                <label>Hora</label>
                                <input type="text" name="sesiones[{{ $i }}][hora]" class="form-control" value="{{ old("sesiones.$i.hora", $sesion->hora) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label>Ubicación</label>
                                <input type="text" name="sesiones[{{ $i }}][ubicacion]" class="form-control" value="{{ old("sesiones.$i.ubicacion", $sesion->ubicacion) }}" required>
                            </div>
                            <div class="col-md-2">
                                <label>Plazas</label>
                                <input type="number" name="sesiones[{{ $i }}][plazas]" class="form-control" value="{{ old("sesiones.$i.plazas", $sesion->plazas) }}" min="1" required>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <br>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-sesion-btn">Agregar otra sesión</button>

                    <hr>
                    <div class="form-group">
                        <a href="{{ url('/admin/clases') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Script para agregar más sesiones --}}
<script>
    let sesionIndex = {{ count($clase->sesiones) }};

    document.getElementById('add-sesion-btn').addEventListener('click', () => {
        const container = document.getElementById('sesiones-container');
        const clone = container.firstElementChild.cloneNode(true);

        // Limpiar los valores y ajustar los nombres
        [...clone.querySelectorAll('input')].forEach(input => {
            input.value = '';
            const name = input.getAttribute('name');
            const newName = name.replace(/\[\d+\]/, `[${sesionIndex}]`);
            input.setAttribute('name', newName);
        });

        container.appendChild(clone);
        sesionIndex++;
    });
</script>
@endsection
