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
                                    <button id="generateAdd" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th>Fecha/Hora</th>
                                            <th>Orden Trabajo</th>
                                            <th>Lider Actividad</th>
                                            <th>Vehículo</th>
                                            <th>Punto de Acopio</th>
                                            <th>Evidencia</th>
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

    <div class="modal fade" id="addModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTipoModalLabel">Recolección</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="fecha" name="fecha" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="hora" class="form-label">Hora</label>
                            <input type="time" class="form-control" id="hora" name="hora" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="fecha" class="form-label">Orden de trabajo</label>
                            <select class="form-control" name="orden" id="orden">
                                <option value="">--Elegir--</option>
                                @foreach ($ordenes as $orden)
                                    <option value="{{ $orden->orden_numero }}">{{ $orden->orden_numero }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="lider" class="form-label">Líder de la actividad</label>
                            <input type="text" class="form-control" id="lider" name="lider" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="vehiculo" class="form-label">Vehículo</label>
                            <input type="text" class="form-control" id="vehiculo" name="vehiculo" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="puntoacopio" class="form-label">Punto de acopio</label>
                        <select class="form-control" name="puntoacopio" id="puntoacopio"></select>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">TIPO DE RESIDUO</th>
                                    <th scope="col">U.M.</th>
                                    <th scope="col">CANTIDAD</th>
                                    <th scope="col">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tipos as $tipo)
                                    <tr>
                                        <th scope="row">{{ $tipo->nombre }}</th>
                                        <td><input type="text" class="form-control"></td>
                                        <td><input type="text" class="form-control"></td>
                                        <td><button type="button" class="btn action-btn btn-sm">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                            </button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="mb-3">
                            <label for="observaciones" class="form-label">Observaciones:</label>
                            <input class="form-control" name="observaciones" id="observaciones">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveTipoBtn">Guardar</button>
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

        $('#generateAdd').click(function(e) {
            e.preventDefault();
            $('#addModal').modal('show');
        });

        $('#orden').change(function(e) {
            let codigo = $(this).val();
            e.preventDefault();
            $.get("{{ route('recoleccion.orden') }}", {
                    codigo: codigo
                },
                function(data, textStatus, jqXHR) {
                    $('#lider').val(data.lider);
                    $('#vehiculo').val(data.vehiculo);
                    let opt = '';
                    $.each(data.puntos, function(i, v) {
                        opt += `<option value="${v.descripcion}">${v.descripcion}</option>`;
                    });
                    $('#puntoacopio').html(opt);
                },
            );
        });

        document.addEventListener("DOMContentLoaded", function() {
            // Obtener la fecha actual en formato YYYY-MM-DD
            let today = new Date();
            let formattedDate = today.toISOString().split("T")[0];

            // Obtener la hora actual en formato HH:MM
            let hours = today.getHours().toString().padStart(2, "0");
            let minutes = today.getMinutes().toString().padStart(2, "0");
            let formattedTime = `${hours}:${minutes}`;

            // Asignar valores a los inputs
            document.getElementById("fecha").value = formattedDate;
            document.getElementById("hora").value = formattedTime;
        });
    </script>
@endsection
