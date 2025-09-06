@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">{{ strtoupper('Gestión de Boletas de Pago') }}</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Boletas de Pago</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#generateBoletasModal">
                                        Generar Boletas
                                    </button>
                                    <button class="btn btn-info" onclick="exportarBoletas()">
                                        Exportar PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filtros -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="filter_mes" class="form-label">Mes</label>
                                    <select class="form-control" id="filter_mes" name="filter_mes">
                                        <option value="">Todos los meses</option>
                                        <option value="1">Enero</option>
                                        <option value="2">Febrero</option>
                                        <option value="3">Marzo</option>
                                        <option value="4">Abril</option>
                                        <option value="5">Mayo</option>
                                        <option value="6">Junio</option>
                                        <option value="7">Julio</option>
                                        <option value="8">Agosto</option>
                                        <option value="9">Septiembre</option>
                                        <option value="10">Octubre</option>
                                        <option value="11">Noviembre</option>
                                        <option value="12">Diciembre</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_ano" class="form-label">Año</label>
                                    <select class="form-control" id="filter_ano" name="filter_ano">
                                        <option value="">Todos los años</option>
                                        @for($year = date('Y'); $year >= 2020; $year--)
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_empleado" class="form-label">Empleado</label>
                                    <select class="form-control" id="filter_empleado" name="filter_empleado">
                                        <option value="">Todos los empleados</option>
                                        <!-- Options will be loaded via AJAX -->
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>&nbsp;</label>
                                    <div class="d-block">
                                        <button class="btn btn-primary" onclick="filtrarBoletas()">
                                            Filtrar
                                        </button>
                                        <button class="btn btn-secondary" onclick="limpiarFiltros()">
                                            Limpiar
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table" id="boletasTable">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">CÓDIGO</th>
                                            <th class="emcabezado">{{ strtoupper('Empleado') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Periodo') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Sueldo Base') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Bonificaciones') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Descuentos') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Neto a Pagar') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Estado') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Acciones') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be loaded via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para generar boletas -->
    <div class="modal fade" id="generateBoletasModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="generateBoletasModalLabel">Generar Boletas de Pago</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="generateBoletasForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gen_mes" class="form-label">Mes</label>
                                    <select class="form-control" id="gen_mes" name="mes" required>
                                        <option value="">Seleccionar mes...</option>
                                        <option value="1">Enero</option>
                                        <option value="2">Febrero</option>
                                        <option value="3">Marzo</option>
                                        <option value="4">Abril</option>
                                        <option value="5">Mayo</option>
                                        <option value="6">Junio</option>
                                        <option value="7">Julio</option>
                                        <option value="8">Agosto</option>
                                        <option value="9">Septiembre</option>
                                        <option value="10">Octubre</option>
                                        <option value="11">Noviembre</option>
                                        <option value="12">Diciembre</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gen_ano" class="form-label">Año</label>
                                    <select class="form-control" id="gen_ano" name="ano" required>
                                        <option value="">Seleccionar año...</option>
                                        @for($year = date('Y'); $year >= 2020; $year--)
                                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Empleados</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="select_all_empleados">
                                        <label class="form-check-label" for="select_all_empleados">
                                            Seleccionar todos
                                        </label>
                                    </div>
                                    <div id="empleados_list" class="mt-2" style="max-height: 200px; overflow-y: auto;">
                                        <!-- Employee checkboxes will be loaded here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bonificacion_general" class="form-label">Bonificación General (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="bonificacion_general" name="bonificacion_general" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="descuento_general" class="form-label">Descuento General (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="descuento_general" name="descuento_general" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Generar Boletas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para ver detalle de boleta -->
    <div class="modal fade" id="detailBoletaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Boleta de Pago</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailBoletaContent">
                    <!-- Detail content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="imprimirBoleta()">Imprimir PDF</button>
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

    <script>
        var currentBoletaId = null;

        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#boletasTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('planilla.boletas.data') }}",
                    type: 'POST',
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.mes = $('#filter_mes').val();
                        d.ano = $('#filter_ano').val();
                        d.empleado_id = $('#filter_empleado').val();
                    }
                },
                columns: [
                    { data: 'codigo', name: 'codigo' },
                    { data: 'empleado', name: 'empleado' },
                    { data: 'periodo', name: 'periodo' },
                    { data: 'sueldo_base', name: 'sueldo_base' },
                    { data: 'bonificaciones', name: 'bonificaciones' },
                    { data: 'descuentos', name: 'descuentos' },
                    { data: 'neto_pagar', name: 'neto_pagar' },
                    { data: 'estado', name: 'estado' },
                    { data: 'acciones', name: 'acciones', orderable: false, searchable: false }
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json'
                }
            });

            // Load empleados for filters
            loadEmpleadosFilter();
            loadEmpleadosGenerate();

            // Set current month and year
            var currentDate = new Date();
            $('#filter_mes').val(currentDate.getMonth() + 1);
            $('#filter_ano').val(currentDate.getFullYear());
            $('#gen_mes').val(currentDate.getMonth() + 1);

            // Generate boletas form submission
            $('#generateBoletasForm').on('submit', function(e) {
                e.preventDefault();
                
                var selectedEmpleados = [];
                $('#empleados_list input[type="checkbox"]:checked').each(function() {
                    if ($(this).val() !== 'all') {
                        selectedEmpleados.push($(this).val());
                    }
                });

                if (selectedEmpleados.length === 0) {
                    Swal.fire('Error', 'Debe seleccionar al menos un empleado', 'error');
                    return;
                }

                var formData = $(this).serializeArray();
                formData.push({name: 'empleados', value: selectedEmpleados.join(',')});
                formData.push({name: '_token', value: '{{ csrf_token() }}'});

                $.ajax({
                    url: "{{ route('planilla.boletas.generate') }}",
                    type: 'POST',
                    data: $.param(formData),
                    success: function(response) {
                        $('#generateBoletasModal').modal('hide');
                        table.ajax.reload();
                        Swal.fire('Éxito', 'Boletas generadas correctamente', 'success');
                        $('#generateBoletasForm')[0].reset();
                        $('#empleados_list input[type="checkbox"]').prop('checked', false);
                    },
                    error: function(xhr) {
                        var errorMessage = 'Error al generar boletas';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                    }
                });
            });

            // Select all empleados checkbox
            $('#select_all_empleados').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('#empleados_list input[type="checkbox"]').prop('checked', isChecked);
            });
        });

        function loadEmpleadosFilter() {
            $.ajax({
                url: "{{ route('planilla.empleados.list') }}",
                type: 'GET',
                success: function(response) {
                    var select = $('#filter_empleado');
                    select.empty().append('<option value="">Todos los empleados</option>');
                    response.forEach(function(empleado) {
                        select.append('<option value="' + empleado.id + '">' + empleado.nombre_completo + '</option>');
                    });
                }
            });
        }

        function loadEmpleadosGenerate() {
            $.ajax({
                url: "{{ route('planilla.empleados.active') }}",
                type: 'GET',
                success: function(response) {
                    var container = $('#empleados_list');
                    container.empty();
                    response.forEach(function(empleado) {
                        container.append(
                            '<div class="form-check">' +
                                '<input class="form-check-input" type="checkbox" value="' + empleado.id + '" id="emp_' + empleado.id + '">' +
                                '<label class="form-check-label" for="emp_' + empleado.id + '">' +
                                    empleado.nombre_completo + ' - ' + empleado.dni +
                                '</label>' +
                            '</div>'
                        );
                    });
                }
            });
        }

        function filtrarBoletas() {
            $('#boletasTable').DataTable().ajax.reload();
        }

        function limpiarFiltros() {
            $('#filter_mes').val('');
            $('#filter_ano').val('');
            $('#filter_empleado').val('');
            $('#boletasTable').DataTable().ajax.reload();
        }

        function verDetalleBoleta(id) {
            $.ajax({
                url: "{{ route('planilla.boletas.show', '') }}/" + id,
                type: 'GET',
                success: function(response) {
                    currentBoletaId = id;
                    $('#detailBoletaContent').html(response.html);
                    $('#detailBoletaModal').modal('show');
                }
            });
        }

        function imprimirBoleta() {
            if (currentBoletaId) {
                window.open("{{ route('planilla.boletas.pdf', '') }}/" + currentBoletaId, '_blank');
            }
        }

        function exportarBoletas() {
            var mes = $('#filter_mes').val();
            var ano = $('#filter_ano').val();
            var empleado = $('#filter_empleado').val();
            
            var params = new URLSearchParams({
                mes: mes,
                ano: ano,
                empleado_id: empleado
            });

            window.open("{{ route('planilla.boletas.export') }}?" + params.toString(), '_blank');
        }

        function deleteBoleta(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esta acción!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('planilla.boletas.destroy', '') }}/" + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $('#boletasTable').DataTable().ajax.reload();
                            Swal.fire('Eliminado', 'La boleta ha sido eliminada', 'success');
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo eliminar la boleta', 'error');
                        }
                    });
                }
            });
        }

        function aprobarBoleta(id) {
            Swal.fire({
                title: '¿Aprobar boleta?',
                text: "Una vez aprobada no se podrá modificar",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, aprobar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('planilla.boletas.aprobar', '') }}/" + id,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $('#boletasTable').DataTable().ajax.reload();
                            Swal.fire('Aprobado', 'La boleta ha sido aprobada', 'success');
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo aprobar la boleta', 'error');
                        }
                    });
                }
            });
        }
    </script>
@endsection