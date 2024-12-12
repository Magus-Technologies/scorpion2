@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
                                <div class="card-title">Detalle de Asistencia</div>
                                <div class="card-tools d-flex">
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
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" class="form-control"
                                            placeholder="Seleccione un rango de fechas" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="width: 100%; height: auto; padding: 20px;">
                                <div class="row">
                                    <!-- Sidebar -->
                                    <div class="col-md-3 p-3">
                                        <div class="card text-center border-0 shadow-sm">
                                            @if ($empleado->image)
                                                <img src="{{ env('APP_URL') }}/storage/{{ $empleado->image }}"
                                                    alt="Avatar" class="rounded-circle mx-auto mt-3"
                                                    style="width: 100px; height: 100px; object-fit: cover;">
                                            @else
                                                <img src="https://i.pinimg.com/736x/c0/27/be/c027bec07c2dc08b9df60921dfd539bd.jpg"
                                                    alt="Avatar" class="rounded-circle mx-auto mt-3"
                                                    style="width: 100px; height: 100px; object-fit: cover;">
                                            @endif
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $empleado->nombre_completo }}</h5>
                                                <p class="card-text">SCORPION EIRL</p>
                                                <p class="card-text">{{ $empleado->sede }}</p>
                                                <p class="card-text">{{ $empleado->jornada }}</p>
                                            </div>
                                        </div>

                                        <!-- Attendance Stats -->
                                        <div class="mt-4 p-3 bg-light rounded shadow-sm">
                                            <h6>Asistencias</h6>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Días laborados:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Días de tardanza:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>En feriados:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>HE al 25%:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>HE al 35%:</span>
                                                <span>0</span>
                                            </div>
                                        </div>

                                        <!-- Absences -->
                                        <div class="mt-4 p-3 bg-light rounded shadow-sm">
                                            <h6>Ausencias</h6>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Faltas:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Días libres:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Vacaciones:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Des. Méd:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Licencias:</span>
                                                <span>0</span>
                                            </div>
                                            <div class="d-flex justify-content-between py-2 border-bottom">
                                                <span>Otros:</span>
                                                <span>0</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Main Content -->
                                    <div class="col-md-9">
                                        <div class="table-responsive shadow-sm">
                                            <table class="table table-striped" id="table">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>FECHA</th>
                                                        <th>INCIDENCIA</th>
                                                        <th>INGRESO</th>
                                                        <th>SALIDA</th>
                                                        <th>HHT</th>
                                                        <th>HE 25%</th>
                                                        <th>HE 35%</th>
                                                        <th>TOTAL DÍA</th>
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
                "url": '{{ route('asistenciaDetalle.getOneAsistencia') }}',
                "data": function(d) {
                    d.id = "{{ $id }}";
                    d.fecha_range = $('#daterange').val();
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
                    "data": "fecha"
                },
                {
                    "data": "incidencia",
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.ingreso) {
                            return row.ingreso
                        }
                        return '-';
                    },
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.salida) {
                            return row.salida
                        }
                        return '-';
                    },
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.he_25) {
                            return row.he_25
                        }
                        return '0';
                    },
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.he_25) {
                            return row.he_25
                        }
                        return '0';
                    },
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.he_35) {
                            return row.he_35
                        }
                        return '0';
                    },
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.total_dia) {
                            return row.total_dia
                        }
                        return '0';
                    },
                },
            ],

        });
        $('#daterange').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambia el rango de fechas
        });
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null, // No hay fecha por defecto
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
