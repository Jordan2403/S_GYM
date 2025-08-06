@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Bitácora de Auditoría</h1>
</div>
<hr>

{{-- 🔹 Sección: Sesiones de Usuario --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Sesiones de Usuario</h3>
            </div>
            <div class="card-body">
                <table id="sessionTable" class="table table-striped table-bordered table-sm" style="width:100%">
                    <thead class="thead-dark">
                        <tr>
                            <th>Usuario</th>
                            <th>Inicio Sesión</th>
                            <th>Fin Sesión</th>
                            <th>IP</th>
                            <th>Navegador</th>
                            <th>PC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sessionLogs as $log)
                        <tr>
                            <td>{{ $log->user->name ?? 'N/A' }}</td>
                            <td>{{ $log->login_at ?? '-' }}</td>
                            <td>{{ $log->logout_at ?? '-' }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td>{{ $log->user_agent }}</td>
                            <td>{{ $log->host_name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 🔹 Sección: Acciones del Sistema --}}
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Acciones del Sistema</h3>
            </div>
            <div class="card-body">
                <table id="actionTable" class="table table-striped table-bordered table-sm" style="width:100%">
                    <thead class="thead-dark">
                        <tr>
                            <th>Usuario</th>
                            <th>Fecha</th>
                            <th>IP</th>
                            <th>Tabla</th>
                            <th>Acción</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($actionLogs as $log)
                        <tr>
                            <td>{{ $log->user->name ?? 'N/A' }}</td>
                            <td>{{ $log->created_at }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td>{{ $log->table_name }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->description }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 🔸 DataTables --}}
<script>
    $(function () {
        $('#sessionTable, #actionTable').DataTable({
            pageLength: 10,
            language: {
                emptyTable: "No hay información",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                infoFiltered: "(filtrado de _MAX_ registros totales)",
                lengthMenu: "Mostrar _MENU_ registros",
                loadingRecords: "Cargando...",
                processing: "Procesando...",
                search: "Buscar:",
                zeroRecords: "No se encontraron resultados",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            buttons: [
                {
                    extend: 'collection',
                    text: 'Exportar',
                    orientation: 'landscape',
                    buttons: ['copy', 'pdf', 'csv', 'excel', 'print']
                },
                {
                    extend: 'colvis',
                    collectionLayout: 'fixed three-column'
                }
            ]
        }).buttons().container().appendTo('.col-md-6:eq(0)');
    });
</script>
@endsection
