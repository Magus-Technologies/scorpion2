@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PROPUESTA TÉCNICA Y ECONÓMICA</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Elaboración de Propuestas</div>
                                <div class="card-tools">
                                    {{-- <button type="button" class="btn btn-primary" id="cotizacionAdd">
                                        Generar Cotización
                                    </button> --}}
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Empresa/Compañía</label>
                                        <select class="form-control" name="empresa" id="empresa">
                                            <option value="">Todos</option>
                                            <option value="multilab">Multilab</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="estado">Estado</label>
                                        <select class="form-control" name="estado" id="estado">
                                            <option value="">Todos</option>
                                            <option value="3">Ejecutado</option>
                                            <option value="2">Atendido</option>
                                            <option value="1">Por atender</option>
                                        </select>
                                    </div>
                                </div>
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
                                            <th class="emcabezado">No. Cotización</th>
                                            <th class="emcabezado">Empresa / Compañía </th>
                                            <th class="emcabezado">Servicio solicitado</th>
                                            <th class="emcabezado">Fecha de solicitud</th>
                                            <th class="emcabezado">Fecha de atención</th>
                                            <th class="emcabezado">Estado</th>
                                            <th class="emcabezado">Costo total</th>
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

    <div class="modal fade" id="cotizacionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content modal-xl">
                <div class="modal-header">
                    <h5 class="modal-title">Propuesta Económica</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="cotizacionForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="propuestaId">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">INFORMACIÓN
                                        CLIENTE</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false"
                                        tabindex="-1">INFORMACION FACTURACIÓN</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-servicio-tab" data-bs-toggle="pill" href="#line-servicio"
                                        role="tab" aria-controls="pills-servicio" aria-selected="false"
                                        tabindex="-1">INFORMACION SERVICIO</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="cotizacion_numero">Cotización Nro.</label>
                                            <input type="text" class="form-control" id="cotizacion_numero"
                                                name="cotizacion_numero" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="planta_instalacion">Planta / Instalación:</label>
                                            <input type="text" class="form-control" id="planta_instalacion"
                                                name="planta_instalacion" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="contacto">Contacto:</label>
                                            <input type="text" name="contacto" class="form-control" id="contacto"
                                                required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="correo">Correo:</label>
                                            <input type="text" name="correo" class="form-control" id="correo"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="tipo_doc">Tipo de documento:</label>
                                            <input type="text" class="form-control" id="tipo_doc"
                                                name="tipo_doc" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="condicion_pago">Condiciones de pago:</label>
                                            <input type="text" class="form-control" id="condicion_pago"
                                                name="condicion_pago" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="fecha_emision">Fecha de emisión:</label>
                                            <input type="text" name="fecha_emision" class="form-control" id="fecha_emision"
                                                required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="moneda">Moneda:</label>
                                            <input type="text" class="form-control" id="moneda"
                                                name="moneda" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="tipo_cambio">Tipo de cambio:</label>
                                            <input type="text" class="form-control" id="tipo_cambio"
                                                name="tipo_cambio" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="igv">IGV (%):</label>
                                            <input type="text" name="igv" class="form-control" id="igv"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-servicio" role="tabpanel"
                                    aria-labelledby="line-servicio-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="tipo_doc">Servicio a cotizar:</label>
                                            <input type="text" class="form-control" id="tipo_doc"
                                                name="tipo_doc" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="condicion_pago">Subir propuesta técnica y económica (PDF):</label>
                                            <input type="text" class="form-control" id="condicion_pago"
                                                name="condicion_pago" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="moneda">Detalle del servicio:</label>
                                            <input type="text" class="form-control" id="moneda"
                                                name="moneda" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="tipo_cambio">Tipo de cambio:</label>
                                            <input type="text" class="form-control" id="tipo_cambio"
                                                name="tipo_cambio" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="igv">IGV (%):</label>
                                            <input type="text" name="igv" class="form-control" id="igv"
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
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
                    "data": "servicio_cotizar"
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
                        let estado = 'Por atender';
                        let fechaCreada = new Date(row.created_at);
                        let fechaActual = new Date();
                        let diferenciaDias = Math.floor((fechaActual - fechaCreada) / (1000 * 60 * 60 *
                            24));

                        if (row.estado == 2) estado = 'Atendido';
                        else if (row.estado == 3) estado = 'Ejecutado';

                        let classEstado = (diferenciaDias > 7) ? 'text-danger' : '';
                        return `<span class="${classEstado}">${estado}</span>`;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `
                        <button type="button" class="btn action-btn edit-btn" data-id='${row.id}'>
                            <i class="bi bi-pencil-square" style="color: white;"></i>
                        </button>
                        <button type="button" class="btn action-btn delete" data-id='${row.id}'>
                            <i class="bi bi-trash3-fill" style="color: white;"></i>
                        </button>
                        <button type="button" class="btn action-btn btnPropuesta" data-id='${row.id}'>
                            <i class="bi bi-file-earmark-fill"></i>
                        </button>`;
                    }
                },
            ]
        });

        // Aplicar los filtros cuando se seleccionan
        $('#empresa, #estado').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambian los selectores
        });

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambia el rango de fechas
        });

        $(document).on('click', '.btnPropuesta', function(e) {
            $('#cotizacionModal').modal('show');
            // $.get("{{ route('cotizaciones.getCodigoCotizacion') }}",
            //     function(data, textStatus, jqXHR) {
            //         $('#cotizacionNumero').val(data);

            //     },
            // );
        });

        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: [new Date().toLocaleDateString('en-GB'), new Date().toLocaleDateString('en-GB')],
        });

        $(document).ready(function() {

            // Crear o editar cotizacionForm
            $('#cotizacionForm').on('submit', function(e) {
                e.preventDefault();

                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/cotizaciones/${id}` :
                    '{{ env('APP_URL') }}/cotizaciones';
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: {
                        _token: token,
                        cotizacion_numero: $('#cotizacionNumero').val(),
                        gestor_comercial: $('#gestorComercial').val(),
                        empresa_compania: $('#empresaC').val(),
                        planta_instalacion: $('#planta').val(),
                        contacto: $('#contacto').val(),
                        correo: $('#correo').val(),
                        telefono: $('#telefono').val(),
                        servicio_cotizar: $('#servicio').val(),
                        detalle_servicio: $('#detalle').val(),
                        asignar_tarea_a: $('#asignarTarea').val(),
                    },
                    success: function(response) {
                        $('#cotizacionModal').modal('hide');
                        tabla.ajax.reload();
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al guardar el residuo');
                    }
                });
            });



            $(document).on('click', '.edit-btn', function(e) {
                let id = $(this).data('id');

                $.ajax({
                    url: `{{ env('APP_URL') }}/cotizaciones/${id}`,
                    type: 'GET',
                    success: function(cotizacion) {

                        $('#cotizacionNumero').val(cotizacion.cotizacion_numero);
                        $('#gestorComercial').val(cotizacion.gestor_comercial);
                        $('#empresa').val(cotizacion.empresa_compania);
                        $('#planta').val(cotizacion.planta_instalacion);
                        $('#contacto').val(cotizacion.contacto);
                        $('#correo').val(cotizacion.correo);
                        $('#telefono').val(cotizacion.telefono);
                        $('#servicio').val(cotizacion.servicio_cotizar);
                        $('#detalle').val(cotizacion.detalle_servicio);
                        $('#asignarTarea').val(cotizacion.asignar_tarea_a);

                        $('#cotizacionModalLabel').text('Editar Residuo');
                        $('#cotizacionModal').modal('show');
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al cargar los datos del residuo');
                    }
                });
            });

            $(document).on('click', '.delete', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar la Cotización?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/cotizaciones/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminado!",
                                    text: "Registro eliminado correctamente.",
                                    icon: "success"
                                });
                                location.reload();
                            },
                            error: function(error) {
                                tabla.ajax.reload();
                                alert('Error al eliminar el residuo');
                            }
                        });
                    }
                });

            });
        });
    </script>
@endsection
