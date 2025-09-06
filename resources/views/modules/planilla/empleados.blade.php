@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">{{ strtoupper('Gestión de Empleados - Planilla') }}</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Empleados de Planilla</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filtros -->
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label for="filter_mes" class="form-label">Mes</label>
                                    <select class="form-control" id="filter_mes" name="filter_mes">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $i == date('n') ? 'selected' : '' }}>
                                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label for="filter_ano" class="form-label">Año</label>
                                    <select class="form-control" id="filter_ano" name="filter_ano">
                                        @for($year = date('Y'); $year >= 2020; $year--)
                                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label>&nbsp;</label>
                                    <div class="d-block">
                                        <button class="btn btn-primary" onclick="filtrarDatos()">
                                            <i class="fas fa-filter"></i> Filtrar
                                        </button>
                                        <button class="btn btn-success ms-2" onclick="exportarEmpleados()">
                                            <i class="fas fa-file-excel"></i> Exportar Excel
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-sm" id="empleadosPlanillaTable" style="font-size: 12px;">
                                    <thead style="background-color: #1a73e8; color: white;">
                                        <tr>
                                            <th rowspan="2" class="text-center align-middle">N°</th>
                                            <th rowspan="2" class="text-center align-middle">APELLIDOS Y NOMBRES</th>
                                            <th rowspan="2" class="text-center align-middle">DNI</th>
                                            <th rowspan="2" class="text-center align-middle">Categoría</th>
                                            <th rowspan="2" class="text-center align-middle">CARGO U OCUPACION</th>
                                            <th rowspan="2" class="text-center align-middle">FECHA DE INGRESO</th>
                                            <th rowspan="2" class="text-center align-middle">PERIODO MENSUAL</th>
                                            <th rowspan="2" class="text-center align-middle">TAREA POR SEMANA</th>
                                            <th rowspan="2" class="text-center align-middle">FECHA DE CESE</th>
                                            <th rowspan="2" class="text-center align-middle">JORNAL</th>
                                            <th colspan="2" class="text-center">DÍAS LABORADOS</th>
                                            <th colspan="4" class="text-center">DÍAS LIBRES PAGADOS</th>
                                            <th rowspan="2" class="text-center align-middle">DESCANSO MÉDICO</th>
                                            <th rowspan="2" class="text-center align-middle">TIEMPO DE HORAS EXTRAS</th>
                                            <th rowspan="2" class="text-center align-middle">TOTAL DE DÍAS TRABAJADOS</th>
                                            <th rowspan="2" class="text-center align-middle">BÁSICO</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center">DÍAS</th>
                                            <th class="text-center">FERIADOS</th>
                                            <th class="text-center">VACACIONES</th>
                                            <th class="text-center">DESCANSO MÉDICO</th>
                                            <th class="text-center">TIEMPO DE HORAS EXTRAS</th>
                                            <th class="text-center">TOTAL DE DÍAS TRABAJADOS</th>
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


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#empleadosPlanillaTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('planilla.empleados.data') }}",
                    type: 'POST',
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.mes = $('#filter_mes').val();
                        d.ano = $('#filter_ano').val();
                        return d;
                    }
                },
                columns: [
                    { data: 'numero', name: 'numero', className: 'text-center' },
                    { data: 'nombre_completo', name: 'nombre_completo' },
                    { data: 'dni', name: 'dni', className: 'text-center' },
                    { data: 'categoria', name: 'categoria', className: 'text-center' },
                    { data: 'cargo', name: 'cargo' },
                    { data: 'fecha_ingreso', name: 'fecha_ingreso', className: 'text-center' },
                    { data: 'periodo_mensual', name: 'periodo_mensual', className: 'text-center' },
                    { data: 'tarea_semana', name: 'tarea_semana', className: 'text-center' },
                    { data: 'fecha_cese', name: 'fecha_cese', className: 'text-center' },
                    { data: 'jornal', name: 'jornal', className: 'text-right' },
                    { data: 'dias_laborados', name: 'dias_laborados', className: 'text-center' },
                    { data: 'feriados', name: 'feriados', className: 'text-center' },
                    { data: 'vacaciones', name: 'vacaciones', className: 'text-center' },
                    { data: 'descanso_medico', name: 'descanso_medico', className: 'text-center' },
                    { data: 'horas_extras', name: 'horas_extras', className: 'text-center' },
                    { data: 'total_dias_trabajados', name: 'total_dias_trabajados', className: 'text-center' },
                    { data: 'descanso_medico_2', name: 'descanso_medico_2', className: 'text-center' },
                    { data: 'horas_extras_2', name: 'horas_extras_2', className: 'text-center' },
                    { data: 'total_dias_2', name: 'total_dias_2', className: 'text-center' },
                    { data: 'basico', name: 'basico', className: 'text-right' }
                ],
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json'
                }
            });
        });

        function filtrarDatos() {
            $('#empleadosPlanillaTable').DataTable().ajax.reload();
        }

        function exportarEmpleados() {
            const mes = $('#filter_mes').val();
            const ano = $('#filter_ano').val();
            
            // Mostrar loading
            Swal.fire({
                title: 'Exportando...',
                text: 'Generando archivo Excel, por favor espere.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Crear formulario para enviar datos por POST
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('planilla.empleados.exportar') }}";
            form.style.display = 'none';
            
            // Agregar token CSRF
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Agregar mes
            const mesInput = document.createElement('input');
            mesInput.type = 'hidden';
            mesInput.name = 'mes';
            mesInput.value = mes;
            form.appendChild(mesInput);
            
            // Agregar año
            const anoInput = document.createElement('input');
            anoInput.type = 'hidden';
            anoInput.name = 'ano';
            anoInput.value = ano;
            form.appendChild(anoInput);
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
            
            // Cerrar loading después de un tiempo
            setTimeout(() => {
                Swal.close();
                Swal.fire({
                    icon: 'success',
                    title: '¡Exportación completada!',
                    text: 'El archivo se ha descargado correctamente.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 3000);
        }
    </script>
@endsection