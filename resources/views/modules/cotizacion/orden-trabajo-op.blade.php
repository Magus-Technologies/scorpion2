@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">MIS ÓRDENES DE TRABAJO</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Lista de Mis Ordenes de Trabajo</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" class="form-control"
                                            placeholder="Seleccione un rango de fechas" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="table" class="display">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">OT Número</th>
                                            <th class="emcabezado">Servicio</th>
                                            <th class="emcabezado">Fecha programada</th>
                                            <th class="emcabezado">Supervisor</th>
                                            <th class="emcabezado">Cliente</th>
                                            <th class="emcabezado">Ubicación (planta / instalación)</th>
                                            <th class="emcabezado">Estado</th>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('orden-op.getAll') }}',
                "data": function(d) {
                    d.fecha_range = $('#daterange').val(); // Obtener rango de fechas
                },
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "orden.orden_numero"
                },
                {
                    "data": "cotiServicio.nombre"
                },
                {
                    "data": "orden.fecha_ejecucion",
                },
                {
                    "data": "orden.supervisor.nombre"
                },
                {
                    "data": "orden.cotizacion.empresa_compania"
                },
                {
                    "data": "orden.cotizacion.planta_instalacion"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let estado = 'Por ejecutar';
                        if (row.orden.estado == '2') {
                            estado = 'En proceso'
                        }
                        if (row.orden.estado == '3') {
                            estado = 'OT denegada'
                        }
                        return estado;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (row.orden.estado == '1') {
                            buttons += `
                                <button type="button" class="btn action-btn denegarOt" data-id='${row.orden.id}' data-idcoti='${row.orden.cotizacion.id}' data-bs-toggle="tooltip" title="Denegar OT">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                <button type="button" class="btn action-btn firmarOt" data-id='${row.orden.id}' data-idcoti='${row.orden.cotizacion.id}' data-bs-toggle="tooltip" title="Firmar OT">
                                    <i class="bi bi-file-earmark-richtext"></i>
                                </button>
                                `;
                        } else if (row.orden.estado == '2') {
                            // buttons += `
                            //  <button type="button" class="btn action-btn edit-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Editar">
                            //     <i class="bi bi-pencil-square" style="color: white;"></i>
                            // </button>
                            // <button type="button" class="btn action-btn delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                            //     <i class="bi bi-trash3-fill" style="color: white;"></i>
                            // </button>`;
                        }
                        return buttons;
                    }
                },
            ]
        });

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambia el rango de fechas
        });

        $(document).on('click', '.denegarOt', function(e) {
            let id = $(this).data('id');
            Swal.fire({
                title: "Info",
                text: "¿Esta seguro que quiere Denegar?",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('orden-op.changeEstadoOrden') }}", {
                            _token: token,
                            id: id,
                            estado: 3
                        },
                        function(data, textStatus, jqXHR) {
                            tabla.ajax.reload();
                            Swal.fire({
                                title: "OT denegado",
                                text: "La orden ha sido denegado.",
                                icon: "success"
                            });
                        },
                    );
                }
            });
        });

        $(document).on('click', '.firmarOt', function(e) {
            let id = $(this).data('id');
            Swal.fire({
                title: "Info",
                text: "¿Esta seguro que quiere Firmar?",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('orden-op.changeEstadoOrden') }}", {
                            _token: token,
                            id: id,
                            estado: 2
                        },
                        function(data, textStatus, jqXHR) {
                            tabla.ajax.reload();
                            Swal.fire({
                                title: "OT firmada",
                                text: "La orden ha sido denegado.",
                                icon: "success"
                            });
                        },
                    );
                }
            });
        });

        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null, // No hay fecha por defecto
        });

        $(document).ready(function() {});
    </script>
@endsection
