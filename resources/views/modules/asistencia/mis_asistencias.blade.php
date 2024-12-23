@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">{{ strtoupper('Mis Asistencias') }}</h3>
                </div>
            </div>
            <input type="hidden" id="userRole" value="{{ Session::get('id_rol') }}">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Detalle de Asistencia</div>
                                <div class="card-tools d-flex">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <a class="btn btn-primary" href="{{ env('APP_URL') }}/asistencia/detalle/{{session('usuario_id')}}">
                                        Detalle
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="calendar"></div>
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

    <link href='https://unpkg.com/fullcalendar@5.11.0/main.min.css' rel='stylesheet' />
    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>

    <!-- FullCalendar en español -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/locales/es.js"></script>

    <script>
        var calendarInstance;

        var mesId = 12;
        var ano = 2024;
        let usuarioId = '{{ Session('usuario_id') }}';

        var calendarEl = document.getElementById('calendar');

        calendarInstance = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            initialView: 'dayGridMonth',
            initialDate: `${ano}-${mesId}-01`,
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
            },
            events: function(fetchInfo, successCallback, failureCallback) {
                $.ajax({
                    url: '{{ route('asistencia.getAsistencias') }}',
                    method: 'GET',
                    data: {
                        mes: mesId,
                        ano: ano,
                        empleadoId: usuarioId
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
            },
            datesSet: function(info) {
                // Obtener el nuevo mes y año visibles
                var newDate = new Date(info.start); // Info.start es el inicio del rango visible
                var newMesId = newDate.getMonth() + 1; // Meses en JS son 0-11
                var newAno = newDate.getFullYear();

                // Actualizar las variables globales
                mesId = newMesId;
                ano = newAno;

                // Enviar los datos al servidor
                $.ajax({
                    url: '{{ route('asistencia.getAsistencias') }}', // Ajusta la ruta según sea necesario
                    method: 'GET',
                    data: {
                        mes: mesId,
                        ano: ano,
                        empleadoId: usuarioId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log('Mes y año enviados correctamente:', response);
                    },
                    error: function(error) {
                        console.error('Error al enviar mes y año:', error);
                    }
                });
            }
        });

        calendarInstance.render();
    </script>
@endsection
