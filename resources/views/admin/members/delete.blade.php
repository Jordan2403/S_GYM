@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Eliminar Miembro</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Estas seguro de que quieres eliminar este Miembro</h3>
            </div>
            <div class="card-body">
                <form action="{{ url('/admin/members/' . $member->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Usuario</label>
                                <input type="text" class="form-control" value="{{ $member->user->name }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fecha de Inicio</label>
                                <input type="date" class="form-control" value="{{ $member->start_date }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fecha de Fin</label>
                                <input type="date" class="form-control" value="{{ $member->end_date }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tipo de Membresía</label>
                                <input type="text" class="form-control" value="{{ ucfirst($member->membership_type) }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Estado</label>
                                <input type="text" class="form-control" value="{{ ucfirst($member->status) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="form-group">
                        <a href="{{ url('/admin/members') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
