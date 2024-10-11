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
                                    <a class="btn btn-primary" href="{{ route('empresa.index') }}">
                                        Retornar
                                    </a>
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
                                            @foreach ($empresas as $empresa)
                                                <option data-id="{{ $empresa->id }}" value="{{ $empresa->razon_social }}">
                                                    {{ $empresa->razon_social }}</option>
                                            @endforeach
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
                        <input type="hidden" id="id_cotizacion" name="id_cotizacion">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">INFORMACIÓN DEL
                                        CLIENTE</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false"
                                        tabindex="-1">INFORMACION PARA FACTURACIÓN</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-servicio-tab" data-bs-toggle="pill"
                                        href="#line-servicio" role="tab" aria-controls="pills-servicio"
                                        aria-selected="false" tabindex="-1">INFORMACION DEL SERVICIO</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="cotizacion_numero">Cotización Nro.</label>
                                            <input type="text" class="form-control" id="cotizacion_numero"
                                                name="cotizacion_numero" required readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="empresa_compania">Empresa / Compañía</label>
                                            <input type="text" class="form-control" id="empresa_compania"
                                                name="empresa_compania" required readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="planta_instalacion">Planta / Instalación:</label>
                                            <input type="text" class="form-control" id="planta_instalacion"
                                                name="planta_instalacion" required readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="contacto">Contacto:</label>
                                            <input type="text" name="contacto" class="form-control" id="contacto"
                                                required readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="correo">Correo:</label>
                                            <input type="text" name="correo" class="form-control" id="correo"
                                                required readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="tipo_doc">Tipo de documento:</label>
                                            <select class="form-control" name="tipo_doc" id="tipo_doc" required>
                                                <option value="Factura">Factura</option>
                                                <option value="Boleta de Venta">Boleta de Venta</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="condicion_pago">Condiciones de pago:</label>
                                            <select class="form-control" name="condicion_pago" id="condicion_pago"
                                                required>
                                                <option value="Al contado">Al contado</option>
                                                <option value="Crédito a 15 días">Crédito a 15 días</option>
                                                <option value="Crédito a 30 días">Crédito a 30 días</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="fecha_emision">Fecha de emisión:</label>
                                            <input type="date" name="fecha_emision" class="form-control"
                                                id="fecha_emision" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="moneda">Moneda:</label>
                                            <select class="form-control" name="moneda" id="moneda" required>
                                                <option value="Soles (S/)">Soles (S/)</option>
                                                <option value=" Dólares (US$)"> Dólares (US$)</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="tipo_cambio">Tipo de cambio:</label>
                                            <input type="text" class="form-control" id="tipo_cambio"
                                                name="tipo_cambio" required value="0">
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
                                            <label for="servicio_cotizar">Servicio a cotizar:</label>
                                            <input type="text" class="form-control" id="servicio_cotizar"
                                                name="servicio_cotizar" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="detalle_servicio">Detalle del servicio:</label>
                                            <input type="text" class="form-control" id="detalle_servicio"
                                                name="detalle_servicio" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="propuesta_pdf">Subir propuesta técnica y económica (PDF):</label>
                                            <input type="file" name="propuesta_pdf" id="propuesta_pdf"
                                                class="form-control" accept="application/pdf">
                                        </div>
                                    </div>
                                    <div class="row" id="pdf_propuesta" style="display: none;">
                                        <div class="form-group col-md-4">
                                            <a href="" class="btn btn-primary" id="btn_propuesta"
                                                Target="_blank">Ver Propuesta
                                                Tecnica</a>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="costo_unitario">Costo unitario:</label>
                                            <input type="text" class="form-control" id="costo_unitario"
                                                name="costo_unitario" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="tipo_cambio">IGV:</label>
                                            <input type="text" class="form-control" id="igvC" name="igvC"
                                                required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="costo_total">Costo total:</label>
                                            <input type="text" name="costo_total" class="form-control"
                                                id="costo_total" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-primary sendPropuesta">Enviar propuesta</button>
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
                "url": '{{ route('propuesta.getAll') }}',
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
                    "data": "fecha_solicitud"
                },
                {
                    "data": "fecha_atencion"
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
                        let costo = 0;
                        if (row.costo_total) {
                            costo = row.costo_total;
                        }
                        return costo;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (row.fecha_atencion) {
                            buttons += `
                                 <button type="button" class="btn action-btn edit-btn" data-id='${row.id}' data-propuestaId='${row.propuestaId}' data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil-square" style="color: white;"></i>
                                </button>
                                <button type="button" class="btn action-btn delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                    <i class="bi bi-trash3-fill" style="color: white;"></i>
                                </button>
                                `;
                        }

                        if (!row.fecha_atencion) {
                            buttons += `<button type="button" class="btn action-btn btnPropuesta" data-id='${row.id}' data-bs-toggle="tooltip" title="Generar Propuesta">
                                    <i class="bi bi-file-earmark-fill"></i>
                                </button>`
                        }

                        if (row.estado == 2) {
                            buttons = '';
                        }

                        return buttons;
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
            let id = $(this).data('id');
            $.get("{{ env('APP_URL') }}/propuesta/get/cotizacion/" + id,
                function(data, textStatus, jqXHR) {
                    $('#id_cotizacion').val(id);
                    $.each(data, function(i, v) {
                        $('#' + i).val(v);
                    });
                    $('#cotizacionNumero').val(data);
                    $('#cotizacionModal').modal('show');
                },
            );
        });

        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null, // No hay fecha por defecto
        });

        $(document).ready(function() {

            // Crear o editar cotizacionForm
            $('#cotizacionForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                let id = $('#propuestaId').val();
                let url = id ? `{{ env('APP_URL') }}/propuesta/${id}` :
                    '{{ env('APP_URL') }}/propuesta';
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    processData: false,
                    contentType: false,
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
                let propuestaId = $(this).data('id');

                $.ajax({
                    url: `{{ env('APP_URL') }}/propuesta/${id}`,
                    type: 'GET',
                    success: function(cotizacion) {
                        $('#propuestaId').val(propuestaId);
                        $('#id_cotizacion').val(id);
                        let propuesta = cotizacion.propuestas_economicas[0];
                        $('#cotizacion_numero').val(cotizacion.cotizacion_numero);
                        $('#planta_instalacion').val(cotizacion.planta_instalacion);
                        $('#contacto').val(cotizacion.contacto);
                        $('#correo').val(cotizacion.correo);
                        $('#tipo_doc').val(propuesta.tipo_doc);
                        $('#fecha_emision').val(propuesta.fecha_emision);
                        $('#moneda').val(propuesta.moneda);
                        $('#tipo_cambio').val(propuesta.tipo_cambio);
                        $('#igv').val(propuesta.igv);
                        $('#servicio_cotizar').val(cotizacion.servicio_cotizar);
                        $('#detalle_servicio').val(cotizacion.detalle_servicio);
                        $('#costo_unitario').val(propuesta.costo_unitario);
                        $('#costo_total').val(propuesta.costo_total);
                        $('#igvC').val(propuesta.costo_total - propuesta.costo_unitario);

                        if (propuesta.propuesta_pdf) {
                            $('#pdf_propuesta').show();
                            $('#btn_propuesta').attr('href', '{{ env('APP_URL') }}/storage/' +
                                propuesta
                                .propuesta_pdf);
                        }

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

        $('.sendPropuesta').on('click', function() {
            const correo = $('#correo').val();
            const cotizacionId = $('#id_cotizacion').val();

            // Mostrar SweetAlert con spinner de carga
            Swal.fire({
                title: 'Enviando...',
                text: 'Por favor, espera mientras enviamos la propuesta.',
                allowOutsideClick: false, // Evita que se cierre si se hace clic afuera
                didOpen: () => {
                    Swal.showLoading(); // Muestra el spinner de carga
                }
            });

            $.ajax({
                url: '{{ route('sendPropuesta') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // Incluir el token CSRF
                    correo: correo,
                    cotizacion_id: cotizacionId,
                },
                success: function(response) {
                    // Al finalizar el envío, cerrar el spinner y mostrar un mensaje de éxito
                    Swal.fire({
                        icon: 'success',
                        title: '¡Enviado!',
                        text: response.message,
                    });
                    $('#cotizacionModal').modal('hide');
                    tabla.ajax.reload();
                },
                error: function(xhr) {
                    // En caso de error, cerrar el spinner y mostrar un mensaje de error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error al enviar el correo: ' + xhr.responseJSON.message,
                    });
                }
            });
        });

        // Función para calcular IGV y costo total
        function calcularValores() {
            // Obtener los elementos del DOM
            const costoUnitario = parseFloat(document.getElementById('costo_unitario').value) || 0;
            const igvPorcentaje = parseFloat(document.getElementById('igv').value) || 0;

            // Calcular IGV
            const igvC = (costoUnitario * igvPorcentaje) / 100;

            // Calcular costo total
            const costoTotal = costoUnitario + igvC;

            // Asignar valores a los campos correspondientes
            document.getElementById('igvC').value = igvC.toFixed(2); // Redondear a 2 decimales
            document.getElementById('costo_total').value = costoTotal.toFixed(2); // Redondear a 2 decimales
        }

        // Asignar eventos al campo costo unitario y al campo IGV
        document.addEventListener('DOMContentLoaded', (event) => {
            document.getElementById('costo_unitario').addEventListener('input', calcularValores);
            document.getElementById('igv').addEventListener('input', calcularValores);
        });
    </script>
@endsection
