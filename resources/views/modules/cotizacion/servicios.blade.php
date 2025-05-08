@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">APROBAR Y PROGRAMAR</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Aprobar y programar</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="d-flex">
                                    <div class="form-group col-md-4">
                                        <label for="daterange">Razón Social</label>
                                        <select name="empresa" id="empresaFiltro" class="form-control">
                                            <option value="">Todos</option>
                                            @foreach ($empresas as $empresa)
                                                <option value="{{ $empresa->razon_social }}">
                                                    {{ $empresa->razon_social }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" class="form-control"
                                            placeholder="Seleccione un rango de fechas" />
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="daterange">Estado</label>
                                        <select name="estado" id="estado" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="table" class="display">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Servicios</th>
                                            <th class="emcabezado">Fecha contrato</th>
                                            <th class="emcabezado">Modalidad</th>
                                            <th class="emcabezado">RUC</th>
                                            <th class="emcabezado">Razón Social</th>
                                            <th class="emcabezado">Costo total</th>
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

    <div class="modal fade" id="cotizacionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cotizacionModalLabel">Aprobar y Programar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="cotizacionForm">
                        <input type="text" id="id_cotizacion" hidden>
                        <input type="text" id="id_servicio_coti" hidden>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="cotizacionNumero" class="form-label">Cotización Nro.</label>
                                <input type="text" class="form-control" id="cotizacionNumero" value="" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="gestorComercial" class="form-label">RUC<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="empresa_compania" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="planta" class="form-label">Razón Social<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="planta_instalacion" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="servicio_realizar" class="form-label">Servicio a realizar</label>
                                <input type="text" class="form-control" id="servicio_realizar" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="contacto" class="form-label">Contacto</label>
                                <input type="text" class="form-control" id="contacto" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="Correo" class="form-label">Correo<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="correo" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="gestorComercial" class="form-label">Fecha de inicio<span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_programada" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="planta" class="form-label">Fecha de finalización<span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_finaliza" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="dias_servicio" class="form-label">Días de servicio</label>
                                <input type="number" class="form-control" id="dias_servicio" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="frecuencia" class="form-label">Modalidad:</label>
                                <select class="form-control" name="frecuencia" id="frecuencia">
                                    <option value="Servicio permanente">Servicio permanente</option>
                                    <option value="Servicio ocasional">Servicio ocasional</option>
                                </select>
                            </div>

                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="empresa" class="form-label">Empresa / Compañía donde se realizará el
                                    servicio<span class="text-danger">*</span></label>
                                {{-- <input type="text" class="form-control" id="empresaC" required> --}}
                                <select class="form-control" name="empresa" id="empresa" required>
                                    <option value="">--Elegir--</option>
                                    @foreach ($empresas as $empresa)
                                        <option data-id="{{ $empresa->id }}" value="{{ $empresa->razon_social }}">
                                            {{ $empresa->razon_social }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="planta" class="form-label">Planta / Instalación<span
                                        class="text-danger">*</span></label>
                                <select class="form-control" name="planta" id="planta" required>

                                </select>
                            </div>
                        </div>
                        {{-- <div class="row">
                            <div class="form-group col-md-6">
                                <label for="servicio" class="form-label">Responsable del servicio<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="responsable" required>
                                <select class="form-control" id="responsable"></select>
                            </div> --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Aprobar</button>
                </div>
                </form>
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
                "url": '{{ route('servicios.getAll') }}',
                "data": function(d) {
                    d.fecha_range = $('#daterange').val(); // Obtener rango de fechas
                    d.empresa = $('#empresaFiltro').val();
                    d.estado = $('#estado').val();
                },
                "dataSrc": ""
            },
            "order": [
                [1, "desc"]
            ], // Ordenar por la segunda columna (fecha_aprobacion)
            "columnDefs": [{
                    "type": "date",
                    "targets": 1
                } // Indicar que es una columna de fecha
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "nombre"
                },
                {
                    "data": "fecha_aprobacion",
                    "render": function(data, type, row) {
                        return data ? data.split(' ')[0] : '';
                    }
                },
                {
                    "data": "frecuencia",
                    "defaultContent": "-"
                },
                {
                    "data": "empresa_compania"
                },
                {
                    "data": "planta_instalacion"
                },
                {
                    "data": "costo_total"
                },
                {
                    "data": "estado",
                    "render": function(data, type, row) {
                        if (data == 1) return 'Programado';
                        if (data == 2) return 'En proceso';
                        return 'Por Programar';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';

                        if (!row.estado) {
                            buttons += `
                            <button type="button" class="btn action-btn btn-sm programar" data-id='${row.id_cotizacion}' data-idservicio="${row.id_coti_servicio}" data-bs-toggle="tooltip" title="Programar">
                                <i class="bi bi-pass-fill"></i>
                            </button>`;
                        } else if (row.estado == 1) {
                            buttons += `
                        <button type="button" class="btn action-btn btn-sm btn-sm edit-btn" data-id='${row.id_cotizacion}' data-idservicio="${row.id_coti_servicio}" data-bs-toggle="tooltip" title="Editar">
                            <i class="bi bi-pencil-square" style="color: white;"></i>
                        </button>
                        <button type="button" class="btn action-btn btn-sm btn-sm delete" data-id='${row.id_servicio}' data-bs-toggle="tooltip" title="Eliminar">
                            <i class="bi bi-trash3-fill" style="color: white;"></i>
                        </button>`;
                        }
                        if (row.estado == 2) {
                            buttons += `<button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id_cotizacion}' data-idservicio="${row.id_coti_servicio}" data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-pencil-square" style="color: white;"></i>
                            </button>`;
                            buttons += `<button type="button" class="btn action-btn btn-sm edit-change" data-id='${row.id_servicio}' data-idservicio="${row.id_coti_servicio}" data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-sign-stop"></i></button>`;
                        }

                        if (row.propuesta_pdf) {
                            buttons += `<a class="btn action-btn btn-sm btn-sm" href="{{ env('APP_URL') }}/storage/${row.propuesta_pdf}">
                                <i class="bi bi-file-earmark-pdf"></i></a>`;
                        }
                        return buttons;
                    }
                }
            ]
        });

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange, #empresaFiltro, #estado').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambia el rango de fechas
        });

        $(document).on('click', '.programar', function(e) {
            let id = $(this).data('id');
            let idservicio = $(this).data('idservicio');
            $.get(`{{ env('APP_URL') }}/servicios/show/cotizacion/${id}/${idservicio}`,
                function(data, textStatus, jqXHR) {
                    $('#id_cotizacion').val(id);
                    $('#id_servicio_coti').val(idservicio);
                    $('#cotizacionNumero').val(data.cotizacion.cotizacion_numero);
                    $('#servicio_realizar').val(data.servicio.nombre);
                    $('#empresa').val(data.cotizacion.empresa_compania);
                    $('#planta').val(data.cotizacion.planta_instalacion);
                    $('#contacto').val(data.cotizacion.contacto);
                    $('#correo').val(data.cotizacion.correo);
                    $('#empresa_compania').val(data.cotizacion.empresa_compania);
                    $('#planta_instalacion').val(data.cotizacion.planta_instalacion);
                    let opt = '';
                    $.each(data.empleados, function(i, v) {
                        opt += `<option value="${v.nombre_completo}">${v.nombre_completo}</option>`;
                    });
                    $('#responsable').html(opt);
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
            function calcularDiasDiferencia() {
                const fechaProgramada = new Date(document.getElementById('fecha_programada').value);
                const fechaFinaliza = new Date(document.getElementById('fecha_finaliza').value);

                // Verificar que ambas fechas están seleccionadas
                if (!isNaN(fechaProgramada.getTime()) && !isNaN(fechaFinaliza.getTime())) {
                    const diferenciaTiempo = fechaFinaliza - fechaProgramada;
                    const diferenciaDias = diferenciaTiempo / (1000 * 3600 * 24); // Convertir a días

                    // Mostrar la diferencia de días
                    document.getElementById('dias_servicio').value = diferenciaDias;
                }
            }

            // Escuchar cambios en las fechas
            document.getElementById('fecha_programada').addEventListener('change', calcularDiasDiferencia);
            document.getElementById('fecha_finaliza').addEventListener('change', calcularDiasDiferencia);

            // Crear o editar cotizacionForm
            $('#cotizacionForm').on('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: "¿Está seguro?",
                    text: "¿Desea aprobar la cotización?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Sí, aprobar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let url = `{{ env('APP_URL') }}/servicios`;

                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: {
                                _token: token,
                                id_cotizacion: $('#id_cotizacion').val(),
                                id_servicio_coti: $('#id_servicio_coti').val(),
                                fecha_programada: $('#fecha_programada').val(),
                                fecha_finaliza: $('#fecha_finaliza').val(),
                                dias_servicio: $('#dias_servicio').val(),
                                frecuencia: $('#frecuencia').val(),
                                responsable: $('#responsable').val(),
                                empresa: $('#empresa').val(),
                                planta: $('#planta').val(),
                            },
                            success: function(response) {
                                $('#cotizacionModal').modal('hide');
                                tabla.ajax.reload();

                                Swal.fire({
                                    title: "¡Aprobado!",
                                    text: "La cotización ha sido aprobada correctamente.",
                                    icon: "success",
                                    confirmButtonColor: "#3085d6"
                                });
                            },
                            error: function(error) {
                                console.log(error);
                                Swal.fire({
                                    title: "Error",
                                    text: "Hubo un problema al aprobar la cotización.",
                                    icon: "error",
                                    confirmButtonColor: "#d33"
                                });
                            }
                        });
                    }
                });
            });

            $(document).on('click', '.edit-btn', function(e) {
                let id = $(this).data('id');
                let idservicio = $(this).data('idservicio');
                $.ajax({
                    url: `{{ env('APP_URL') }}/servicios/${id}/${idservicio}`,
                    type: 'GET',
                    success: function(cotizacion) {
                        $('#id_cotizacion').val(id);
                        $('#id_servicio_coti').val(idservicio);
                        let servicio = cotizacion.servicio;
                        let responsable = '';
                        $.each(servicio.servicio, function(i, v) {
                            if (v.id_servicio_coti == idservicio) {
                                $('#fecha_programada').val(v.fecha_programada);
                                $('#fecha_finaliza').val(v.fecha_finaliza);
                                $('#frecuencia').val(v.frecuencia);
                                $('#dias_servicio').val(v.dias_servicio);
                                responsable = v.responsable;
                            }
                        });
                        $('#cotizacionNumero').val(servicio.cotizacion_numero);

                        $('#servicio_realizar').val(cotizacion.servicios.nombre);
                        $('#empresa').val(servicio.empresa_compania);
                        $('#planta').val(servicio.planta_instalacion);
                        $('#contacto').val(servicio.contacto);
                        $('#correo').val(servicio.correo);
                        $('#empresa_compania').val(servicio.empresa_compania);
                        $('#planta_instalacion').val(servicio.planta_instalacion);
                        let opt = '';
                        $.each(cotizacion.empleados, function(i, v) {
                            opt +=
                                `<option value="${v.nombre_completo}">${v.nombre_completo}</option>`;
                        });
                        $('#responsable').html(opt);

                        $('#responsable').val(responsable).trigger(
                            'change');
                        $('#cotizacionModalLabel').text('Aprobar y Programar');
                        $('#cotizacionModal').modal('show');
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al cargar los datos del residuo');
                    }
                });
            });

            $(document).on('click', '.edit-change', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea Finalizar el servicio?",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Confirmar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/servicio/change/estado/${id}`,
                            type: 'GET',
                            success: function(response) {
                                Swal.fire({
                                    title: "Finalizado!",
                                    text: "Registro finalizado correctamente.",
                                    icon: "success"
                                });
                                tabla.ajax.reload();
                            },
                            error: function(error) {
                                tabla.ajax.reload();
                                alert('Error al eliminar el residuo');
                            }
                        });
                    }
                });
            });

            $(document).on('click', '.delete', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar la Programación?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/servicios/${id}`,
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

        // Obtener referencias a los campos de fecha
        const fechaProgramada = document.getElementById('fecha_programada');
        const fechaFinaliza = document.getElementById('fecha_finaliza');

        // Función para actualizar el mínimo y validar la fecha de fin
        function actualizarMinFechaFinaliza() {
            if (fechaProgramada.value) {
                // Establecer el mínimo permitido en fecha final
                fechaFinaliza.min = fechaProgramada.value;

                // Validar si la fecha de fin cumple con el mínimo
                if (fechaFinaliza.value && fechaFinaliza.value < fechaProgramada.value) {
                    alert('La fecha de fin no puede ser menor a la fecha programada.');
                    fechaFinaliza.value = ''; // Vaciar el campo de fecha final
                }
            }
        }

        // Escuchar cambios en la fecha programada
        fechaProgramada.addEventListener('change', actualizarMinFechaFinaliza);

        // Escuchar cambios en la fecha final
        fechaFinaliza.addEventListener('change', actualizarMinFechaFinaliza);

        // Validar cuando la página se carga si la fecha programada ya está configurada
        window.addEventListener('load', actualizarMinFechaFinaliza);


        document.addEventListener("DOMContentLoaded", function() {
            let fechaInput = document.getElementById("fecha_programada");
            let hoy = new Date();
            hoy.setDate(hoy.getDate() - 1); // Restar un día a la fecha actual
            let minDate = hoy.toISOString().split("T")[0];
            fechaInput.setAttribute("min", minDate);
        });

        $('#empresa').change(function() {
            let selectedOption = $(this).find('option:selected');
            let dataId = selectedOption.data('id');
            $.get("{{ route('cotizacion.getPlanta') }}", {
                    id: dataId
                },
                function(data, textStatus, jqXHR) {
                    let opt = '<option value="">--Elegir--</option>';
                    $.each(data, function(i, v) {
                        opt +=
                            `<option value="${v.denominacion_planta}">${v.denominacion_planta}</option>`;
                    });
                    $('#planta').html(opt);
                },
            );
        });

        $('#planta').change(function() {
            let selectedOption = $(this).val();
            $.get("{{ route('servicios.getEmpleadosPlanta') }}", {
                    planta: selectedOption
                },
                function(data, textStatus, jqXHR) {
                    let opt = '';
                    $.each(data, function(i, v) {
                        opt += `<option value="${v.nombre_completo}">${v.nombre_completo}</option>`;
                    });
                    $('#responsable').html(opt);
                },
            );
        });
    </script>
@endsection
