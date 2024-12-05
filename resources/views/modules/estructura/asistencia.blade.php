@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">{{ strtoupper('Asistencia') }}</h3>
                </div>
            </div>
            <input type="hidden" id="userRole" value="{{ Session::get('id_rol') }}">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Asistencia</div>
                                <div class="card-tools d-flex">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <div class="button-seller">
                                        <label for="meses">Mes</label>
                                        <select class="form-control" name="meses" id="meses">
                                            @foreach ($meses as $mes)
                                                <option value="{{ $mes->id }}" @selected($mes->id == $mesActual)>
                                                    {{ $mes->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="button-seller">
                                        <label for="meses">Años</label>
                                        <select class="form-control" name="anios" id="anios">
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <button class="btn btn-success" id="excelTareo">Exportar Tareo</button>
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">COLABORADOR</th>
                                            <th class="emcabezado">{{ strtoupper('Empresa') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Sede') }}/Planta
                                            </th>
                                            <th class="emcabezado">{{ strtoupper('Cargo') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Status') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Acciones') }}
                                            </th>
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

    <!-- Modal para seleccionar 'A' o 'D' -->

    <!-- Modal para asignar asistencia -->
    <div class="modal fade" id="asistenciaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="asistenciaModalLabel">Asignar Asistencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="asistenciaForm">
                        <input type="hidden" id="selectedDate" name="selectedDate">
                        <input type="hidden" id="empleadoId" name="empleadoId">
                        <div class="mb-3">
                            <label for="asistencia" class="form-label">Tipo de Asistencia</label>
                            <select class="form-control" id="asistencia" name="asistencia">
                                @foreach ($tiposAsistencia as $tipoAsistencia)
                                    <option value="{{ $tipoAsistencia->abreviatura }}"
                                        data-ingreso="{{ $tipoAsistencia->ingreso }}">{{ $tipoAsistencia->nombre }} /
                                        {{ $tipoAsistencia->abreviatura }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb3" id="content_horas" style="display: none;">
                            <label for="asistencia" class="form-label">Horas</label>
                            <input type="number" class="form-control" id="horas" name="horas">
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary" id="saveAsistenciaButton">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="calendarioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calendarioModalLabel">Calendario de Asistencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <button class="btn btn-success" id="asignarMasivo">Asignar Masivamente</button>
                    <input type="hidden" value="" id="empleadoIdC">
                    <!-- Calendario -->
                    <div id="calendar" style="height: 500px !important;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveButton">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detalleAsistenciaModal" tabindex="-1" aria-labelledby="detalleAsistenciaModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detalleAsistenciaModalLabel">Detalle Asistencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <input type="hidden" name="idEmpleado" id="idEmpleado">
                        <input type="hidden" name="fecha" id="fecha">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="font-size: 10px;">ASISTENCIAS</th>
                                    <th style="font-size: 10px;">DESCANSOS</th>
                                    <th style="font-size: 10px;">FERIADOS</th>
                                    <th style="font-size: 10px;">TRABAJO EN FERIADO</th>
                                    <th style="font-size: 10px;">TRABAJO EN DESCANSO</th>
                                    <th style="font-size: 10px;">DESCANSOS MÉDICOS</th>
                                    <th style="font-size: 10px;">S.I. INCAP TEMPORAL</th>
                                    <th style="font-size: 10px;">PRE Y POST NATAL</th>
                                    <th style="font-size: 10px;">DESCANSO VACACIONAL</th>
                                    <th style="font-size: 10px;">COMPENSACIÓN VACACIONAL</th>
                                    <th style="font-size: 10px;">COMPENSACIÓN CON HE</th>
                                    <th style="font-size: 10px;">LICENCIA CON GOCE DE HABER</th>
                                    <th style="font-size: 10px;">DÍAS LICENCIA POR PATERNIDAD</th>
                                    <th style="font-size: 10px;">OTROS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="E"></td>
                                    <td id="D"></td>
                                    <td id="FE"></td>
                                    <td id="TF"></td>
                                    <td id="TD"></td>
                                    <td id="DM"></td>
                                    <td id="SUB"></td>
                                    <td id="MPP"></td>
                                    <td id="DV"></td>
                                    <td id="compensacion_vacacional" contenteditable="true"></td>
                                    <td id="CHE"></td>
                                    <td id="LCA"></td>
                                    <td id="LP"></td>
                                    <td id="otros"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="font-size: 10px;">TOTAL DIAS REMUNERADOS</th>
                                    <th style="font-size: 10px;">TOTAL HRS LAB</th>
                                    <th style="font-size: 10px;">Minutos 25%</th>
                                    <th style="font-size: 10px;">HE 25%</th>
                                    <th style="font-size: 10px;">Minutos 35%</th>
                                    <th style="font-size: 10px;">HE 35%</th>
                                    <th style="font-size: 10px;">Minutos Tardanza</th>
                                    <th style="font-size: 10px;">TARDANZAS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="total_dias_remunerados">0</td>
                                    <td id="total_hrs_lab">0</td>
                                    <td id="minutos_25" contenteditable="true">0</td>
                                    <td id="he_25">0</td>
                                    <td id="minutos_35">0</td>
                                    <td id="he_35">0</td>
                                    <td id="minutos_tardanza">0</td>
                                    <td id="tardanzas">0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="font-size: 10px;">S.P. INCAP TEMPORAL</th>
                                    <th style="font-size: 10px;">FALTAS</th>
                                    <th style="font-size: 10px;">LICENCIA SIN GOCE DE HABER</th>
                                    <th style="font-size: 10px;">S.P OTROS</th>
                                    <th style="font-size: 10px;">TRABAJO NOCTURNO</th>
                                    <th style="font-size: 10px;">ADELANTOS</th>
                                    <th style="font-size: 10px;">CUOTA SINDICAL</th>
                                    <th style="font-size: 10px;">DESCUENTO AUTORIZADO-JUDICIAL</th>
                                    <th style="font-size: 10px;">Otros Descuentos No deducibles B.I.</th>
                                    <th style="font-size: 10px;">Otros Descuentos deducibles B.I.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="EA">0</td>
                                    <td id="F">0</td>
                                    <td id="SG">0</td>
                                    <td id="SPO">0</td>
                                    <td id="trabajo_nocturno" contenteditable="true">0</td>
                                    <td id="adelantos" contenteditable="true">0</td>
                                    <td id="cuota_sindical" contenteditable="true">0</td>
                                    <td id="descuento_autorizado_judicial" contenteditable="true">0</td>
                                    <td id="otros_descuentos_no_deducibles" contenteditable="true">0</td>
                                    <td id="otros_descuentos_deducibles" contenteditable="true">0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="font-size: 10px;">Alimentación Principal</th>
                                    <th style="font-size: 10px;">Alimentación En especie</th>
                                    <th style="font-size: 10px;">Comisiones</th>
                                    <th style="font-size: 10px;">Bonif. Regular</th>
                                    <th style="font-size: 10px;">Bonif. Producción</th>
                                    <th style="font-size: 10px;">Movilidad Supeditada</th>
                                    <th style="font-size: 10px;">Otros 1</th>
                                    <th style="font-size: 10px;">Otros 2</th>
                                    <th style="font-size: 10px;">ESTADO</th>
                                    <th style="font-size: 10px;">FECHA INICIO VACACIONES</th>
                                    <th style="font-size: 10px;">FECHA FIN VACACIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td contenteditable="true" id="alimentacion_principal">0</td>
                                    <td contenteditable="true" id="alimentacion_especie">0</td>
                                    <td contenteditable="true" id="comisiones">0</td>
                                    <td contenteditable="true" id="bonif_regular">0</td>
                                    <td contenteditable="true" id="bonif_produccion">0</td>
                                    <td contenteditable="true" id="movilidad_supeditada">0</td>
                                    <td contenteditable="true" id="otros_1">0</td>
                                    <td contenteditable="true" id="otros_2">0</td>
                                    <td contenteditable="true" id="estado"></td>
                                    <td contenteditable="true" id="fecha_inicio_vacaciones"></td>
                                    <td contenteditable="true" id="fecha_fin_vacaciones"></td>
                                </tr>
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

    <link href='https://unpkg.com/fullcalendar@5.11.0/main.min.css' rel='stylesheet' />
    {{-- <script src='https://unpkg.com/fullcalendar@5.10.2/main.min.js'></script> --}}

    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>

    <!-- FullCalendar en español -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/locales/es.js"></script>
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('tareo.getAll') }}',
                "data": function(d) {
                    d.mes = $('#meses').val();
                    d.anios = $('#anios').val();
                },
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [
                {
                    "data": "nombre_completo"
                },
                {
                    "data": "empresa",
                },
                {
                    "data": "sede",
                },
                {
                    "data": "cargo"
                },
                {
                    "data": "status"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `
                        <a type="button" class="btn btn-sm action-btn" onclick="takeAttendance(${row.id})"  data-toggle="tooltip" data-placement="top" title="Asignar asistencia">
                                <i class="bi bi-calendar-check-fill"></i>
                            </a>
                            <a type="button" class="btn btn-sm action-btn detalleAsistencia" data-idempleado="${row.id}" 
                            data-inicio="${row.del}" data-fin="${row.al}"
                            data-toggle="tooltip" data-placement="top" title="Ver Detalles Asistencia">
                                <i class="bi bi-calendar-week-fill"></i>
                            </a>
                        `;
                    },
                },
            ],

        });

        // Actualizar la tabla cuando cambien los selects
        $('#meses, #anios').change(function() {
            tabla.ajax.reload();
        });
        // Guarda la instancia del calendario en una variable global o en un contenedor adecuado
        var calendarInstance;

        function takeAttendance(empleadoId) {
            var mesId = $('#meses').val();
            var ano = $('#anios').val();
            var userRole = $('#userRole').val();
            $('#empleadoIdC').val(empleadoId);
            $('#calendarioModal').modal('show');

            var calendarEl = document.getElementById('calendar');

            calendarInstance = new FullCalendar.Calendar(calendarEl, {
                locale: 'es',
                initialView: 'dayGridMonth',
                initialDate: `${ano}-${mesId.padStart(2, '0')}-01`,
                editable: true,
                selectable: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: ''
                },
                dateClick: function(info) {
                    var selectedDate = info.dateStr;
                    var today = new Date().toISOString().split('T')[0];
                    if (userRole !== "1" && selectedDate !== today) {
                        alert('No tienes permiso para seleccionar fechas distintas al día de hoy.');
                        return;
                    }

                    $('#selectedDate').val(selectedDate);
                    $('#empleadoId').val(empleadoId);
                    $('#calendarioModal').modal('hide');
                    $('#asistenciaModal').modal('show');
                },
                events: function(fetchInfo, successCallback, failureCallback) {
                    $.ajax({
                        url: '{{ route('asistencia.getAsistencias') }}',
                        method: 'GET',
                        data: {
                            mes: mesId,
                            ano: ano,
                            empleadoId: empleadoId
                        },
                        success: function(response) {
                            successCallback(response.events);
                        },
                        error: function() {
                            failureCallback();
                        }
                    });
                },
                eventContent: function(arg) {
                    var asistencia = arg.event.title || 'No Registrado';
                    return {
                        html: `<div class="fc-event-title">${asistencia}</div>`
                    };
                }
            });

            calendarInstance.render();

            $('#calendarioModal').on('shown.bs.modal', function() {
                calendarInstance.updateSize();
            });
        }

        $('#asistenciaForm').on('submit', function(e) {
            e.preventDefault();

            // Crear objeto FormData
            let formData = new FormData(this);

            // Obtener el valor de la opción seleccionada
            let valor = $('#asistencia').val();
            let option = $('#asistencia').find('option:selected');
            let tieneIngreso = option.data('ingreso');

            // Agregar campo adicional
            formData.append('tieneIngreso', tieneIngreso);

            $.ajax({
                url: '{{ route('asistencia.save') }}', // Cambia la URL si es necesario
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token // Asegúrate de que 'csrfToken' esté definido correctamente
                },
                data: formData,
                contentType: false, // Esto es necesario para que jQuery no procese el FormData
                processData: false, // Evita que jQuery intente convertir el FormData en una cadena
                success: function(response) {
                    Swal.fire({
                        title: "Info",
                        text: "Asistencia registrada",
                        icon: "success",
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "Ok"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#asistenciaModal').modal('hide');
                            $('#calendarioModal').modal('show');

                            if (calendarInstance) {
                                calendarInstance
                                    .refetchEvents(); // Actualiza los eventos del calendario
                            }
                        }
                    });
                },
                error: function() {
                    alert('Error al guardar la asistencia.');
                }
            });
        });

        $('#asignarMasivo').click(function() {
            var empleadoId = $('#empleadoIdC').val();
            var mesId = $('#meses').val();
            var ano = $('#anios').val();
            Swal.fire({
                title: "Esta seguro?",
                text: "Desea asignar masivamente la asistencia",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('asistencia.asignarMasivamente') }}', // Ruta para la asignación masiva
                        method: 'POST',
                        data: {
                            empleado_id: empleadoId,
                            mes: mesId,
                            anio: ano,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Info!",
                                    text: "Asistencias asignadas correctamente.",
                                    icon: "success"
                                });
                                $('#calendarioModal').modal('hide');
                            } else {
                                alert("Error al asignar asistencias.");
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            alert("Error en la solicitud.");
                        }
                    });

                }
            });

        });

        $(document).on('click', '.detalleAsistencia', function() {
            let idEmpleado = $(this).data('idempleado');
            let idEmpresa = $(this).data('idempresa');
            let fechaInicio = $(this).data('inicio');
            let fechaFin = $(this).data('fin');

            $.get("{{ route('asistencia.getOneAsistencia') }}", {
                    idEmpleado: idEmpleado,
                    idEmpresa: idEmpresa,
                    fechaInicio: fechaInicio,
                    fechaFin: fechaFin,
                },
                function(data, textStatus, jqXHR) {
                    let total_dias_remunerados = 0;
                    let total_hrs_lab = 0;

                    $.each(data.asistencia, function(i, v) {
                        $(`#${i}`).html(v);
                        total_dias_remunerados += v;
                        if (i == "E" || i == "S" || i == "TF" || i == "TD" || i == "CHE") {
                            total_hrs_lab += v;
                        }
                    });
                    const TareoIds = ['trabajo_nocturno', 'adelantos', 'cuota_sindical',
                        'descuento_autorizado_judicial',
                        'otros_descuentos_no_deducibles', 'otros_descuentos_deducibles',
                        'alimentacion_principal',
                        'alimentacion_especie', 'comisiones', 'bonif_regular', 'bonif_produccion',
                        'movilidad_supeditada',
                        'otros_1', 'otros_2', 'estado', 'fecha_inicio_vacaciones', 'fecha_fin_vacaciones'
                    ];

                    if (data.tareo.length == 0) {
                        $.each(TareoIds, function(_, id) {
                            $(`#${id}`).html('');
                        });
                    } else {
                        $.each(data.tareo, function(i, v) {
                            $(`#${i}`).html(v ?? 0);
                        });
                    }
                    $('#idEmpleado').val(idEmpleado);
                    $('#fecha').val(fechaFin);
                    $('#total_dias_remunerados').html(total_dias_remunerados);
                    $('#total_hrs_lab').html(total_hrs_lab * 8);

                    let h25 = data.sumaHoras.find((tipo) => tipo.tipo_asistencia == 'HE35');
                    let h35 = data.sumaHoras.find((tipo) => tipo.tipo_asistencia == 'HE25');
                    let tda = data.sumaHoras.find((tipo) => tipo.tipo_asistencia == 'TDA');

                    $('#he_35').text(h25.total_horas ?? 0)
                    $('#he_25').text(h35.total_horas ?? 0)
                    $('#tardanzas').text(tda.total_horas ?? 0)
                },
            );
            $('#detalleAsistenciaModal').modal('show');
        });

        var timeout;

        // Maneja el evento 'blur' en la celda editable
        $('#compensacion_vacacional, #minutos_25, #estado, #fecha_inicio_vacaciones, #fecha_fin_vacaciones,#trabajo_nocturno,#adelantos,#cuota_sindical,#descuento_autorizado_judicial,#otros_descuentos_no_deducibles,#otros_descuentos_deducibles,#alimentacion_principal,#alimentacion_especie,#comisiones,#bonif_regular,#bonif_produccion,#movilidad_supeditada,#otros_1,#otros_2,#estado,#fecha_inicio_vacaciones,#fecha_fin_vacaciones')
            .on('blur',
                function() {
                    var cell = $(this);
                    var value = cell.text().trim();

                    // Cancela el temporizador anterior
                    clearTimeout(timeout);

                    // Configura un nuevo temporizador para enviar los datos después de 1 segundo
                    timeout = setTimeout(function() {
                        // Envía los datos al servidor usando AJAX
                        $.ajax({
                            url: '{{ route('tareo.save') }}', // Cambia esto a la ruta correcta
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: cell.attr('id'), // El ID del campo es el nombre del campo en la tabla
                                value: value,
                                idEmpleado: $('#idEmpleado').val(),
                                fecha: $('#fecha').val(),
                            },
                            success: function(response) {
                                if (cell.attr('id') == "minutos_25") {
                                    let result = (value / 60).toFixed(2);
                                    setValuePorcent("he_25", result);
                                }
                            },
                            error: function() {
                                alert('Error al guardar los cambios.');
                            }
                        });
                    }, 1000); // Espera 1 segundo después de que el usuario deja de escribir
                });

        function setValuePorcent(campo, value) {
            var cell = campo;
            var value = value;
            if (!value) {
                return;
            }
            $.post("{{ route('tareo.save') }}", {
                    id: campo,
                    value: value,
                    idEmpleado: $('#idEmpleado').val(),
                    fecha: $('#fecha').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                function(data, textStatus, jqXHR) {
                    $('#' + campo).html(value);
                },
            );
        }

        $('#excelTareo').on('click', function() {
            let ruta = "{{ route('tareo.expotarTareo') }}"
            let mes = $('#meses').val()
            let anio = $('#anios').val()

            $.ajax({
                url: ruta,
                type: 'GET',
                data: {
                    mes,
                    anio
                },
                success: function(response) {
                    window.location.href = ruta + '?mes=' + mes + '&anio=' + anio
                }
            })

        })
    </script>
@endsection
