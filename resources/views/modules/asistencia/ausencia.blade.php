@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">AUSENTISMOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Solicitud de Ausentismos</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    {{-- <button type="button" class="btn btn-primary" id="cotizacionAdd">
                                        Generar Ausentismo
                                    </button> --}}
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
                                            <th class="emcabezado">COLABORADOR</th>
                                            <th class="emcabezado">CARGO</th>
                                            <th class="emcabezado">SEDE / PLANTA</th>
                                            <th class="emcabezado">FECHA DE INICIO</th>
                                            <th class="emcabezado">NÚMERO DE DÍAS</th>
                                            <th class="emcabezado">FECHA DE TÉRMINO</th>
                                            <th class="emcabezado">ACCIONES</th>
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
                    <h5 class="modal-title" id="cotizacionModalLabel">Solicitud de Ausentismo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="cotizacionForm">
                    <div class="modal-body">
                        <input type="text" id="residuoId" hidden>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="contacto" class="form-label">Colaborador</label>
                                    <select class="form-control" name="colaborador" id="colaborador">
                                        <option value="">--Elegir--</option>
                                        @foreach ($empleados as $empleado)
                                            <option value="{{ $empleado->nombre_completo }}">
                                                {{ $empleado->nombre_completo }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="correo" class="form-label">Cargo:</label>
                                    <select class="form-control" name="cargo" id="cargo" disabled>
                                        @foreach ($cargos as $cargos)
                                            <option value="{{ $cargos->nombre }}">
                                                {{ $cargos->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="correo" class="form-label">Sede / Planta:</label>
                                    <select class="form-control" name="sede" id="sede" disabled>
                                        @foreach ($sedes as $sede)
                                            <option value="{{ $sede->denominacion_planta }}">
                                                {{ $sede->denominacion_planta }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="correo" class="form-label">Tipo de ausentismo:</label>
                                    <select class="form-control" name="tipo" id="tipo">
                                        @foreach ($tipos as $tipo)
                                            <option value="{{ $tipo->nombre }}">
                                                {{ $tipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="fecha_inicio" class="form-label">Fecha de inicio:</label>
                                    <input type="date" class="form-control" id="fecha_inicio">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="numero_dias" class="form-label">Número de días:</label>
                                    <input type="text" class="form-control" id="numero_dias">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="fecha_termino" class="form-label">Fecha de término:</label>
                                    <input type="date" class="form-control" id="fecha_termino" readonly>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="correo" class="form-label">Detalle del ausentismo:</label>
                                    <textarea type="text" class="form-control" id="detalle"></textarea>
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

    <div class="modal fade" id="HojaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="HojaModalLabel">Hoja de Movimiento de personal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="cotizacionForm">
                    <div class="modal-body">
                        <input type="text" id="residuoId" hidden>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="contacto" class="form-label">Nombres y apellidos:</label>
                                    <input type="text" class="form-control colaborador" readonly>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="correo" class="form-label">Cargo:</label>
                                    <input type="text" class="form-control cargo" readonly>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="correo" class="form-label">Sede / Planta:</label>
                                    <input type="text" class="form-control sede" readonly>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="correo" class="form-label">Tipo de ausentismo:</label>
                                    <input type="text" class="form-control tipo" readonly>
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="correo" class="form-label">Detalle del ausentismo:</label>
                                    <textarea type="text" class="form-control detalle" readonly></textarea>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="fecha_inicio" class="form-label">Fecha de inicio:</label>
                                    <input type="date" class="form-control fecha_inicio" id="" readonly>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="numero_dias" class="form-label">Número de días:</label>
                                    <input type="text" class="form-control numero_dias" id="" readonly>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="fecha_termino" class="form-label">Fecha de término:</label>
                                    <input type="date" class="form-control fecha_termino" id="" readonly>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" id="imprimir" class="btn btn-primary" target="_blank">Imprimir</a>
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
                "url": '{{ route('ausentismo.getAll') }}',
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
                    "data": "colaborador"
                },
                {
                    "data": "cargo"
                },
                {
                    "data": "sede"
                },
                {
                    "data": "fecha_inicio"
                },
                {
                    "data": "numero_dias"
                },
                {
                    "data": "fecha_termino"
                },

                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = '';
                        if (row.estado == 1) {
                            buttons += `
                                <button type="button" class="btn btn-sm action-btn btn-sm edit-btn" data-id='${row.id}'' data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil-square" style="color: white;"></i>
                                </button>
                                <button type="button" class="btn btn-sm action-btn btn-sm delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Anular">
                                    <i class="bi bi-trash3-fill" style="color: white;"></i>
                                </button>
                                <button type="button" class="btn btn-sm action-btn btn-sm aprobar" data-id='${row.id}' data-bs-toggle="tooltip" title="Aprobar">
                                   <i class="bi bi-check-circle-fill"></i>
                                </button>
                                <button type="button" class="btn btn-sm action-btn btn-sm hoja-movimiento" data-id='${row.id}' data-bs-toggle="tooltip" title="Hoja de movimiento">
                                    <i class="bi bi-file"></i>
                                </button>
                                `;
                        } else {
                            buttons += `
                                <button type="button" class="btn btn-sm action-btn btn-sm hoja-movimiento" data-id='${row.id}' data-bs-toggle="tooltip" title="Hoja de movimiento">
                                   <i class="bi bi-file"></i>
                                </button> 
                                `;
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
            $('#cotizacionForm')[0].reset();
            $('#cotizacionModal').modal('show');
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
                let url = id ? `{{ env('APP_URL') }}/ausentismos/${id}` :
                    '{{ env('APP_URL') }}/ausentismos';
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        colaborador: $('#colaborador').val(),
                        cargo: $('#cargo').val(),
                        sede: $('#sede').val(),
                        tipo: $('#tipo').val(),
                        fecha_inicio: $('#fecha_inicio').val(),
                        numero_dias: $('#numero_dias').val(),
                        fecha_termino: $('#fecha_termino').val(),
                        detalle: $('#detalle').val(),
                    },
                    success: function(response) {
                        Swal.fire({
                            title: "Exito",
                            text: response.message,
                            icon: "success"
                        });
                        $('#cotizacionModal').modal('hide');
                        // Recargar tabla u otras acciones
                        tabla.ajax.reload();
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al guardar el ausentismo');
                    }
                });
            });


            $(document).on('click', '.edit-btn', function(e) {
                let id = $(this).data('id');

                $.ajax({
                    url: `{{ env('APP_URL') }}/ausentismo/${id}`,
                    type: 'GET',
                    success: function(cotizacion) {
                        $('#residuoId').val(id);
                        $.each(cotizacion, function(i, v) {
                            $('#' + i).val(v);
                            $('#cotizacionModal').modal('show');
                        });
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
                    text: "¿Desea anular ausentismo?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Anular",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/ausentismo/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Anulado!",
                                    text: "Registro Anulado correctamente.",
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

            $(document).on('click', '.aprobar', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea aprobar ausentismo?",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Aprobar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/ausentismo/aprobar/${id}`,
                            type: 'POST',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Aprobado!",
                                    text: "Registro aprobado correctamente.",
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


            $(document).on('click', '.hoja-movimiento', function(e) {
                let id = $(this).data('id'); // Obtener el ID

                $.ajax({
                    url: `{{ env('APP_URL') }}/ausentismo/${id}`,
                    type: 'GET',
                    success: function(cotizacion) {
                        $('#residuoId').val(id);

                        // Llenar campos del formulario con los datos obtenidos
                        $.each(cotizacion, function(i, v) {
                            $('.' + i).val(v);
                        });

                        // Actualizar el enlace de descarga de PDF dinámicamente
                        let pdfUrl = `{{ env('APP_URL') }}/ausentismo/generar/pdf/${id}`;
                        $('#imprimir').attr('href', pdfUrl); // Asignar URL al enlace

                        // Mostrar modal
                        $('#HojaModal').modal('show');
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al cargar los datos del residuo');
                    }
                });
            });

        });

        $('#colaborador').change(function() {
            let nombre = $(this).val();
            if (nombre) {
                $.get("{{ route('ausentismo.getDatosEmpleado') }}", {
                        nombre: nombre
                    },
                    function(data, textStatus, jqXHR) {
                        $('#cargo').val(data.cargo).trigger('change');
                        $('#sede').val(data.sede).trigger('change');
                    },
                );
            }
        });

        document.getElementById('numero_dias').addEventListener('input', calcularFechaFin);
        document.getElementById('fecha_inicio').addEventListener('change', calcularFechaFin);

        function calcularFechaFin() {
            const fechaInicio = document.getElementById('fecha_inicio').value;
            const numeroDias = parseInt(document.getElementById('numero_dias').value, 10);

            if (fechaInicio && !isNaN(numeroDias)) {
                const fechaInicioDate = new Date(fechaInicio);
                fechaInicioDate.setDate(fechaInicioDate.getDate() + numeroDias);

                const fechaFin = fechaInicioDate.toISOString().split('T')[0];
                document.getElementById('fecha_termino').value = fechaFin;
            } else {
                document.getElementById('fecha_termino').value = '';
            }
        }
    </script>
@endsection
