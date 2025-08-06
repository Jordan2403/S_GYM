@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Empleado: {{$secretaria->name}} {{$secretaria->lastname}}</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">Estas seguro de que quieres eliminar este empleado?</h3>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/reception',$secretaria->id)}}" method="POST">
                        <!--Token de seguridad en laravel-->
                        @csrf
                        @method('DELETE')
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Nombres</label>
                                    <input type="text" value="{{$secretaria->name}}" name="name" class="form-control" disabled>
                                    @error ('name')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Apellidos</label>
                                    <input type="text" value="{{$secretaria->lastname}}" name="lastname" class="form-control" disabled>
                                    @error ('lastname')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Cedula</label>
                                    <input type="text" value="{{$secretaria->ci}}" name="ci" class="form-control" disabled>
                                    @error ('ci')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Telefono</label>
                                    <input type="text" value="{{$secretaria->phone}}" name="phone" class="form-control" disabled>
                                    @error ('phone')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Fecha de Nacimiento</label>
                                    <input type="date" value="{{$secretaria->birthdate}}" name="birthdate" class="form-control" disabled>
                                    @error ('birthdate')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="">Dirección</label>
                                    <input type="address" value="{{$secretaria->address}}" name="address" class="form-control" disabled>
                                    @error ('address')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="email" value="{{$secretaria->user->email}}" name="email" class="form-control" disabled>
                                    @error ('email')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('admin/reception')}}" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection