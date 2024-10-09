@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">SERVICIOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Lista de Servicios</div>
                                <div class="card-tools">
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
                                            <th class="emcabezado">Servicios</th>
                                            <th class="emcabezado">Fecha de contrato</th>
                                            <th class="emcabezado">Frecuencia</th>
                                            <th class="emcabezado">Cliente</th>
                                            <th class="emcabezado">Ubicación (planta / instalación)</th>
                                            <th class="emcabezado">Importe S/.</th>
                                            <th class="emcabezado">Ver documento</th>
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

    <div class="modal fade" id="cotizacionModal" tabindex="-1" aria-labelledby="cotizacionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cotizacionModalLabel">Formulario de Cotización</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="cotizacionForm">
                        <input type="text" id="id_cotizacion" hidden>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="cotizacionNumero" class="form-label">Cotización Nro.</label>
                                <input type="text" class="form-control" id="cotizacionNumero" value="" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="gestorComercial" class="form-label">Fecha programada<span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_programada" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="planta" class="form-label">Fecha fin<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="fecha_finaliza" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="dias_servicio" class="form-label">Días de servicio</label>
                                <input type="number" class="form-control" id="dias_servicio" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="frecuencia" class="form-label">Frecuencia:</label>
                                <select class="form-control" name="frecuencia" id="frecuencia">
                                    <option value="Diario">Diario</option>
                                    <option value="Interdiario">Interdiario</option>
                                    <option value="Semanal">Semanal</option>
                                    <option value="Quincenal">Quincenal</option>
                                    <option value="Mensual">Mensual</option>
                                    <option value="Trimestral">Trimestral</option>
                                    <option value="Semestral">Semestral</option>
                                    <option value="Anual">Anual</option>
                                    <option value="Otros">Otros</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="servicio_realizar" class="form-label">Servicio a realizar</label>
                                <input type="text" class="form-control" id="servicio_realizar" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="servicio" class="form-label">Responsable del servicio<span
                                        class="text-danger">*</span></label>
                                {{-- <input type="text" class="form-control" id="responsable" required> --}}
                                <select class="form-control" id="responsable"></select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="empresa" class="form-label">Empresa / Compañía</label>
                                <input type="text" class="form-control" id="empresa" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="planta" class="form-label">Planta / Instalación<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="planta" readonly>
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
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Programar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ordenModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Vehiculo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="OrdenForm">
                    @csrf
                    <input type="text" id="id_orden" hidden>
                    <div class="modal-body">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill"
                                        href="#line-home" role="tab" aria-controls="pills-home"
                                        aria-selected="true">Datos</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false"
                                        tabindex="-1">Personal Asignado</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-seguros"
                                        role="tab" aria-controls="pills-seguros" aria-selected="false"
                                        tabindex="-1">Lugares</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-seguros"
                                        role="tab" aria-controls="pills-seguros" aria-selected="false"
                                        tabindex="-1">Análisis de riesgos</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="cotizacionNumero" class="form-label">Orden de trabajo
                                                    No.</label>
                                                <input type="text" class="form-control" id="ordenNumero"
                                                    value="" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="gestorComercial" class="form-label">Fecha de ejecución<span
                                                        class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="fecha_ejecucion"
                                                    value="{{ now()->format('Y-m-d') }}" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="planta" class="form-label">Hora de inicio<span
                                                        class="text-danger">*</span></label>
                                                <input type="time" class="form-control" id="hora_inicio" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="empresa" class="form-label">Empresa / Compañía</label>
                                                <input type="text" class="form-control" id="empresaO" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="planta" class="form-label">Planta / Instalación<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="plantaO" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="servicioE" class="form-label">Servicio a ejecutar:</label>
                                                <input type="text" class="form-control" id="servicioO" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Correo" class="form-label">Detalle del servicio</label>
                                                <input type="text" class="form-control" id="detalleO" readonly>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="servicioE" class="form-label">Supervisor / responsable</label>
                                                <select class="form-control" id="supervisor_responsable">
                                                    @foreach ($supervisores as $supervisor)
                                                        <option value="{{ $supervisor->nombre }}">{{ $supervisor->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Correo" class="form-label">Vehículo asignado</label>
                                                <select class="form-control" id="vehiculo_asignado">
                                                    @foreach ($vehiculos as $vehiculo)
                                                        <option value="{{ $vehiculo->placa }}">{{ $vehiculo->placa }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="servicioE" class="form-label">Líder de la actividad</label>
                                                <select class="form-control" id="lider_activdad">
                                                    @foreach ($supervisores as $supervisor)
                                                        <option value="{{ $supervisor->nombre }}">{{ $supervisor->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="row">
                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-8">
                                                <label for="nuevoUsuario" class="form-label">Agregar Usuario</label>
                                                <select class="form-control" id="nuevoUsuario">
                                                    @foreach ($supervisores as $supervisor)
                                                        <option data-rol="{{ $supervisor->rol }}"
                                                            value="{{ $supervisor->nombre }}">
                                                            {{ $supervisor->nombre }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="botonAgregarUsuario" class="form-label">&nbsp;</label>
                                                <button type="button" class="btn btn-primary w-100"
                                                    id="botonAgregarUsuario">Agregar
                                                    Usuario</button>
                                            </div>
                                        </div>

                                        <!-- Tabla para listar usuarios -->
                                        <table class="table mt-3">
                                            <thead>
                                                <tr>
                                                    <th>Nombre del Usuario</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tablaUsuarios">
                                                <!-- Aquí se agregarán los usuarios -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-seguros" role="tabpanel"
                                    aria-labelledby="line-seguros-tab">
                                    <div class="row">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
                "url": '{{ route('servicios.getAll') }}',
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
                    "data": "servicio_cotizar"
                },
                {
                    "data": "fecha_aprobacion"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row && row.servicio && row.servicio.length > 0) {
                            return row.servicio[0].frecuencia;
                        } else {
                            return '-';
                        }
                    }
                },
                {
                    "data": "empresa_compania"
                },
                {
                    "data": "planta_instalacion"
                },
                {
                    "data": "propuestas_economicas[0].costo_total"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `<a class="btn btn-primary" href="{{ env('APP_URL') }}/storage/${row.propuestas_economicas[0].propuesta_pdf}">
                            <i class="bi bi-file-earmark-pdf"></i></a>`;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let estado = 'Por Programar';
                        if ((row.servicio).length) {
                            estado = 'Programado'
                        }
                        return estado;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (!(row.servicio).length) {
                            buttons += `
                                <button type="button" class="btn action-btn edit-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil-square" style="color: white;"></i>
                                </button>
                                <button type="button" class="btn action-btn delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                    <i class="bi bi-trash3-fill" style="color: white;"></i>
                                </button>
                                <button type="button" class="btn action-btn programar" data-id='${row.id}' data-bs-toggle="tooltip" title="Programar">
                                    <i class="bi bi-pass-fill"></i>
                                </button>`;
                        } else {
                            buttons += `
                            <button type="button" class="btn action-btn generarOt" data-id='${row.id}' data-bs-toggle="tooltip" title="Genarar OT">
                                <i class="bi bi-file-earmark-fill"></i>
                            </button>`;
                        }

                        // if (row.estado == 2) {
                        //     buttons += `
                    //     <button type="button" class="btn action-btn aprobarCotizacion" data-id='${row.id}' data-bs-toggle="tooltip" title="Aprobar cotización">
                    //         <i class="bi bi-file-earmark-fill"></i>
                    //     </button>`;
                        // }
                        return buttons;
                    }
                },
            ]
        });

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambia el rango de fechas
        });

        $(document).on('click', '.programar', function(e) {
            let id = $(this).data('id');
            $.get(`{{ env('APP_URL') }}/servicios/show/cotizacion/${id}`,
                function(data, textStatus, jqXHR) {
                    $('#id_cotizacion').val(id);
                    $('#cotizacionNumero').val(data.cotizacion.cotizacion_numero);
                    $('#servicio_realizar').val(data.cotizacion.servicio_cotizar);
                    $('#empresa').val(data.cotizacion.empresa_compania);
                    $('#planta').val(data.cotizacion.planta_instalacion);
                    $('#contacto').val(data.cotizacion.contacto);
                    $('#correo').val(data.cotizacion.correo);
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

                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/cotizaciones/${id}` :
                    '{{ env('APP_URL') }}/servicios';
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: {
                        _token: token,
                        id_cotizacion: $('#id_cotizacion').val(),
                        fecha_programada: $('#fecha_programada').val(),
                        fecha_finaliza: $('#fecha_finaliza').val(),
                        dias_servicio: $('#dias_servicio').val(),
                        frecuencia: $('#frecuencia').val(),
                        responsable: $('#responsable').val()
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

            $(document).on('click', '.generarOt', function(e) {
                let id = $(this).data('id');
                $.get("{{ route('orden.getDetalleOrden') }}", {
                        id: id
                    },
                    function(data, textStatus, jqXHR) {
                        $('#ordenNumero').val(data.codigo);
                        $('#empresaO').val(data.cotizacion.empresa_compania);
                        $('#plantaO').val(data.cotizacion.planta_instalacion);
                        $('#servicioO').val(data.cotizacion.servicio_cotizar);
                        $('#detalleO').val(data.cotizacion.detalle_servicio);
                        $('#ordenModal').modal('show');
                    },
                );
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const botonAgregarUsuario = document.getElementById('botonAgregarUsuario');
            const nuevoUsuarioInput = document.getElementById('nuevoUsuario');
            const tablaUsuarios = document.getElementById('tablaUsuarios');

            botonAgregarUsuario.addEventListener('click', function() {
                const nuevoUsuario = nuevoUsuarioInput.value.trim();

                if (nuevoUsuario) {
                    // Crear una nueva fila para la tabla
                    const fila = document.createElement('tr');
                    fila.innerHTML = `
                <td>${nuevoUsuario}</td>
                <td>
                    <button class="btn btn-danger btn-sm btnEliminar">Eliminar</button>
                </td>
            `;

                    // Agregar la fila a la tabla
                    tablaUsuarios.appendChild(fila);
                    nuevoUsuarioInput.value = ''; // Limpiar el input

                    // Agregar evento de eliminar
                    const btnEliminar = fila.querySelector('.btnEliminar');
                    btnEliminar.addEventListener('click', function() {
                        fila.remove(); // Eliminar la fila
                    });
                } else {
                    alert('Por favor, ingresa un nombre de usuario.');
                }
            });
        });
    </script>
@endsection
