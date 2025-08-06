@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Actualizar: {{$secretaria->name}} {{$secretaria->lastname}}</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Complete Data</h3>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/reception',$secretaria->id)}}" method="POST">
                    <!--Token de seguridad en laravel-->
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Nombres</label> <b>*</b>
                                    <input type="text" value="{{$secretaria->name}}" name="name" class="form-control" required>
                                    @error ('name')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Apellidos</label> <b>*</b>
                                    <input type="text" value="{{$secretaria->lastname}}" name="lastname" class="form-control" required>
                                    @error ('lastname')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Cedula</label> <b>*</b>
                                    <input type="text" value="{{$secretaria->ci}}" name="ci" class="form-control" required>
                                    @error ('ci')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Telefono</label> <b>*</b>
                                    <input type="text" value="{{$secretaria->phone}}" name="phone" class="form-control" required>
                                    @error ('phone')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Fecha de Nacimiento</label> <b>*</b>
                                    <input type="date" value="{{$secretaria->birthdate}}" name="birthdate" class="form-control" required>
                                    @error ('birthdate')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="">Dirección</label> <b>*</b>
                                    <input type="address" value="{{$secretaria->address}}" name="address" class="form-control" required>
                                    @error ('address')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Email</label> <b>*</b>
                                    <input type="email" value="{{$secretaria->user->email}}" name="email" class="form-control" required>
                                    @error ('email')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Password</label> <b>*</b>
                                    <input type="password" name="password" class="form-control">
                                    @error ('password')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Password Verify</label> <b>*</b>
                                    <input type="password" name="password_confirmation" class="form-control">
                                    @error ('password_confirmation')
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
                                    <button type="submit" class="btn btn-success">Actualizar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection