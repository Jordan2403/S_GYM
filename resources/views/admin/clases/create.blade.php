@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Registrar una nueva Clase</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Datos de la Clase y sus Sesiones</h3>
            </div>
            <div class="card-body">
                <form action="{{ url('/admin/clases/create') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Nombre de la Clase</label> <b>*</b>
                                <input type="text" name="tipo" value="{{ old('tipo') }}" class="form-control" required>
                                @error('tipo')
                                    <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5>Sesiones para esta clase</h5>
                    <div id="sesiones-container">
                        <div class="row sesion-group">
                            <div class="col-md-2">
                                <label>Instructor</label>
                                <input type="text" name="sesiones[0][instructor]" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label>Día</label>
                                <input type="text" name="sesiones[0][dia]" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label>Hora</label>
                                <input type="text" name="sesiones[0][hora]" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label>Ubicación</label>
                                <input type="text" name="sesiones[0][ubicacion]" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label>Plazas</label>
                                <input type="number" name="sesiones[0][plazas]" class="form-control" required min="1">
                            </div>
                        </div>
                    </div>
                    <br>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-sesion-btn">Agregar otra sesión</button>

                    <hr>
                    <div class="form-group">
                        <a href="{{ url('/admin/clases') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar Clase</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Script para clonar campos de sesión --}}
<script>
    let sesionIndex = 1;

    document.getElementById('add-sesion-btn').addEventListener('click', () => {
        const container = document.getElementById('sesiones-container');
        const clone = container.firstElementChild.cloneNode(true);

        // Reset valores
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
