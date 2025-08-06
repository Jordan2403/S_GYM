@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Actualizar: {{$usuario->name}}</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6 ">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Complete Data</h3>
                </div>
                <div class="card-body">
                    <form action="{{url('/admin/users',$usuario->id)}}" method="POST">
                    <!--Token de seguridad en laravel-->
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Nombre</label> <b>*</b>
                                    <input type="text" value="{{$usuario->name}}" name="name" class="form-control" required>
                                    @error ('name')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Email</label> <b>*</b>
                                    <input type="email" value="{{$usuario->email}}" name="email" class="form-control" required>
                                    @error ('email')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Password</label>
                                    <input type="password" name="password" class="form-control">
                                    @error ('password')
                                    <small style="color:red">{{$message}}</small>   
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Password Verify</label>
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
                                    <a href="{{url('admin/users')}}" class="btn btn-secondary">Cancelar</a>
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