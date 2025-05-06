@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">VENTAS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Solicitud de Ventas</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="table" class="display">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">No. Cotización</th>
                                            <th class="emcabezado">Empresa / Compañía </th>
                                            <th class="emcabezado">Servicio solicitado</th>
                                            <th class="emcabezado">Propuesta</th>
                                            <th class="emcabezado">Fecha de solicitud</th>
                                            <th class="emcabezado">Asignado a</th>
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
                "url": '{{ route('cotizaciones.getAll') }}',
                "data": function(d) {
                    d.empresa = $('#empresa').val(); // Obtener valor de Empresa
                    d.estado = $('#estado').val(); // Obtener valor de Estado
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
                    "data": "cotizacion_numero"
                },
                {
                    "data": "empresa_compania"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `<a type="button" class="btn action-btn btn-sm servicios-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Servicios">
                                    <i class="bi bi-eye-fill"></i>
                                </button>`;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.propuestas_pdf && row.propuestas_pdf.length && row.propuestas_pdf[0] !==
                            null) {
                            return `<a href="{{ env('APP_URL') }}/storage/${row.propuestas_pdf[0]}" class="btn action-btn btn-sm"  data-bs-toggle="tooltip" title="Propuesta PDF">
                                    <i class="bi bi-file-pdf-fill"></i>
                                </a>`;
                        }
                        return '-'
                    }
                },
                {
                    "data": "fecha_creada"
                },
                {
                    "data": "asignar_tarea_a"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (!row.id_venta) {
                            buttons += `
                                <button type="button" class="btn action-btn btn-sm aprobarCotizacion" data-id='${row.id}' data-bs-toggle="tooltip" title="Generar Venta">
                                    <i class="bi bi-file-earmark-fill"></i>
                                </button>`;
                        }
                        return buttons;
                    }
                },
            ]
        });


        $(document).ready(function() {

            $(document).on('click', '.aprobarCotizacion', function(e) {
                e.preventDefault();
                let id = $(this).data('id');

                Swal.fire({
                    title: "Está seguro",
                    text: "¿Desea generar la Venta?",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Aceptar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Verifica si existe la empresa antes de redirigir
                        $.get(`{{env('APP_URL')}}/verificar-empresa/${id}`, function(response) {
                            if (response.status === 'error') {
                                Swal.fire('Advertencia', response.message, 'warning');
                            } else {
                                // Si todo está bien, redirige
                                window.location.href = `/ventas/generar/${id}`;
                            }
                        });
                    }
                });
            });


            $(document).on('click', '.servicios-btn', function(e) {
                let id = $(this).data('id');
                $.get("{{ env('APP_URL') }}/cotizacion/servicio/" + id,
                    function(data, textStatus, jqXHR) {
                        let tbody = '';
                        $.each(data, function(i, v) {
                            tbody += `<tr>`;
                            tbody += `<td>${v.nombre}</td>`;
                            tbody += `<td>${v.descripcion}</td>`;
                            tbody += `<td>${v.estado == 1 ? 'Activo' : 'Anulado' }</td>`;
                            tbody += `</tr>`;
                        });
                        $('#body_servicio').html(tbody);
                        $('#servicioModal').modal('show');
                    },
                );
            });
        });
    </script>
@endsection
