@extends('layouts.admin')
@section('content')
    <div class="row">
        <h1>Lista de entrenador</h1>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Listado de entrenadores</h3>
                    <div class="card-tools">
                        <a href="{{url('admin/reception/create')}}" class="btn btn-primary">
                            Añadir
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-striped table-bordered table-sm">
                        <thead class="thead-dark">
                            <tr style="background-color:#c0c0c0">
                                <td style="text-align:center"><b>Nro</b></td>
                                <td style="text-align:center"><b>Nombres</b></td>
                                <td style="text-align:center"><b>Apellidos</b></td>
                                <td style="text-align:center"><b>Cedula</b></td>
                                <td style="text-align:center"><b>Telefono</b></td>
                                <td style="text-align:center"><b>Fecha de Nacimiento</b></td>
                                <td style="text-align:center"><b>Dirección</b></td>
                                <td style="text-align:center"><b>Email</b></td>
                                <td style="text-align:center"><b>Actions</b></td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $contador=1; ?>
                            @foreach($secretarias as $secretaria)
                            <tr style="text-align:center">
                                <td>{{$contador++}}</td>
                                <td>{{$secretaria->name}}</td>
                                <td>{{$secretaria->lastname}}</td>
                                <td>{{$secretaria->ci}}</td>
                                <td>{{$secretaria->phone}}</td>
                                <td>{{$secretaria->birthdate}}</td>
                                <td>{{$secretaria->address}}</td>
                                <td>{{$secretaria->user->email}}</td>
                                <td>
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <a href="{{url('admin/reception/'.$secretaria->id)}}" type="button" class="btn btn-info btn-sm"><i class="bi bi-eye-fill"></i></a>
                                    <a href="{{url('admin/reception/'.$secretaria->id.'/edit')}}" type="button" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i></a>
                                    <a href="{{url('admin/reception/'.$secretaria->id.'/confirm-delete')}}" type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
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

                                    "info": "Showing _START_ to _END_ of _TOTAL_ Receptionists",

                                    "infoEmpty": "Showing 0 a 0 de 0 Receptionists",

                                    "infoFiltered": "(filtered from _MAX_ total entries)",

                                    "infoPostFix": "",

                                    "thousands": ",",

                                    "lengthMenu": "Show _MENU_ Receptionists",

                                    "loadingRecords": "loading...",

                                    "processing": "Processing...",

                                    "search": "Search:",

                                    "zeroRecords": "Sin resultados encontrados",

                                    "paginate": {

                                        "first": "First",

                                        "last": "Last",

                                        "next": "Next",

                                        "previous": "Previous"

                                    }

                                },

                                "responsive": true, "lengthChange": true, "autoWidth": false,

                                buttons: [{

                                    extend: 'collection',

                                    text: 'Reports',

                                    orientation: 'landscape',

                                    buttons: [{

                                        extend: 'copy',

                                    }, {

                                        extend: 'pdf'

                                    },{

                                        extend: 'csv'

                                    },{

                                        extend: 'excel'

                                    },{

                                    
                                        extend: 'print'

                                    }

                                    ]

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