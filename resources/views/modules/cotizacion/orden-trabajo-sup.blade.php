@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">ÓRDENES DE TRABAJO SUPERVISIÓN</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Lista de Ordenes de Trabajo</div>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-primary generarOt" data-bs-toggle="tooltip"
                                        title="Generar OT">
                                        Agregar
                                    </button>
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
                                        <label for="daterange">Grupo / Organización</label>
                                        <select name="empresa" id="grupo" class="form-control">
                                            <option value="">Todos</option>
                                            @foreach ($empresas as $empresa)
                                                <option value="{{ $empresa->razon_social }}">
                                                    {{ $empresa->razon_social }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="daterange">Empresa/Compañía</label>
                                        <select name="empresa" id="empresa" class="form-control">
                                            <option value="">Todos</option>
                                            @foreach ($empresas as $empresa)
                                                <option value="{{ $empresa->razon_social }}">
                                                    {{ $empresa->razon_social }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="daterange">Estado</label>
                                        <select name="estado" id="estado" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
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
                                            <th class="emcabezado">Fecha programada</th>
                                            <th class="emcabezado">Tipo</th>
                                            <th class="emcabezado">Responsable</th>
                                            <th class="emcabezado">Sede / Planta</th>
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

    <div class="modal fade" id="ordenModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Orden Trabajo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="OrdenForm">
                    @csrf
                    <input type="text" id="id_orden" hidden>
                    <input type="text" id="id_cotizacion" hidden>
                    <input type="text" id="id_servicio" hidden>
                    <div class="modal-body">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">Datos</a>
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
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill"
                                        href="#line-controles" role="tab" aria-controls="pills-controles"
                                        aria-selected="false" tabindex="-1">Análisis de riesgos</a>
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
                                                <label for="empresa" class="form-label">Empresa / Compañía</label>
                                                <select class="form-control" id="empresaO">
                                                    <option value="">--Elegir--</option>
                                                    @foreach ($empresas as $empresa)
                                                        <option data-id="{{ $empresa->id }}"
                                                            value="{{ $empresa->razon_social }}">
                                                            {{ $empresa->razon_social }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="planta" class="form-label">Planta / Instalación<span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control" name="plantaO" id="plantaO"></select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="cotizacionNumero" class="form-label">Servicio</label>
                                                <select class="form-control" name="serviciopt" id="serviciopt">
                                                    <option value="">--Elegir--</option>
                                                    @foreach ($serviciosEmpresa as $servicio)
                                                        {{-- <option data-id="{{ $servicio->id }}"
                                                            data-idcoti="{{ $servicio->cotizacion->id }}"
                                                            data-idservicio="{{ $servicio->id_servicio_coti }}"
                                                            value="{{ $servicio->servicio->id_servicio }}">
                                                            {{ $servicio->cotizacion->cotizacion_numero }} /
                                                            {{ $servicio->servicio->nombre }}</option> --}}
                                                        <option value="{{ $servicio->nombre }}">
                                                            {{ $servicio->nombre }} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="gestorComercial" class="form-label">Tipo de Servicio<span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control" id="tipo_servicio">
                                                    <option value="Interno">Interno</option>
                                                    <option value="Externo">Externo</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div style="display: none;" class="form-group col-md-6">
                                                <label for="planta" class="form-label">Turno:<span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control" name="turno" id="turno">
                                                    <option value="Dia">Dia</option>
                                                    <option value="Noche">Noche</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="gestorComercial" class="form-label">Fecha de ejecución<span
                                                        class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="fecha_ejecucion"
                                                    value="{{ now()->format('Y-m-d') }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="planta" class="form-label">Hora de inicio<span
                                                        class="text-danger">*</span></label>
                                                <input type="time" class="form-control" id="hora_inicio"
                                                    value="07:00" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="servicioE" class="form-label">Supervisor / responsable</label>
                                                <select class="form-control" id="supervisor_responsable">

                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Correo" class="form-label">Vehículo asignado</label>
                                                <select class="form-control" id="vehiculo_asignado">
                                                    <option value="">--Elegir--</option>
                                                    @foreach ($vehiculos as $vehiculo)
                                                        <option value="{{ $vehiculo->placa }}">{{ $vehiculo->placa }}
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
                                        <div class="row align-items-center mb-3 ">
                                            <div class="form-group col-md-6">
                                                <label for="servicioE" class="form-label">Líder de la actividad</label>
                                                <select class="form-control" id="lider_activdad">

                                                </select>
                                            </div>
                                        </div>
                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-10">
                                                <label for="nuevoUsuario" class="form-label">Personal Operativo</label>
                                                <select class="form-control" id="nuevoUsuario">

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
                                                        <th style="text-align: center;">Personal Asignado</th>
                                                        <th style="text-align: center;">Cargo</th>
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
                                <div class="tab-pane fade" id="line-seguros" role="tabpanel"
                                    aria-labelledby="line-seguros-tab">
                                    <div class="row">
                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-10">
                                                <label for="nuevoPunto" class="form-label">Clasificación</label>
                                                <select class="form-control" id="clasificacion">
                                                    <option value="">--Elegir--</option>
                                                    @foreach ($clasificaciones as $clasi)
                                                        <option value="{{ $clasi->nombre }}">
                                                            {{ $clasi->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-8">
                                                <label for="nuevoPunto" class="form-label">Lista de lugares</label>
                                                <select class="form-control" id="nuevoPunto">

                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="botonAgregarUsuario" class="form-label">&nbsp;</label>
                                                <button type="button" class="btn btn-primary w-100"
                                                    id="botonAgregarPunto">+</button>
                                            </div>
                                        </div>

                                        <!-- Tabla para listar usuarios -->
                                        <table class="table mt-3">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center;">Código</th>
                                                    <th style="text-align: center;">Descripción</th>
                                                    <th style="text-align: center;">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tablaPuntos">
                                                <!-- Aquí se agregarán los usuarios -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-controles" role="tabpanel"
                                    aria-labelledby="line-controles-tab">
                                    <div class="row">
                                        <div class="row align-items-center mb-3">
                                            <div class="col-md-10">
                                                <label for="nuevoPunto" class="form-label">Agregar Riesgo</label>
                                                <select class="form-control" id="nuevoRiesgo">
                                                    @foreach ($peligros as $peligro)
                                                        <option data-id="{{ $peligro->id }}"
                                                            data-nombre="{{ $peligro->nombre }}"
                                                            data-tipo="{{ $peligro->tipo }}"
                                                            data-eliminar="{{ $peligro->eliminacion ?? '' }}"
                                                            data-sustituir="{{ $peligro->sustitucion ?? '' }}"
                                                            data-ingenieria="{{ $peligro->ingenieria ?? '' }}"
                                                            data-administrativo="{{ $peligro->administrativo ?? '' }}"
                                                            data-epp="{{ $peligro->epp ?? '' }}"
                                                            value="{{ $peligro->id }}">{{ $peligro->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="botonAgregarUsuario" class="form-label">&nbsp;</label>
                                                <button type="button" class="btn btn-primary w-100"
                                                    id="botonAgregarRiesgo">+</button>
                                            </div>
                                        </div>

                                        <!-- Tabla para listar usuarios -->
                                        <div class="table-responsive">
                                            <table class="table mt-3">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center;">Descripción</th>
                                                        <th colspan="5" style="text-align: center;">MEDIDAS DE CONTROL
                                                        </th>
                                                        <th style="text-align: center;">Acciones</th>
                                                    </tr>
                                                    <tr>
                                                        <th></th>
                                                        <th>ELIMINAR</th>
                                                        <th>SUSTITUIR</th>
                                                        <th>INGENIERÍA</th>
                                                        <th>ADMINISTRATIVOS</th>
                                                        <th>EPP</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tablaRiesgo">
                                                    <!-- Aquí se agregarán los usuarios -->
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="planta" class="form-label">Accion preventiva:<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="accion_preventiva"
                                                    name="accion_preventiva">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="planta" class="form-label">Recomendaciones del
                                                    supervisor<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control"
                                                    id="recomendaciones_supervisor">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn action-btn btn-sm firmarOt" data-bs-toggle="tooltip"
                            title="Firmar OT">
                            <i class="bi bi-file-earmark-richtext"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Agrega este modal en tu HTML -->
    <div id="modalFirma" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Firmar Orden de Trabajo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <canvas id="signatureCanvas" style="border: 1px solid #000; width: 100%; height: 200px;"></canvas>
                </div>
                <div class="modal-footer">
                    <button id="limpiarFirma" class="btn btn-warning">Limpiar</button>
                    <button id="guardarFirma" class="btn btn-success">Guardar Firma</button>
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
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('orden-sup.getAll') }}',
                "data": function(d) {
                    d.fecha_range = $('#daterange').val();
                    d.empresa = $('#empresa').val();
                    d.estado = $('#estado').val();
                    d.grupo = $('#grupo').val();
                },
                "dataSrc": ""
            },
            "order": [
                [1, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "servicio"
                },
                {
                    "data": "fecha_ejecucion"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.tipo_servicio ? row.tipo_servicio : 'Interno';
                    }
                },
                {
                    "data": "supervisor.nombre_completo"
                },
                {
                    "data": "planta"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let estado = 'Por ejecutar';
                        if (row.estado !== '1') {
                            estado = 'En proceso'
                        }
                        return estado;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (row.estado == '1') {
                            buttons += `
                             <button type="button" class="btn btn-sm action-btn btn-sm edit-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-pencil-square" style="color: white;"></i>
                            </button>
                            <button type="button" class="btn btn-sm action-btn btn-sm delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                <i class="bi bi-trash3-fill" style="color: white;"></i>
                            </button>`;
                        } else if (row.estado == '2') {
                            buttons = `<a type="button" href='{{ env('APP_URL') }}/orden-trabajo/pdf/${row.id}' target='_blank' class="btn action-btn btn-sm" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                <i class="bi bi-eye-fill"></i>
                            </a>`;
                        }
                        if (row.firmado == 1) {
                            buttons = `<a type="button" href='{{ env('APP_URL') }}/orden-trabajo/pdf/${row.id}' target='_blank' class="btn action-btn btn-sm" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                <i class="bi bi-eye-fill"></i>
                            </a>`;
                        }
                        return buttons;
                    }
                },
            ]
        });

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange, #empresa, #estado, #grupo').change(function() {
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
            // Crear o editar cotizacionForm
            $('#OrdenForm').on('submit', function(e) {
                e.preventDefault();

                let id = $('#id_orden').val();
                let url = id ? `{{ env('APP_URL') }}/orden-sup/${id}` :
                    '{{ env('APP_URL') }}/orden-sup';
                let method = id ? 'PUT' : 'POST';

                let idsPersonal = [];
                let idsPuntos = [];
                let idsPeligros = [];
                $('#tablaUsuarios tr[data-id]').each(function() {
                    var id = $(this).data('id');
                    idsPersonal.push(id);
                });

                $('#tablaPuntos tr[data-id]').each(function() {
                    var id = $(this).data('id');
                    idsPuntos.push(id);
                });

                $('#tablaRiesgo tr[data-id]').each(function() {
                    var id = $(this).data('id');
                    idsPeligros.push(id);
                });

                $.ajax({
                    url: url,
                    type: method,
                    data: {
                        _token: token,
                        'orden_numero': $('#ordenNumero').val(),
                        'fecha_ejecucion': $('#fecha_ejecucion').val(),
                        'hora_inicio': $('#hora_inicio').val(),
                        'supervisor_responsable': $('#supervisor_responsable').val(),
                        'vehiculo_asignado': $('#vehiculo_asignado').val(),
                        'lider_activdad': $('#lider_activdad').val(),
                        'id_cotizacion': $('#id_cotizacion').val(),
                        'id_servicio': $('#id_servicio').val(),
                        'turno': $('#turno').val(),
                        'accion_preventiva': $('#accion_preventiva').val(),
                        'empresa': $('#empresaO').val(),
                        'planta': $('#plantaO').val(),
                        'servicio': $('#serviciopt').val(),
                        'recomendaciones_supervisor': $('#recomendaciones_supervisor').val(),
                        'idsPersonal': idsPersonal,
                        'idsPuntos': idsPuntos,
                        'idsPeligros': idsPeligros,
                        'tipo_servicio': $('#tipo_servicio').val(),
                    },
                    success: function(response) {
                        $('#ordenModal').modal('hide');
                        Swal.fire({
                            title: "Exito",
                            text: "Guardo correcto",
                            icon: "success"
                        });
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
                    url: `{{ env('APP_URL') }}/orden-sup/${id}`,
                    type: 'GET',
                    success: function(response) {
                        $('#id_orden').val(response.orden.id);
                        //cotizacion
                        $('#ordenNumero').val(response.orden.orden_numero);
                        $('#empresaO').val(response.orden.empresa).trigger('change');
                        $('#plantaO').val(response.orden.planta);
                        get_detalle_empresa(response.idEmpresa, function() {
                            $('#plantaO').val(response.orden.planta).trigger('change');
                        });

                        $('#serviciopt').val(response.orden.servicio).trigger('change');

                        // //orden
                        $('#fecha_ejecucion').val(response.orden.fecha_ejecucion);
                        $('#hora_inicio').val(response.orden.hora_inicio);

                        $('#turno').val(response.orden.turno);
                        $('.firmarOt').attr('data-idpersonal', response.orden.lider_activdad);
                        $('.firmarOt').attr('data-id', response.orden.id);

                        let opt =
                            '<option value="">Seleccione un supervisor</option>'; // Opción por defecto
                        let selected = '';

                        $.each(response.supervisores, function(i, v) {
                            selected = $.trim(response.supervisor.nombre_completo) === $
                                .trim(v
                                    .nombre_completo) ? 'selected' : '';
                            opt +=
                                `<option ${selected} value="${v.id}">${v.nombre_completo}</option>`;
                        });

                        // // Insertar opciones en el select y forzar actualización
                        $('#supervisor_responsable').html(opt).trigger('change');

                        let optlider_activdad = '';
                        $.each(response.empleados, function(i, v) {
                            optlider_activdad +=
                                `<option value="${v.id}">${v.nombre_completo}</option>`;
                        });
                        $('#lider_activdad').html(optlider_activdad);

                        let usuarios = '';
                        $.each(response.empleados, function(i, v) {
                            usuarios +=
                                `<option data-rol="${v.cargo}" data-id='${v.id}' value="${v.nombre_completo}">${v.nombre_completo}</option>`;
                        });
                        $('#nuevoUsuario').html(usuarios);

                        let vehiculo_asignado = '<option value="">--Elegir--</option>';
                        $.each(response.vehiculos, function(i, v) {
                            vehiculo_asignado +=
                                `<option value="${v.id}">${v.placa}</option>`;
                        });
                        $('#vehiculo_asignado').html(vehiculo_asignado);

                        $('#supervisor_responsable').val(response.orden.supervisor_responsable);
                        $('#vehiculo_asignado').val(response.orden.vehiculo_asignado);
                        $('#lider_activdad').val(response.orden.lider_activdad);

                        $('#accion_preventiva').val(response.orden.accion_preventiva);
                        $('#recomendaciones_supervisor').val(response.orden
                            .recomendaciones_supervisor);
                        $('#turno').val(response.orden.turno);

                        $('#tablaUsuarios').empty();
                        $('#tablaPuntos').empty();
                        $('#tablaRiesgo').empty();
                        //personal
                        if (response.orden.personal) {
                            $.each(response.orden.personal, function(i, v) {
                                addPersonal(v.personal.id, v.personal
                                    .nombre_completo, v.personal.cargo);
                            });
                        }

                        //puntos acopio
                        $.each(response.orden.puntos_acopio, function(i, v) {
                            if (v.punto_acopio) {
                                addPuntoAcopio(v.punto_acopio.codigo,
                                    v
                                    .punto_acopio
                                    .lugar);
                            }

                        });

                        if (response.orden.peligros) {
                            $.each(response.orden.peligros, function(i, v) {
                                let peligros = v.peligro.riesgos[0];

                                let eliminacion = peligros?.control_eliminacion
                                    ?.nombre ||
                                    '';
                                let sustitucion = peligros?.control_sustitucion
                                    ?.nombre ||
                                    '';
                                let ingenieria = peligros?.control_ingenieria?.nombre ||
                                    '';
                                let administrativo = peligros?.control_administrativo
                                    ?.nombre || '';

                                let epp = peligros?.control_epp?.nombre || '';
                                addPeligros(v.peligro.id, v.peligro.nombre, v
                                    .peligro
                                    .tipo, eliminacion, sustitucion, ingenieria,
                                    administrativo, epp)
                            });
                        }
                        $('.firmarOt').show();

                        $('#ordenModalLabel').text('Editar Orden Trabajo');
                        $('#ordenModal').modal('show');
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al cargar los datos del residuo');
                    }
                });
            });

            $(document).on('change', '#supervisor_responsable', function(e) {
                e.preventDefault();
                console.log("dddd");
                let id = $(this).data('id');
                let idCoti = $(this).data('idcoti');
                let idPersonal = $(this).val();

                $('.firmarOt').attr('data-id', id);
                $('.firmarOt').attr('data-idcoti', idCoti);
                $('.firmarOt').attr('data-idpersonal', idPersonal);
            });

            $(document).on('click', '.delete', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar la orden?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/orden-sup/${id}`,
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
                $('#OrdenForm')[0].reset(); // Limpiar el formulario
                $('#tablaUsuarios').empty();
                $('#tablaPuntos').empty();
                $('#tablaRiesgo').empty();
                $('#vehiculo_asignado').empty();
                $('#supervisor_responsable').empty('');
                $.get("{{ route('orden-sup.getCodigoOrden') }}",
                    function(response, textStatus, jqXHR) {



                        $('#ordenNumero').val(response);

                        $('#ordenModal').modal('show');
                    },
                );
            });

            // $(document).on('change', '#serviciopt', function(e) {
            //     let selected = $(this).find('option:selected'); // obtener el option seleccionado
            //     let id = selected.data('id');
            //     let idCoti = selected.data('idcoti');
            //     let idServicio = selected.data('idservicio');

            //     $.get("{{ route('orden-sup.getDetalleOrden') }}", {
            //             id: idCoti,
            //             idServicioCoti: id,
            //             idServicio: idServicio
            //         })
            //         .done(function(data) {
            //             // Si todo va bien, llenamos los campos y mostramos el modal
            //             $('#id_servicio').val(id);
            //             $('#id_cotizacion').val(idCoti);
            //             $('#ordenNumero').val(data.codigo);
            //             $('#empresaO').val(data.cotizacion.empresa_compania);
            //             $('#plantaO').val(data.cotizacion.planta_instalacion);
            //             $('#servicioO').val(data.servicio.nombre);
            //             $('#detalleO').val(data.servicio.descripcion);

            //             let opt = '<option value="">Seleccione un supervisor</option>';
            //             let selected = '';
            //             $.each(data.supervisores, function(i, v) {
            //                 selected = $.trim(data.supervisorServicio.responsable) === $.trim(v
            //                     .nombre_completo) ? 'selected' : '';
            //                 opt +=
            //                     `<option ${selected} value="${v.id}">${v.nombre_completo}</option>`;
            //             });

            //             $('#supervisor_responsable')
            //                 .html(opt)
            //                 .attr('data-id', id)
            //                 .attr('data-idcoti', idCoti)
            //                 .trigger('change');

            //             let optlider_activdad = '';
            //             $.each(data.empleados, function(i, v) {
            //                 optlider_activdad +=
            //                     `<option value="${v.id}">${v.nombre_completo}</option>`;
            //             });
            //             $('#lider_activdad').html(optlider_activdad);

            //             let usuarios = '';
            //             $.each(data.empleados, function(i, v) {
            //                 usuarios +=
            //                     `<option data-rol="${v.cargo}" data-id='${v.id}' value="${v.nombre_completo}">${v.nombre_completo}</option>`;
            //             });
            //             $('#nuevoUsuario').html(usuarios);

            //             let vehiculo_asignado = '<option value="">--Elegir--</option>';
            //             $.each(data.vehiculos, function(i, v) {
            //                 vehiculo_asignado += `<option value="${v.id}">${v.placa}</option>`;
            //             });
            //             $('#vehiculo_asignado').html(vehiculo_asignado);

            //             $('#ordenModal').modal('show');
            //         })
            //         .fail(function(xhr) {
            //             if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.error) {
            //                 Swal.fire({
            //                     icon: 'warning',
            //                     title: '¡Atención!',
            //                     text: xhr.responseJSON.error,
            //                     confirmButtonText: 'Entendido'
            //                 });
            //             } else {
            //                 Swal.fire({
            //                     icon: 'error',
            //                     title: 'Error inesperado',
            //                     text: 'Ha ocurrido un error al obtener los datos.',
            //                     confirmButtonText: 'OK'
            //                 });
            //             }
            //         });
            // });
        });

        function addPersonal(id, nuevoUsuario, rol) {
            // Verificar si el usuario ya está en la tabla
            if ($(`#tablaUsuarios tr[data-id='${id}']`).length > 0) {
                return; // Si ya existe, no lo agregamos nuevamente
            }

            let fila = `<tr data-id='${id}'>
                    <td>${nuevoUsuario}</td>
                    <td>${rol}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btnEliminar">Eliminar</button>
                    </td>
                </tr>`;

            // Agregar la fila a la tabla
            $('#tablaUsuarios').append(fila);
            $('#nuevoUsuario').val(''); // Limpiar el input

            // Agregar evento de eliminar
            $('.btnEliminar').last().on('click', function() {
                $(this).closest('tr').remove();
            });
        }

        function addPuntoAcopio(nuevoPunto, descripcion) {
            // Verificar si el punto ya está en la tabla
            if ($(`#tablaPuntos tr[data-id='${nuevoPunto}']`).length > 0) {
                return; // Si ya existe, no lo agregamos nuevamente
            }

            let fila = `<tr data-id='${nuevoPunto}'>
                    <td>${nuevoPunto}</td>
                    <td>${descripcion}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btnEliminar">Eliminar</button>
                    </td>
                </tr>`;

            // Agregar la fila a la tabla
            $('#tablaPuntos').append(fila);
            $('#nuevoPunto').val(''); // Limpiar el input

            // Agregar evento de eliminar
            $('.btnEliminar').last().on('click', function() {
                $(this).closest('tr').remove();
            });
        }

        function addPeligros(id, descripcion, tipo, eliminar, sustituir, ingenieria, administrativo, epp) {
            // Verificar si el peligro ya está en la tabla
            if ($(`#tablaRiesgo tr[data-id='${id}']`).length > 0) {
                return; // Si ya existe, no lo agregamos nuevamente
            }

            let fila = `<tr data-id='${id}'>
                    <td>${descripcion}</td>
                    <td>${eliminar}</td>
                    <td>${sustituir}</td>
                    <td>${ingenieria}</td>
                    <td>${administrativo}</td>
                    <td>${epp}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btnEliminar">Eliminar</button>
                    </td>
                </tr>`;

            // Agregar la fila a la tabla
            $('#tablaRiesgo').append(fila);
            $('#nuevoRiesgo').val(''); // Limpiar el input

            // Agregar evento de eliminar
            $('.btnEliminar').last().on('click', function() {
                $(this).closest('tr').remove();
            });
        }

        $(document).ready(function() {

            $('#botonAgregarUsuario').on('click', function() {
                const nuevoUsuario = $('#nuevoUsuario').val().trim();
                const id = $('#nuevoUsuario option:selected').data('id');
                const rol = $('#nuevoUsuario option:selected').data('rol');

                if (nuevoUsuario) {
                    // Verificar si el usuario ya está en la tabla
                    let existeUsuario = false;
                    $('#tablaUsuarios tr').each(function() {
                        const valorExistente = $(this).find('td:first')
                            .text(); // Obtener el valor de la primera celda
                        if (valorExistente === nuevoUsuario) {
                            existeUsuario = true;
                            return false; // Salir del bucle si encuentra coincidencia
                        }
                    });

                    if (!existeUsuario) {
                        // Crear una nueva fila para la tabla si no está repetido
                        const fila = addPersonal(id, nuevoUsuario, rol);
                    } else {
                        alert('El usuario ya está asignado en la lista.');
                    }
                } else {
                    alert('Por favor, ingresa un nombre de usuario.');
                }
            });


            $('#botonAgregarPunto').on('click', function() {
                const nuevoPunto = $('#nuevoPunto').val().trim();
                const descripcion = $('#nuevoPunto option:selected').data('nombre');

                if (nuevoPunto) {
                    // Verificar si el punto ya está en la tabla
                    let existePunto = false;
                    $('#tablaPuntos tr').each(function() {
                        const valorExistente = $(this).find('td:first')
                            .text(); // Obtener el valor de la primera celda
                        if (valorExistente === nuevoPunto) {
                            existePunto = true;
                            return false; // Salir del bucle si encuentra coincidencia
                        }
                    });

                    if (!existePunto) {
                        // Crear una nueva fila para la tabla si no está repetido
                        const fila = addPuntoAcopio(nuevoPunto, descripcion);
                    } else {
                        alert('El punto ya está asignado en la lista.');
                    }
                } else {
                    alert('Por favor, selecciona un punto.');
                }
            });

            $('#botonAgregarRiesgo').on('click', function() {
                const nuevoPunto = $('#nuevoRiesgo').val().trim();
                const id = $('#nuevoRiesgo option:selected').data('id');
                const descripcion = $('#nuevoRiesgo option:selected').data('nombre');
                const tipo = $('#nuevoRiesgo option:selected').data('tipo');
                const eliminar = $('#nuevoRiesgo option:selected').data('eliminar');
                const sustituir = $('#nuevoRiesgo option:selected').data('sustituir');
                const ingenieria = $('#nuevoRiesgo option:selected').data('ingenieria');
                const administrativo = $('#nuevoRiesgo option:selected').data('administrativo');
                const epp = $('#nuevoRiesgo option:selected').data('epp');

                if (descripcion) {
                    // Verificar si el punto ya está en la tabla
                    let existePunto = false;
                    $('#tablaRiesgo tr').each(function() {
                        const valorExistente = $(this).find('td:first')
                            .text(); // Obtener el valor de la primera celda
                        if (valorExistente === descripcion) {
                            existePunto = true;
                            return false; // Salir del bucle si encuentra coincidencia
                        }
                    });

                    if (!existePunto) {
                        // Crear una nueva fila para la tabla si no está repetido
                        const fila = addPeligros(id, descripcion, tipo, eliminar, sustituir, ingenieria,
                            administrativo, epp);
                    } else {
                        alert('El Peligro ya está asignado en la lista.');
                    }
                } else {
                    alert('Por favor, selecciona un Peligro.');
                }
            });

        });

        $('#clasificacion').change(function(e) {
            e.preventDefault();
            let nombre = $(this).val();
            let planta = $('#plantaO').val();
            $.ajax({
                type: "GET",
                url: `{{ env('APP_URL') }}/orden/acopio/${nombre}/${planta}`,
                success: function(response) {
                    let opt = '';
                    $.each(response, function(i, v) {
                        opt +=
                            `<option data-nombre="${v.lugar}" value="${v.codigo}">${v.codigo} / ${v.lugar}</option>`;
                    });
                    $('#nuevoPunto').html(opt);
                }
            });
        });

        // Definir variables globales
        let idOrden = null;
        let idCotizacion = null;
        let idPersonal = null;
        let hayfirma = null;

        $(document).on('click', '.firmarOt', function(e) {
            idOrden = $(this).data('id');
            idCotizacion = $(this).data('idcoti');
            idPersonal = $(this).data('idpersonal');

            Swal.fire({
                title: "Info",
                text: "¿Está seguro que quiere firmar?",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#modalFirma").modal("show"); // Mostrar modal de firma

                    setTimeout(() => {
                        let canvas = document.getElementById("signatureCanvas");
                        let ctx = canvas.getContext("2d");

                        // Ajustar tamaño del canvas al contenedor
                        function resizeCanvas() {
                            let ratio = Math.max(window.devicePixelRatio || 1, 1);
                            canvas.width = canvas.offsetWidth * ratio;
                            canvas.height = canvas.offsetHeight * ratio;
                            ctx.scale(ratio, ratio);
                        }
                        resizeCanvas();

                        // Si ya existe una instancia de SignaturePad, evitar duplicarla
                        if (!window.signaturePad) {
                            window.signaturePad = new SignaturePad(canvas, {
                                backgroundColor: "rgba(255, 255, 255, 0)",
                                penColor: "black"
                            });
                        } else {
                            window.signaturePad.clear();
                        }

                        // *** Obtener la firma guardada si existe ***
                        $.post("{{ env('APP_URL') }}/orden-op/obtenerFirma", {
                            idOrden: idOrden,
                            idPersonal: idPersonal,
                            _token: token
                        }, function(data) {
                            if (data.firma) {
                                let img = new Image();
                                img.src = data.firma;
                                hayfirma = data.firma;
                                img.onload = function() {
                                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                                    ctx.drawImage(img, 0, 0, canvas.width, canvas
                                        .height);
                                };
                            }
                        });

                    }, 500); // Esperar a que el modal cargue completamente
                }
            });
        });

        // Botón para limpiar la firma
        $("#limpiarFirma").on("click", function() {
            if (window.signaturePad) {
                window.signaturePad.clear();
            }
        });

        // Botón para guardar la firma
        $("#guardarFirma").on("click", function() {
            if (!window.signaturePad || window.signaturePad.isEmpty() && hayfirma == null) {
                Swal.fire("Error", "Debe firmar antes de guardar.", "warning");
                return;
            }

            let firmaBase64 = window.signaturePad.toDataURL();

            $.post("{{ route('orden-op.saveFirma') }}", {
                _token: token,
                id: idOrden,
                estado: 2,
                idCoti: idCotizacion,
                firma: firmaBase64,
                idPersonal: idPersonal,

            }, function(data, textStatus, jqXHR) {
                $("#modalFirma").modal("hide"); // Cerrar el modal
                tabla.ajax.reload();
                Swal.fire("OT firmada", "La orden ha sido firmada con éxito.", "success");
                $('#ordenModal').modal('hide');
            });
        });

        $('#empresaO').change(function() {
            let selectedOption = $(this).find('option:selected');
            let dataId = selectedOption.data('id');
            get_detalle_empresa(dataId);
        });

        function get_detalle_empresa(dataId, callback) {
            $.get("{{ route('cotizacion.getPlanta') }}", {
                    id: dataId
                },
                function(data, textStatus, jqXHR) {
                    let opt = '<option value="">--Elegir--</option>';
                    $.each(data, function(i, v) {
                        opt +=
                            `<option value="${v.denominacion_planta}">${v.denominacion_planta}</option>`;
                    });
                    $('#plantaO').html(opt);
                    if (callback) callback();
                },
            );
        }

        $('#plantaO').change(function() {
            let planta = $(this).val();
            get_detalle_plantas(planta);
        });

        function get_detalle_plantas(planta) {
            $.get("{{ route('orden-sup.getEmpresaPlanta') }}", {
                    planta: planta
                },
                function(data, textStatus, jqXHR) {
                    let opt = '<option value="">Seleccione un supervisor</option>';
                    let selected = '';
                    $.each(data.supervisores, function(i, v) {
                        selected = $.trim(data.supervisorServicio.responsable) === $.trim(v
                            .nombre_completo) ? 'selected' : '';
                        opt +=
                            `<option ${selected} value="${v.id}">${v.nombre_completo}</option>`;
                    });

                    $('#supervisor_responsable')
                        .html(opt)
                        .trigger('change');

                    let optlider_activdad = '';
                    $.each(data.empleados, function(i, v) {
                        optlider_activdad +=
                            `<option value="${v.id}">${v.nombre_completo}</option>`;
                    });
                    $('#lider_activdad').html(optlider_activdad);

                    let usuarios = '';
                    $.each(data.empleados, function(i, v) {
                        usuarios +=
                            `<option data-rol="${v.cargo}" data-id='${v.id}' value="${v.nombre_completo}">${v.nombre_completo}</option>`;
                    });
                    $('#nuevoUsuario').html(usuarios);

                    let vehiculo_asignado = '<option value="">--Elegir--</option>';
                    $.each(data.vehiculos, function(i, v) {
                        vehiculo_asignado += `<option value="${v.id}">${v.placa}</option>`;
                    });
                    $('#vehiculo_asignado').html(vehiculo_asignado);

                    $.get("{{ route('acopio.getDiaAcopio') }}", {
                            planta: planta
                        },
                        function(data, textStatus, jqXHR) {
                            $('#tablaPuntos').empty();
                            $.each(data, function(i, v) {
                                addPuntoAcopio(v.codigo,
                                    v.descripcion);
                            });
                        },
                    );
                },
            );
        }

        $('#tipo_servicio').change(function() {
            let tipoServicio = $(this).val();
            if (tipoServicio === 'Externo') {
                $.get("{{ route('getEmpleadosyVehiculos') }}",
                    function(data, textStatus, jqXHR) {
                        let opt = '<option value="">Seleccione un supervisor</option>';
                        let selected = '';
                        $.each(data.empleados, function(i, v) {
                            opt +=
                                `<option value="${v.id}">${v.nombre_completo}</option>`;
                        });

                        $('#supervisor_responsable')
                            .html(opt)
                            .trigger('change');

                        let optlider_activdad = '';
                        $.each(data.empleados, function(i, v) {
                            optlider_activdad +=
                                `<option value="${v.id}">${v.nombre_completo}</option>`;
                        });
                        $('#lider_activdad').html(optlider_activdad);

                        let vehiculo_asignado = '<option value="">--Elegir--</option>';
                        $.each(data.vehiculos, function(i, v) {
                            vehiculo_asignado += `<option value="${v.id}">${v.placa}</option>`;
                        });
                        $('#vehiculo_asignado').html(vehiculo_asignado);
                    },
                );
            } else {
                let planta = $('#plantaO').val();
                get_detalle_plantas(planta);
            }
        });
    </script>
@endsection
