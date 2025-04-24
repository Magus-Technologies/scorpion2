@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">COTIZACIONES</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Solicitud de Cotización</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button type="button" class="btn btn-primary" id="cotizacionAdd">
                                        Generar Cotización
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="grupo">Grupo/Organización</label>
                                        <select class="form-control" name="empresa" id="empresa">
                                            <option value="">Todos</option>
                                            @foreach ($organizaciones as $organizacion)
                                                <option data-id="{{ $organizacion->id }}"
                                                    value="{{ $organizacion->razon_social }}">
                                                    {{ $organizacion->razon_social }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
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
                                            <th class="emcabezado">Planta / Instalación </th>
                                            <th class="emcabezado">Solicitado</th>
                                            <th class="emcabezado">Asignado a</th>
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
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cotizacionModalLabel">Solicitud de Cotización</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="cotizacionForm">
                    <div class="modal-body">
                        <input type="text" id="residuoId" hidden>
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">INFORMACIÓN
                                        GENERAL</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false"
                                        tabindex="-1">SERVICIO(S) A COTIZAR</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="cotizacionNumero" class="form-label">Cotización Nro.</label>
                                            <input type="text" class="form-control" id="cotizacionNumero"
                                                value="" readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="gestorComercial" class="form-label">Gestor comercial <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control" id="gestorComercial" required>
                                                @foreach ($empleados as $empleado)
                                                    <option value="{{ $empleado->nombre_completo }}">
                                                        {{ $empleado->nombre_completo }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="empresa" class="form-label">RUC <span
                                                    class="text-danger">*</span></label>
                                            {{-- <input type="text" class="form-control" id="empresaC" required> --}}
                                            {{-- <select class="form-control" name="empresaC" id="empresaC" required>
                                                <option value="">--Elegir--</option>
                                                @foreach ($empresas as $empresa)
                                                    <option data-id="{{ $empresa->id }}"
                                                        value="{{ $empresa->razon_social }}">
                                                        {{ $empresa->razon_social }}</option>
                                                @endforeach
                                            </select> --}}
                                            <div class="input-group">
                                                <input type="text" class="form-control documento" id="empresaC" name="empresaC"
                                                    required>
                                                <button class="btn btn-primary mt-2y search-btn" type="button" data-tipo="ruc"
                                                    data-razon="planta" data-dirreccion="direccion_empresa">
                                                    <i class="bi bi-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="planta" class="form-label">Razón Social<span
                                                    class="text-danger">*</span></label>
                                            {{-- <select class="form-control" name="planta" id="planta" required>

                                            </select> --}}
                                            <input class="form-control" name="planta" id="planta" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="contacto" class="form-label">Contacto</label>
                                            <input type="text" class="form-control" id="contacto">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="correo" class="form-label">Correo</label>
                                            <input type="email" class="form-control" id="correo">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="telefono" class="form-label">Teléfono</label>
                                            <input type="tel" class="form-control" id="telefono">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="asignarTarea" class="form-label">Asignar tarea a <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control" id="asignarTarea">
                                                @foreach ($empleados as $empleado)
                                                    <option value="{{ $empleado->nombre_completo }}">
                                                        {{ $empleado->nombre_completo }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="row">
                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-10">
                                                <label for="nuevoUsuario" class="form-label">Agregar Servicio</label>
                                                <select class="form-control" id="servicio">
                                                    @foreach ($servicios as $servicio)
                                                        <option value="{{ $servicio->actividad }}"
                                                            data-id='{{ $servicio->id }}'>{{ $servicio->actividad }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="botonAgregarUsuario" class="form-label">&nbsp;</label>
                                                <button type="button" class="btn btn-primary w-100"
                                                    id="botonAgregarUsuario">+</button>
                                            </div>
                                        </div>

                                        <!-- Tabla para listar usuarios -->
                                        <div class="table-responsive">
                                            <table class="table mt-3">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center;">Servicio</th>
                                                        <th style="text-align: center;">Detalle</th>
                                                        <th style="text-align: center;">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tablaUsuarios">
                                                    <!-- Aquí se agregarán los usuarios -->
                                                </tbody>
                                            </table>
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

    <div class="modal fade" id="servicioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="servicioModalLabel">Servicios</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Servicio</th>
                                    <th scope="col">Detalle</th>
                                    <th scope="col">Estado</th>
                                </tr>
                            </thead>
                            <tbody id="body_servicio">

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
                    "data": "planta_instalacion"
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
                        else if (row.estado == 3) estado = 'En proceso';
                        else if (row.estado == 4) estado = 'Ejecutado';

                        let classEstado = (diferenciaDias > 7) ? 'text-danger' : '';
                        return `<span class="${classEstado}">${estado}</span>`;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (row.estado == 1) {
                            buttons += `
                                <button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil-square" style="color: white;"></i>
                                </a>
                                <button type="button" class="btn action-btn btn-sm delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                    <i class="bi bi-trash3-fill" style="color: white;"></i>
                                </button>`;
                        }
                        buttons += `<a type="button" class="btn action-btn btn-sm servicios-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Servicios">
                                    <i class="bi bi-eye-fill"></i>
                                </button>`;

                        if (row.propuestas_pdf && row.propuestas_pdf.length && row.propuestas_pdf[0] !==
                            null) {
                            buttons += `<a href="{{ env('APP_URL') }}/storage/${row.propuestas_pdf[0]}" class="btn action-btn btn-sm"  data-bs-toggle="tooltip" title="Propuesta PDF">
                                    <i class="bi bi-file-pdf-fill"></i>
                                </a>`;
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

        $('#cotizacionAdd').on('click', function() {
            $.get("{{ route('cotizaciones.getCodigoCotizacion') }}",
                function(data, textStatus, jqXHR) {
                    $('#cotizacionForm')[0].reset();
                    $('#tablaUsuarios').empty();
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

                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/cotizaciones/${id}` :
                    '{{ env('APP_URL') }}/cotizaciones';
                let method = id ? 'PUT' : 'POST';

                let servicios = [];

                $('#tablaUsuarios tr[data-id]').each(function() {
                    let id = $(this).data('id');
                    let nombre = $(this).find('td:first').text();
                    let detalle = $(this).find('td').eq(1).find('input').val();
                    servicios.push({
                        id: id,
                        nombre: nombre,
                        detalle: detalle
                    });
                });

                if (!servicios.length > 0) {
                    Swal.fire({
                        title: "Requerido",
                        text: "Necesita asignar al menos un servicio.",
                        icon: "info"
                    });
                    return false;
                }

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
                        asignar_tarea_a: $('#asignarTarea').val(),
                        servicios: servicios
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
                        $('#residuoId').val(id);
                        $('#cotizacionNumero').val(cotizacion.cotizacion_numero);
                        $('#gestorComercial').val(cotizacion.gestor_comercial);
                        $('#empresaC').val(cotizacion.empresa_compania);

                        $('#empresaC').trigger('change');

                        $('#planta').val(cotizacion.planta_instalacion);
                        $('#contacto').val(cotizacion.contacto);
                        $('#correo').val(cotizacion.correo);
                        $('#telefono').val(cotizacion.telefono);
                        $('#asignarTarea').val(cotizacion.asignar_tarea_a);

                        $('#tablaUsuarios').empty();

                        $.each(cotizacion.servicios, function(i, v) {
                            addPersonal(v.id, v.nombre, v.descripcion, true);
                        });

                        $('#cotizacionModalLabel').text('Editar Cotización');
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

            $(document).on('click', '.aprobarCotizacion', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea aprobar la Cotización?",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Aprobar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ route('cotizaciones.updateEstado') }}`,
                            type: 'PUT',
                            data: {
                                _token: token,
                                id: id
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Aprobado!",
                                    text: "Cotizacion Aprobado correctamente.",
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

            $('#empresaC').change(function() {
                let selectedOption = $(this).find('option:selected');
                let dataId = selectedOption.data('id');
                $.get("{{ route('cotizacion.getPlanta') }}", {
                        id: dataId
                    },
                    function(data, textStatus, jqXHR) {
                        let opt = '';
                        $.each(data, function(i, v) {
                            opt +=
                                `<option value="${v.denominacion_planta}">${v.denominacion_planta}</option>`;
                        });
                        $('#planta').html(opt);
                    },
                );
            });

            $('#botonAgregarUsuario').on('click', function() {
                const nuevoServicio = $('#servicio').val().trim();
                const id = $('#servicio option:selected').data('id');

                if (nuevoServicio) {
                    // Verificar si el usuario ya está en la tabla
                    let existeUsuario = false;
                    $('#tablaUsuarios tr').each(function() {
                        const valorExistente = $(this).find('td:first')
                            .text(); // Obtener el valor de la primera celda
                        if (valorExistente === nuevoServicio) {
                            existeUsuario = true;
                            return false; // Salir del bucle si encuentra coincidencia
                        }
                    });

                    if (!existeUsuario) {
                        // Crear una nueva fila para la tabla si no está repetido
                        const fila = addPersonal(id, nuevoServicio);
                    } else {
                        alert('El usuario ya está asignado en la lista.');
                    }
                } else {
                    alert('Por favor, ingresa un nombre de usuario.');
                }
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

        function addPersonal(id, nuevoServicio, detalle = '') {

            let existeUsuario = false;
            $('#tablaUsuarios tr').each(function() {
                const valorExistente = $(this).find('td:first')
                    .text(); // Obtener el valor de la primera celda
                if (valorExistente === nuevoServicio) {
                    existeUsuario = true;
                    return false; // Salir del bucle si encuentra coincidencia
                }
            });
            if (!existeUsuario) {
                fila = `<tr data-id='${id}'>
                        <td>${nuevoServicio}</td>
                        <td><input class="form-control" type="text" value="${detalle}"></td>
                        <td>
                            <button class="btn action-btn btn-sm btnEliminar"><i class="bi bi-trash3-fill" style="color: white;"></i></button>
                        </td>
                    </tr>`;
                // Agregar la fila a la tabla
                $('#tablaUsuarios').append(fila);
                $('#servicio').val(''); // Limpiar el input

                // Agregar evento de eliminar
                $('.btnEliminar').last().on('click', function() {
                    $(this).closest('tr').remove();
                });
            }

        }

        $('.search-btn').on('click', function() {
            // Obtener el valor del input correspondiente al botón clickeado
            let documento = $(this).siblings('.documento').val();

            if (!documento) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo Vacío',
                    text: 'Por favor, ingrese el DNI.'
                });
                return;
            }

            // Mostrar mensaje de carga sin temporizador
            Swal.fire({
                title: 'Buscando...',
                html: 'Por favor, espere.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading(); // Mostrar el indicador de carga
                }
            });

            let ruta = '{{ route('apidocumento.ruc') }}';

            $.ajax({
                url: ruta,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    documento: documento
                },
                success: function(response) {
                    Swal.close(); // Cerrar el mensaje de carga cuando la solicitud sea exitosa
                    if (response) {
                        $('#planta').val(response.razonSocial);
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Datos no encontrados',
                            text: 'No se encontraron datos para el DNI proporcionado.'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close(); // Cerrar el mensaje de carga si hay un error
                    console.error('Error:', xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al buscar el DNI.'
                    });
                }
            });
        });
    </script>
@endsection
