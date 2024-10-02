@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Recolección</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de recolección</div>
                                <div class="card-tools">
                                    <button class="btn btn-label-success btn-round btn-sm me-2" data-bs-toggle="modal"
                                        data-bs-target="#createEmpleadoModal">
                                        Agregar recolección
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th>Codigo</th>
                                            <th>Fecha/Hora</th>
                                            <th>Recolector</th>
                                            <th>Operación</th>
                                            <th>Orden Trabajo</th>
                                            <th>Unidad</th>
                                            <th>Punto de Acopio</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let token = "{{ csrf_token() }}";

        // var tabla = $('.table').DataTable({
        //     responsive: false,
        //     "ajax": {
        //         "url": '{{ route('empleados.show') }}',
        //         "dataSrc": ""
        //     },
        //     "order": [
        //         [0, "desc"]
        //     ],
        //     "columns": [{
        //             "data": "codigo"
        //         },
        //         {
        //             "data": "fecha"
        //         },
        //         {
        //             "data": "recolector"
        //         },
        //         {
        //             "data": "operacion"
        //         },
        //         {
        //             "data": "cod_orden"
        //         },
        //         {
        //             "data": "unidad"
        //         },
        //         {
        //             "data": "punto_acopio"
        //         },
        //         {
        //             "data": null,
        //             "render": function(data, type, row) {
        //                 return ` <button type="button" class="btn btn-secondary edit-btn" data-id='${row.id}'>
        //                     <i class="bi bi-pencil-square" style="color: white;"></i>
        //             </button>
        //             <button type="button" class="btn btn-danger delete"
        //                     data-id='${row.id}'>
        //                     <i class="bi bi-trash3-fill" style="color: white;"></i>
        //             </button>
        //             <a type="button" class="btn btn-secondary"
        //                     href='{{ route('boleta.generate') }}' target="_blank">
        //                    <i class="bi bi-file-fill"></i>
        //             </a>`;
        //             },
        //         },
        //     ],

        // });
    </script>
@endsection
