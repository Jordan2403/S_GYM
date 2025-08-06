@extends('layouts.admin')

@section('content')
<div class="row">
    <h1>Lista de Clases y Sesiones</h1>
</div>
<hr>
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Listado de Clases Registradas</h3>
                <div class="card-tools">
                    <a href="{{ url('admin/clases/create') }}" class="btn btn-primary">
                        Añadir
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-striped table-bordered table-sm">
                    <thead class="thead-dark">
                        <tr style="background-color:#c0c0c0">
                            <th style="text-align:center"><b>Nro</b></th>
                            <th style="text-align:center"><b>Tipo de Clase</b></th>
                            <th style="text-align:center"><b>Sesiones</b></th>
                            <th style="text-align:center"><b>Acciones</b></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clases as $index => $clase)
                        <tr style="text-align:center">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $clase->tipo }}</td>
                            <td>
                                @if($clase->sesiones->count())
                                    <ul style="text-align:left">
                                        @foreach($clase->sesiones as $sesion)
                                            <li>
                                                <strong>Instructor:</strong> {{ $sesion->instructor }},
                                                <strong>Día:</strong> {{ $sesion->dia }},
                                                <strong>Hora:</strong> {{ $sesion->hora }},
                                                <strong>Ubicación:</strong> {{ $sesion->ubicacion }},
                                                <strong>Plazas:</strong> {{ $sesion->plazas }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="badge bg-warning">Sin sesiones registradas</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ url('admin/clases/'.$clase->id.'/edit') }}" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                    <a href="{{ url('admin/clases/'.$clase->id.'/confirm-delete') }}" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <script>
                    $(function () {
                        $("#example1").DataTable({
                            "pageLength": 10,
                            "language": {
                                "emptyTable": "No hay información",
                                "info": "Mostrando _START_ a _END_ de _TOTAL_ Clases",
                                "infoEmpty": "Mostrando 0 a 0 de 0 Clases",
                                "infoFiltered": "(filtrado de _MAX_ entradas totales)",
                                "lengthMenu": "Mostrar _MENU_ Clases",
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
