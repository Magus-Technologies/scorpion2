@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Código de Basilea</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Codigo de Basilea</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="card-tools">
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" class="form-control"
                                            placeholder="Seleccione un rango de fechas" />
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="card-body">
                            <div class="container-fluid p-3">
                                <div class="d-flex justify-content-between align-items-center p-2 bg-light border">
                                    <h3>REPORTE DE RECOLECCIÓN DE RESIDUOS</h3>
                                    <div><strong>28MAR2025</strong></div>
                                </div>

                                <div class="row text-center my-2">
                                    <div class="col">
                                        <strong>Horas de servicio</strong><br>
                                        <span class="text-primary">06:35:07</span>
                                    </div>
                                    <div class="col">
                                        <strong>Promedio por punto de acopio</strong><br>
                                        <span class="text-primary">00:25:00</span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <h5 class="text-center">Cobertura de puntos de acopio</h5>
                                        <canvas id="gaugeCobertura"></canvas>
                                        <p class="text-center mt-2"><strong class="text-primary">19 de 20</strong></p>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-center">Kg. de residuos recolectados</h5>
                                        <canvas id="barKgRecoleccion1"></canvas>
                                    </div>
                                    <div class="col-md-4">
                                        <h5 class="text-center">&nbsp;</h5>
                                        <canvas id="barKgRecoleccion2"></canvas>
                                    </div>
                                </div>

                                <div class="row my-4">
                                    <div class="col-md-6">
                                        <canvas id="barTiposResiduos"></canvas>
                                    </div>
                                    <div class="col-md-6">
                                        <canvas id="piePorcentaje"></canvas>
                                    </div>
                                </div>

                                <div id="map" class="my-4" style="height: 500px"></div>

                                <div class="mt-4">
                                    <h5>RESUMEN</h5>
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Kg</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>No peligrosos</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Reaprovechables</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Puntos críticos</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Mal acopiados</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Papel y cartón</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Vidrio</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Orgánicos reaprovechables</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Orgánicos no reaprovechables</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Peligrosos biocontaminados</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Peligrosos químicos</td>
                                                <td>8.0</td>
                                            </tr>
                                            <tr>
                                                <td>Desechos varios</td>
                                                <td>8.0</td>
                                            </tr>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Cobertura Gauge (simulado como bar)
        new Chart(document.getElementById('gaugeCobertura'), {
            type: 'doughnut',
            data: {
                labels: ['Cobertura'],
                datasets: [{
                    label: 'Cobertura',
                    data: [95, 5],
                    backgroundColor: ['#4caf50', '#e0e0e0'],
                    borderWidth: 0
                }]
            },
            options: {
                circumference: 180,
                rotation: 270,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Barras recolectados
        new Chart(document.getElementById('barKgRecoleccion1'), {
            type: 'bar',
            data: {
                labels: ['No peligroso', 'Peligroso'],
                datasets: [{
                    label: 'Kg promedio',
                    data: [5.5, 2.5],
                    backgroundColor: ['green', 'red']
                }]
            }
        });

        new Chart(document.getElementById('barKgRecoleccion2'), {
            type: 'bar',
            data: {
                labels: ['No reaprov.', 'Reaprov.'],
                datasets: [{
                    label: 'Kg promedio',
                    data: [4.2, 5.8],
                    backgroundColor: ['red', 'green']
                }]
            }
        });

        // Tipos de residuos (barras verticales)
        new Chart(document.getElementById('barTiposResiduos'), {
            type: 'bar',
            data: {
                labels: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'],
                datasets: [{
                    label: 'Kg',
                    data: [2, 7, 3, 6, 10, 45, 1, 8],
                    backgroundColor: 'saddlebrown'
                }]
            }
        });

        // Pie chart
        new Chart(document.getElementById('piePorcentaje'), {
            type: 'pie',
            data: {
                labels: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'],
                datasets: [{
                    data: [6, 8, 8, 10, 11, 21, 8, 10, 9, 9],
                    backgroundColor: ['#222', '#0000ff', '#999', '#ffff00', '#6666ff', '#8b4513', '#666',
                        '#ff0000', '#cc0000', '#990000'
                    ]
                }]
            }
        });

        // Mapa Leaflet
        const map = L.map('map').setView([-12.05, -77.05], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        const points = [
            [-12.049, -77.04],
            [-12.051, -77.045],
            [-12.053, -77.05],
            [-12.055, -77.055],
            [-12.056, -77.06]
        ];
        points.forEach(([lat, lng]) => L.marker([lat, lng]).addTo(map));
    </script>
@endsection
