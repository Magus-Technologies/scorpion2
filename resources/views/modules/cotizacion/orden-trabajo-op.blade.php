@extends('layout')

@section('content')
    <style>
        #calendar {
            width: 100% !important;
            height: 50vh !important;
        }
    </style>
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">ÓRDENES DE TRABAJO OPERARIOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Lista de Órdenes de Trabajo</div>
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
                                    <div class="form-group col-md-4">
                                        <label for="daterange">Estado</label>
                                        <select name="estado" id="estado" class="form-control">
                                            <option value="">Todos</option>
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" class="form-control"
                                            placeholder="Seleccione un rango de fechas" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">Calendario</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false"
                                        tabindex="-1">Listado</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div id="calendar" style=""></div>
                                </div>
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="table-responsive">
                                        <table id="table" class="display" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th class="emcabezado">OT Número</th>
                                                    <th class="emcabezado">Servicio</th>
                                                    <th class="emcabezado">Fecha programada</th>
                                                    <th class="emcabezado">Supervisor</th>
                                                    <th class="emcabezado">Empresa/Compañía</th>
                                                    <th class="emcabezado">Sede/Planta</th>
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

    <link href='https://unpkg.com/fullcalendar@5.11.0/main.min.css' rel='stylesheet' />
    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>

    <!-- FullCalendar en español -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/locales/es.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('orden-op.getAll') }}',
                "data": function(d) {
                    d.fecha_range = $('#daterange').val();
                    d.empresa = $('#empresa').val();
                    d.estado = $('#estado').val();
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
                    "data": "orden.orden_numero"
                },
                {
                    "data": "cotiServicio.nombre"
                },
                {
                    "data": "orden.fecha_ejecucion",
                },
                {
                    "data": "supervisor.nombre_completo"
                },
                {
                    "data": "orden.cotizacion.empresa_compania"
                },
                {
                    "data": "orden.cotizacion.planta_instalacion"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let estado = 'Por ejecutar';
                        if (row.orden.estado == '2') {
                            estado = 'En proceso'
                        }
                        if (row.orden.estado == '3') {
                            estado = 'OT denegada'
                        }
                        return estado;
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (row.orden.estadoPersonal == '0') {
                            buttons += `
                                <button type="button" class="btn action-btn btn-sm denegarOt" data-id='${row.orden.id}' data-idcoti='${row.orden.cotizacion.id}' data-bs-toggle="tooltip" title="Denegar OT">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                <button type="button" class="btn action-btn btn-sm firmarOt" data-id='${row.orden.id}' data-idcoti='${row.orden.cotizacion.id}'
                                data-idpersonal='${row.orden.idPersonal}' data-bs-toggle="tooltip" title="Firmar OT">
                                    <i class="bi bi-file-earmark-richtext"></i>
                                </button>
                                `;
                        } else if (row.orden.estado == '2') {
                            // buttons += `
                        //  <button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Editar">
                        //     <i class="bi bi-pencil-square" style="color: white;"></i>
                        // </button>
                        // <button type="button" class="btn action-btn btn-sm delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                        //     <i class="bi bi-trash3-fill" style="color: white;"></i>
                        // </button>`;
                        }
                        return buttons;
                    }
                },
            ]
        });

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange, #empresa, #estado').change(function() {
            tabla.ajax.reload();
        });

        $(document).on('click', '.denegarOt', function(e) {
            let id = $(this).data('id');
            Swal.fire({
                title: "Info",
                text: "¿Esta seguro que quiere Denegar?",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('orden-op.changeEstadoOrden') }}", {
                            _token: token,
                            id: id,
                            estado: 3
                        },
                        function(data, textStatus, jqXHR) {
                            tabla.ajax.reload();
                            Swal.fire({
                                title: "OT denegado",
                                text: "La orden ha sido denegado.",
                                icon: "success"
                            });
                        },
                    );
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

            $.post("{{ route('orden-op.changeEstadoOrden') }}", {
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
            });
        });

        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null, // No hay fecha por defecto
        });

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth', // Vista inicial
                headerToolbar: {
                    left: 'prev,next today', // Botones de navegación
                    center: 'title', // Título del calendario
                    right: 'dayGridMonth,timeGridWeek,timeGridDay' // Otras vistas
                },
                events: function(fetchInfo, successCallback, failureCallback) {
                    fetch('{{ route('orden-op.obtenerEventos') }}') // Ruta de tu API
                        .then(response => response.json())
                        .then(data => {
                            let events = data.map(item => {
                                return {
                                    title: item.title, // Usar el nombre del servicio
                                    start: item.start, // Usar la fecha de ejecución
                                    color: '#4CAF50' // Color personalizado para los eventos
                                };
                            });
                            successCallback(events);
                        })
                        .catch(error => failureCallback(error));
                },
                locale: 'es', // Configuración de idioma en español
            });

            calendar.render();
        });
    </script>
@endsection
