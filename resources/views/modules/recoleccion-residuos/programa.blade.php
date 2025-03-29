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
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="plantaFiltro">Planta / Instalación</label>
                                        <select class="form-control" name="plantaFiltro" id="plantaFiltro">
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
                                        <label for="areaFiltro">Área</label>
                                        <select class="form-control" name="areaFiltro" id="areaFiltro">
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
                "url": '{{ route('pruebaacopio.getAllAcopio') }}',
                "data": function(d) {
                    d.empresa = $('#empresa').val(); // Obtener valor de Empresa
                    d.estado = $('#estado').val(); // Obtener valor de Estado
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
    </script>
@endsection
