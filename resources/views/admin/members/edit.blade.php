@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Editar Miembro</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Modificar Datos del Miembro</h3>
            </div>
            <div class="card-body">
                <form action="{{ url('/admin/members/' . $member->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Usuario</label> <b>*</b>
                                <select name="user_id" class="form-control" required>
                                    <option value="">Seleccione un usuario</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id', $member->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fecha de Inicio</label> <b>*</b>
                                <input type="date" name="start_date" 
                                    value="{{ old('start_date', $member->start_date) }}" class="form-control" required>
                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fecha de Fin</label> <b>*</b>
                                <input type="date" name="end_date" 
                                    value="{{ old('end_date', $member->end_date) }}" class="form-control" required>
                                @error('end_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tipo de Membresía</label> <b>*</b>
                                <select name="membership_type" class="form-control" required>
                                    <option value="">Seleccione</option>
                                    <option value="mensual" {{ old('membership_type', $member->membership_type) == 'mensual' ? 'selected' : '' }}>Mensual</option>
                                    <option value="trimestral" {{ old('membership_type', $member->membership_type) == 'trimestral' ? 'selected' : '' }}>Trimestral</option>
                                    <option value="anual" {{ old('membership_type', $member->membership_type) == 'anual' ? 'selected' : '' }}>Anual</option>
                                </select>
                                @error('membership_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Estado</label> <b>*</b>
                                <select name="status" class="form-control" required>
                                    <option value="">Seleccione</option>
                                    <option value="activo" {{ old('status', $member->status) == 'activo' ? 'selected' : '' }}>Activo</option>
                                    <option value="suspendido" {{ old('status', $member->status) == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="form-group">
                        <a href="{{ url('/admin/members') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
