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
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">{{ strtoupper('DNI') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Nombre') }}
                                                Completo</th>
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

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('empleados.show') }}',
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
            "columns": [{
                    "data": "dni"
                },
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
                        <a type="button" class="btn action-btn" onclick="takeAttendance(${row.id})"  data-toggle="tooltip" data-placement="top" title="Asignar asistencia">
                                <i class="bi bi-calendar-check-fill"></i>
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
    </script>
@endsection
