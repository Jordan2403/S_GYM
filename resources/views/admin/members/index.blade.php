@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Lista de Miembros</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Listado de Miembros Registrados</h3>
                <div class="card-tools">
                    <a href="{{ url('admin/members/create') }}" class="btn btn-primary">
                        Añadir
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-sm">
                    <thead class="thead-dark">
                        <tr style="background-color:#c0c0c0">
                            <th style="text-align:center"><b>Nro</b></th>
                            <th style="text-align:center"><b>Usuario</b></th>
                            <th style="text-align:center"><b>Tipo Membresía</b></th>
                            <th style="text-align:center"><b>Inicio</b></th>
                            <th style="text-align:center"><b>Fin</b></th>
                            <th style="text-align:center"><b>Estado</b></th>
                            <th style="text-align:center"><b>Acciones</b></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $index => $member)
                        <tr style="text-align:center">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $member->user->name ?? 'N/A' }}</td>
                            <td>{{ ucfirst($member->membership_type) }}</td>
                            <td>{{ $member->start_date }}</td>
                            <td>{{ $member->end_date }}</td>
                            <td>
                                @if ($member->status == 'activo')
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Suspendido</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{url('admin/members/'.$member->id.'/edit')}}" class="btn btn-success btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="{{url('admin/members/'.$member->id.'/confirm-delete')}}" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $members->links() }}
                </div>

                <script>
                    $(function () {
                        $("#example1").DataTable({
                            "pageLength": 10,
                            "language": {
                                "emptyTable": "No hay información",
                                "info": "Mostrando _START_ a _END_ de _TOTAL_ miembros",
                                "infoEmpty": "Mostrando 0 a 0 de 0 miembros",
                                "infoFiltered": "(filtrado de _MAX_ entradas totales)",
                                "lengthMenu": "Mostrar _MENU_ miembros",
                                "loadingRecords": "Cargando...",
                                "processing": "Procesando...",
                                "search": "Buscar:",
                                "zeroRecords": "No se encontraron resultados",
                                "paginate": {
                                    "first": "Primero",
                                    "last": "Último",
                                    "next": "Siguiente",
                                    "previous": "Anterior"
                                }
                            },
                            "responsive": true, "lengthChange": true, "autoWidth": false,
                            buttons: [
                                {
                                    extend: 'collection',
                                    text: 'Reportes',
                                    orientation: 'landscape',
                                    buttons: ['copy', 'pdf', 'csv', 'excel', 'print']
                                },
                                {
                                    extend: 'colvis',
                                    collectionLayout: 'fixed three-column'
                                }
                            ],
                        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
@endsection
