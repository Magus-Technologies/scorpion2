@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PROGRAMA DE RECOLECCIÓN DE RESIDUOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">PROGRAMA DE RECOLECCIÓN DE RESIDUOS</div>
                                <div class="card-tools">
                                    <button id="generatePdfBtn" class="btn btn-primary">Generar PDF</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Empresa</label>
                                        <select class="form-control" name="empresa" id="empresa">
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
                                        <label for="planta">Planta / Instalación</label>
                                        <select class="form-control" name="planta" id="planta">
                                            <option value="">Todos</option>
                                            @foreach ($plantas as $planta)
                                                <option value="{{ $planta->denominacion_planta }}">
                                                    {{ $planta->denominacion_planta }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="area">Área</label>
                                        <select class="form-control" name="area" id="area">
                                            <option value="">Todos</option>
                                            @foreach ($areas as $area)
                                                <option data-id="{{ $area->id }}"
                                                    value="{{ $area->denominacion_area }}">
                                                    {{ $area->denominacion_area }}</option>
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
                                            <th>CÓDIGO</th>
                                            <th>PUNTO DE ACOPIO </th>
                                            <th>FRECUENCIA</th>
                                            <th>L</th>
                                            <th>M</th>
                                            <th>M</th>
                                            <th>J</th>
                                            <th>V</th>
                                            <th>S</th>
                                            <th>D</th>
                                            <th>DETALLES</th>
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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "pageLength": 100,
            "ajax": {
                "url": '{{ route('recoleccion.getAllAcopio') }}',
                "data": function(d) {
                    d.empresa = $('#empresa').val(); // Obtener valor de Empresa
                    d.area = $('#area').val(); // Obtener valor de Empresa
                    d.planta = $('#planta').val(); // Obtener valor de Estado
                },
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "columns": [{
                    "data": "codigo"
                },
                {
                    "data": "descripcion"
                },
                {
                    "data": "frecuencia"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.lun == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.mar == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.mie == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.jue == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.vie == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.sab == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.dom == 1 ? 'X' : '';
                    }
                },

                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.detalles ?? '-';
                    }
                },
            ]
        });
        
        $('#empresa, #planta, #area').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambian los selectores
        });


        $('#generatePdfBtn').on('click', function() {
            // Obtener los filtros actuales
            let empresa = $('#empresa').val();
            let planta = $('#planta').val();
            let area = $('#area').val();

            // Redirigir al controlador para generar el PDF
            window.location.href = `{{ route('generatePdf') }}?empresa=${empresa}&planta=${planta}&area=${area}`;
        });
    </script>
@endsection
