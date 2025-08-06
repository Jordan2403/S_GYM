@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Empleado: {{$secretaria->name}} {{$secretaria->lastname}}</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Recorded Data</h3>
                </div>
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Nombres:</label>
                                    <input type="text" value="{{$secretaria->name}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Apellidos:</label>
                                    <input type="text" value="{{$secretaria->lastname}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Cedula:</label>
                                    <input type="text" value="{{$secretaria->ci}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Telefono:</label>
                                    <input type="text" value="{{$secretaria->phone}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Fecha de Nacimiento:</label>
                                    <input type="text" value="{{$secretaria->birthdate}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Dirección:</label>
                                    <input type="text" value="{{$secretaria->address}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Email:</label>
                                    <input type="text" value="{{$secretaria->user->email}}" name="name" class="form-control" disabled>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('admin/reception')}}" class="btn btn-secondary">Volver</a>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
@endsection