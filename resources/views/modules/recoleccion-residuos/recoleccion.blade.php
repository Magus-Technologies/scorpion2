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
                                    <a href="{{ route('recoleccion.create') }}" class="btn btn-primary" ro>Agregar</a>
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Fecha/Hora</th>
                                            <th class="emcabezado">Orden Trabajo</th>
                                            <th class="emcabezado">Lider Actividad</th>
                                            <th class="emcabezado">Vehículo</th>
                                            <th class="emcabezado">Punto de Acopio</th>
                                            <th class="emcabezado">Evidencia</th>
                                            <th class="emcabezado">Acciones</th>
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
                    <div class="row">
                        <div class="col-md-12">
                            <label for="puntoacopio" class="form-label">Punto de acopio</label>
                            <div class="input-group">
                                <select class="form-control" name="puntoacopio" id="puntoacopio"></select>
                                <button class="btn btn-primary mt-2y" type="button" id="search-btn">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </button>
                            </div>
                        </div>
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

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('recoleccion.getAll') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": null,
                    "render": function(data, type, row) {
                        return row.fecha + " " + row.hora;
                    },
                },
                {
                    "data": "orden"
                },
                {
                    "data": "lider"
                },
                {
                    "data": "vehiculo"
                },
                {
                    "data": "observaciones"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.evidencia) {
                            return `<a href="{{ env('APP_URL') }}/storage/${row.evidencia}" target="_blank" class="btn action-btn btn-sm"  data-bs-toggle="tooltip" title="Evidencia">
                                    <i class="bi bi-file-pdf-fill"></i>
                                </a>`;
                        }
                        return '-'
                    },
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` <a type="button" href="{{ env('APP_URL') }}/recoleccion/create/${row.id}" class="btn action-btn btn-sm edit-btn" data-id='${row.id}'>
                        <i class="bi bi-pencil-square" style="color: white;"></i>
                </a>
               `;
                    },
                },
            ],

        });
    </script>
@endsection
