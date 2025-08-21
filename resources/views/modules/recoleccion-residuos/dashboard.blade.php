@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Reporte</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Recolección de Residuos</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="empresa">Empresa</label>
                                    <select class="form-control" name="empresa" id="empresa">
                                        <option value="">Todos</option>
                                        @foreach ($empresas as $empresa)
                                            <option value="{{ $empresa->razon_social }}">{{ $empresa->razon_social }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="planta">Planta / Instalación</label>
                                    <select class="form-control" name="planta" id="planta">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="area">Área</label>
                                    <select class="form-control" name="area" id="area">
                                        <option value="">Todos</option>
                                        @foreach ($areas as $area)
                                            <option value="{{ $area->denominacion_area }}">{{ $area->denominacion_area }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="daterange">Rango de Fechas</label>
                                    <input type="text" id="daterange" name="daterange" class="form-control"
                                        placeholder="Seleccione un rango de fechas" autocomplete="off" />
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tablaResiduos" class="table table-bordered text-center" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">CÓDIGO</th>
                                            <th rowspan="2">DESCRIPCIÓN</th>
                                            <th colspan="{{ count($tiposResiduos) }}">TIPO DE RESIDUOS</th>
                                            <th rowspan="2">TOTAL<br>KILOS</th>
                                            <th rowspan="2">%</th>
                                        </tr>
                                        <tr>
                                            @foreach ($tiposResiduos as $tipo)
                                                <th style="background-color: {{ $tipo->color }}; color: white;">
                                                    {{ $tipo->nombre }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2">TOTAL</th>
                                            @foreach ($tiposResiduos as $tipo)
                                                <th>
                                                    <span id="total_tipo_{{ $tipo->id }}"></span><br>
                                                    <small>(<span id="porcentaje_tipo_{{ $tipo->id }}"></span>%)</small>
                                                </th>
                                            @endforeach
                                            <th id="total_suma"></th>
                                            <th id="total_porcentaje"></th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <!-- DataTable AJAX llenará los datos -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        let tabla = null;
        let token = "{{ csrf_token() }}";
        let lastResponse = null;
        var tiposResiduos = @json($tiposResiduos);

        // Función para obtener filtros
        function getFilters() {
            return {
                empresa: $('#empresa').val(),
                planta: $('#planta').val(),
                area: $('#area').val(),
                daterange: $('#daterange').val(),
                _token: token
            };
        }

        // Función para cargar datos (disponible globalmente)
        function cargarDatos() {
            $.ajax({
                url: '{{ route('recoleccion.data') }}',
                type: 'POST',
                data: getFilters(),
                success: function(response) {
                    lastResponse = response;
                    
                    // Destruir tabla existente si existe
                    if (tabla) {
                        tabla.destroy();
                    }
                    
                    // Crear nueva tabla
                    tabla = $('#tablaResiduos').DataTable({
                        destroy: true,
                        processing: true,
                        serverSide: false,
                        searching: false,
                        paging: false,
                        info: false,
                        data: response.data,
                        columns: response.columns,
                        order: [[0, 'asc']], // Ordenar por la primera columna (CÓDIGO) de forma ascendente
                        drawCallback: function(settings) {
                            // Calcular y mostrar totales con porcentajes
                            if (lastResponse && lastResponse.totales) {
                                let totalGeneral = lastResponse.totales.suma || 0;
                                
                                tiposResiduos.forEach(function(tipo) {
                                    let cantidad = lastResponse.totales['tipo_' + tipo.id] || 0;
                                    let porcentaje = totalGeneral > 0 ? ((cantidad / totalGeneral) * 100).toFixed(1) : 0;
                                    
                                    $('#total_tipo_' + tipo.id).text(cantidad);
                                    $('#porcentaje_tipo_' + tipo.id).text(porcentaje);
                                });
                                
                                $('#total_suma').text(totalGeneral);
                                $('#total_porcentaje').text('100%');
                            }
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar datos:', error);
                }
            });
        }

        // Datepicker
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null,
            onClose: function(selectedDates, dateStr, instance) {
                cargarDatos();
            }
        });

        $(document).ready(function() {
            // Cargar datos inicialmente
            cargarDatos();
            
            $('#empresa').change(function() {
                let empresa = $(this).val();
                $.ajax({
                    url: '{{ route('cotizacion.getPlanta') }}',
                    type: 'GET',
                    data: {
                        nombre: empresa,
                        _token: token
                    },
                    success: function(data) {
                        $('#planta').empty().append('<option value="">Todos</option>');
                        $.each(data, function(index, planta) {
                            $('#planta').append('<option value="' + planta
                                .denominacion_planta + '">' + planta
                                .denominacion_planta + '</option>');
                        });
                        $('#planta').trigger('change'); // Recargar áreas al cambiar planta
                    }
                });
            });

            $('#planta').change(function() {
                let planta = $(this).val();
                $.ajax({
                    url: '{{ route('lugares.getAreas') }}',
                    type: 'GET',
                    data: {
                        planta: planta,
                        _token: token
                    },
                    success: function(data) {
                        $('#area').empty().append('<option value="">Todos</option>');
                        $.each(data, function(index, area) {
                            $('#area').append('<option value="' + area
                                .denominacion_area + '">' + area.denominacion_area +
                                '</option>');
                        });
                    }
                });
            });

            // Recargar tabla al cambiar filtros
            $('#empresa, #planta, #area').change(function() {
                cargarDatos();
            });
        });
    </script>
@endsection
