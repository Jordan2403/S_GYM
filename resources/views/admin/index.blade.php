@extends('layouts.admin')
@section('content')
<div class="row">
    <h1><b>Welcome:</b> {{Auth::user()->name}} / <b>Rol:</b> {{Auth::user()->roles->pluck('name')->first()}}</h1>
  </div>
  <hr>
  <div class="row">

    @can('admin.users.index')
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{$total_user}}</h3>
            <p>Usuarios</p>
          </div>
          <div class="icon">
            <i class="fas bi bi-file-person"></i>
          </div>
          <a href="{{url('admin/users')}}" class="small-box-footer">Más información <i class="fas bi bi-file-person"></i></a>
        </div>
      </div>
    @endcan

    @can('admin.reception.index')
      <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
          <div class="inner">
            <h3>{{$total_reception}}</h3>
            <p>Entrenadores</p>
          </div>
          <div class="icon">
            <i class="fas bi bi-person-circle"></i>
          </div>
          <a href="{{url('admin/reception')}}" class="small-box-footer">Más información <i class="fas bi bi-person-circle"></i></a>
        </div>
      </div>
    @endcan

    @can('admin.clases.index')
      <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
          <div class="inner">
            <h3>{{$total_clase}}</h3>
            <p>Clases</p>
          </div>
          <div class="icon">
            <i class="fas bi bi-calendar-event"></i>
          </div>
          <a href="{{url('admin/clases')}}" class="small-box-footer">Más información <i class="fas bi bi-calendar-event"></i></a>
        </div>
      </div>
    @endcan

    @can('admin.members.index')
      <div class="col-lg-3 col-6">
        <div class="small-box bg-orange">
          <div class="inner">
            <h3>{{$total_members}}</h3>
            <p>Miembros</p>
          </div>
          <div class="icon">
            <i class="fas bi bi-person-fill"></i>
          </div>
          <a href="{{url('admin/members')}}" class="small-box-footer">Más información <i class="fas bi bi-person-fill"></i></a>
        </div>
      </div>
    @endcan
    @can('admin.audit_logs.index')
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{$total_audit}}</h3>
            <p>Auditoría</p>
          </div>
          <div class="icon">
            <i class="fas bi bi-clipboard-data"></i>
          </div>
          <a href="{{url('admin/audit-logs')}}" class="small-box-footer">Más información <i class="fas bi bi-clipboard-data"></i></a>
        </div>
      </div>
    @endcan
    </div>
@endsection