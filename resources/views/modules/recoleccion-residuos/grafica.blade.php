@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        .dashboard-metric {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 14px 10px;
            min-width: 120px;
            box-shadow: 0 2px 6px #e0e0e0;
            margin-bottom: 10px;
        }
        .dashboard-metric strong {
            font-size: 1.12rem;
        }
        .dashboard-card {
            box-shadow: 0 4px 20px #0001;
            border-radius: 12px;
            padding: 20px 18px 10px 18px;
            background: #fff;
            margin-bottom: 22px;
        }
        .card-title {
            font-size: 1.3rem;
        }
        #map {
            border-radius: 10px;
            box-shadow: 0 2px 10px #bdbdbd;
            width: 100%;
            height: 410px;
        }
        .legend-fixed {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 6px #bdbdbd80;
            padding: 10px 4px 8px 4px;
            margin-left: 16px;
            height: 410px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        .legend-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
            text-align: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
        }
        .table-responsive {
            max-height: 100%;
            overflow-x: auto;
            overflow-y: auto;
        }
        .legend-table-compact {
            font-size: .80rem;
            width: 100%;
            table-layout: fixed;
        }
        .legend-table-compact th,
        .legend-table-compact td {
            padding: 3px 4px !important;
            vertical-align: middle;
            text-align: left;
        }
        .legend-table-compact thead th {
            background: #222;
            color: #fff;
            border: none;
            font-size: .83rem;
        }
        .legend-table-compact tbody tr td:first-child {
            border-left: 4px solid transparent;
            max-width: 90px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .legend-table-compact tbody tr td:last-child {
            text-align: right;
            font-weight: 500;
        }
        .legend-table-compact tr {
            height: 20px;
            transition: background .15s;
        }
        .legend-table-compact tbody tr:hover {
            background: #f6f6f6;
        }
        /* Circulo color para la leyenda */
        .legend-color-dot {
            display: inline-block;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            margin-right: 5px;
            vertical-align: middle;
        }
        @media (max-width: 991px) {
            .map-legend-row {
                flex-direction: column;
            }
            .legend-fixed {
                margin-left: 0;
                margin-top: 18px;
                width: 100%;
                height: auto;
            }
            #map {
                height: 330px;
            }
        }
        @media (max-width: 575px) {
            .dashboard-card {
                padding: 8px 2vw;
            }
            .dashboard-metric {
                font-size: .96rem;
                min-width: unset;
                padding: 10px 6px;
            }
        }
        .table>tbody>tr>td,
        .table>tbody>tr>th {
            padding: 7px 10px !important;
        }
        .card h6 {
            color: #2266cc;
            font-weight: 600;
            letter-spacing: .5px;
        }
        .dashboard-card, .dashboard-metric, .legend-fixed, .card {
            transition: box-shadow .2s, transform .2s;
        }
        .dashboard-card:hover, .dashboard-metric:hover, .legend-fixed:hover, .card:hover {
            box-shadow: 0 4px 24px #bdbdbd55;
            transform: translateY(-2px) scale(1.01);
        }
    </style>
    <div class="container">
        <div class="page-inner">
            <div class="d-flex flex-column flex-md-row pt-2 pb-4 align-items-md-center gap-2">
                <h3 class="fw-bold mb-0">Reporte de Recolección de Residuos</h3>
                <div class="ms-md-auto">
                    <a class="btn btn-primary shadow-sm px-3" href="{{ route('dashboard') }}">
                        <i class="fas fa-arrow-left"></i> Retornar
                    </a>
                </div>
            </div>
            <div class="dashboard-card">
                <div class="row mb-3">
                    <div class="col-12 col-md-4">
                        <div class="dashboard-metric text-center">
                            <strong>Horas de servicio</strong><br>
                            <span class="text-primary fs-5">06:35:07</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="dashboard-metric text-center">
                            <strong>Promedio por punto de acopio</strong><br>
                            <span class="text-primary fs-5">00:25:00</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="dashboard-metric text-center">
                            <strong>Cobertura puntos de acopio</strong><br>
                            <span class="text-success fs-5">
                                <strong>{!! $cobertura->puntos_con_recoleccion !!} de
                                    {{ $cobertura->total_puntos_acopio }}</strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row chart-section mb-4">
                    <div class="col-md-4">
                        <div class="card p-2 h-100 d-flex flex-column justify-content-between">
                            <h6 class="text-center mb-1">Kg. de residuos recolectados</h6>
                            <canvas id="barKgRecoleccion1" height="120"></canvas>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="row">
                            <div class="col-6">
                                <div class="card p-2">
                                    <h6 class="text-center mb-1" style="font-size: .97rem;">Cobertura</h6>
                                    <canvas id="gaugeCobertura" height="90"></canvas>
                                    <div class="text-success text-center mt-1" style="font-size:.95rem;">
                                        <strong>{!! $cobertura->puntos_con_recoleccion !!} de {{ $cobertura->total_puntos_acopio }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card p-2">
                                    <h6 class="text-center mb-1" style="font-size: .97rem;">Porcentaje por tipo</h6>
                                    <canvas id="piePorcentaje" height="90"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-2 h-100 d-flex flex-column justify-content-between">
                            <h6 class="text-center mb-1">No reaprovechables vs Reaprovechables</h6>
                            <canvas id="barKgRecoleccion2" height="120"></canvas>
                        </div>
                    </div>
                </div>
                <div class="row map-legend-row d-flex">
                    <div class="col-md-8">
                        <div class="card p-2 h-100">
                            <h6 class="text-center mb-1">Mapa de puntos de acopio</h6>
                            <div id="map"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="legend-fixed">
                            <div class="legend-title">Leyenda residuos (Kg)</div>
                            <div class="table-responsive p-0">
                                <table class="table table-sm table-bordered mb-0 legend-table-compact">
                                    <thead>
                                        <tr>
                                            <th style="width:70%;">Tipo</th>
                                            <th style="width:30%;text-align:right;">Kg</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:black"></span>
                                                NO REAPROVECHABLES
                                            </td>
                                            <td>{{ $totales['noreaprovechables'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:white; border:1px solid #ddd;"></span>
                                                PLÁSTICOS
                                            </td>
                                            <td>{{ $totales['plastico'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:yellow"></span>
                                                METÁLICOS
                                            </td>
                                            <td>{{ $totales['metales'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#4FC3F7"></span>
                                                PAPEL / CARTÓN
                                            </td>
                                            <td>{{ $totales['papelcarton'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#B0BEC5"></span>
                                                VIDRIO
                                            </td>
                                            <td>{{ $totales['vidrio'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#8D6E63"></span>
                                                ORGÁNICOS REAPROVECHABLES
                                            </td>
                                            <td>{{ $totales['organicos'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#A1887F"></span>
                                                ORGÁNICOS NO REAPROVECHABLES
                                            </td>
                                            <td>{{ $totales['organicos'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#F44336"></span>
                                                PELIGROSOS REAPROVECHABLES
                                            </td>
                                            <td>{{ $totales['peligrososnoreaprovechables'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#D32F2F"></span>
                                                PELIGROSOS NO REAPROVECHABLES / BIOCONTAMINADOS
                                            </td>
                                            <td>{{ $totales['hospitalariosbiocontaminados'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row chart-section mt-4">
                    <div class="col-md-12">
                        <div class="card p-2">
                            <h6 class="text-center mb-1">Tipos de residuos recolectados</h6>
                            <canvas id="barTiposResiduos" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Librerías JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script>
        const etiquetas = [
            'No reaprovechables', 'Plástico', 'Metales', 'Papel Cartón',
            'Vidrio', 'Orgánicos', 'Peligrosos no reaprovechables',
            'Hospitalarios biocontaminados'
        ];
        const datosRecoleccion = <?php echo json_encode(array_values($valores)); ?>;

        // Cobertura Gauge (simulado como doughnut)
        new Chart(document.getElementById('gaugeCobertura'), {
            type: 'doughnut',
            data: {
                labels: ['Cobertura'],
                datasets: [{
                    label: 'Cobertura',
                    data: [{{ $cobertura->porcentaje }},
                        {{ $cobertura->total_puntos_acopio - $cobertura->puntos_con_recoleccion }}
                    ],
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

        let noPeligroso = {{ $totalesPeligros }};
        let peligroso = {{ $totalesNoPeligros }};

        new Chart(document.getElementById('barKgRecoleccion1'), {
            type: 'bar',
            data: {
                labels: ['No peligroso', 'Peligroso'],
                datasets: [{
                    label: 'Kg promedio',
                    data: [noPeligroso, peligroso],
                    backgroundColor: ['green', 'red']
                }]
            }
        });

        let noreaprovechables = {{ $noreaprovechables }};
        let reaprovechables = {{ $reaprovechables }};
        new Chart(document.getElementById('barKgRecoleccion2'), {
            type: 'bar',
            data: {
                labels: ['No reaprov.', 'Reaprov.'],
                datasets: [{
                    label: 'Kg promedio',
                    data: [noreaprovechables, reaprovechables],
                    backgroundColor: ['red', 'green']
                }]
            }
        });

        // Tipos de residuos (barras verticales)
        new Chart(document.getElementById('barTiposResiduos'), {
            type: 'bar',
            data: {
                labels: etiquetas,
                datasets: [{
                    label: 'Kg',
                    data: datosRecoleccion,
                    backgroundColor: '#8b4513',
                    borderColor: '#fff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.raw + ' Kg';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 5,
                        }
                    }
                }
            }
        });

        // Pie chart
        new Chart(document.getElementById('piePorcentaje'), {
            type: 'pie',
            data: {
                labels: etiquetas,
                datasets: [{
                    data: datosRecoleccion,
                    backgroundColor: ['#222', '#0000ff', '#999', '#ffff00', '#6666ff', '#8b4513', '#666',
                        '#ff0000'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        enabled: true,
                        callbacks: {
                            label: function(tooltipItem) {
                                let total = tooltipItem.dataset.data.reduce((sum, currentValue) => sum +
                                    currentValue, 0);
                                let porcentaje = ((tooltipItem.raw / total) * 100).toFixed(1) +
                                    '%';
                                return porcentaje;
                            }
                        }
                    },
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Mapa Leaflet
        const map = L.map('map').setView([-12.05, -77.05], 7);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const greenIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        const redIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        const points = @json($mapaAcopio);

        points.forEach(point => {
            const lat = parseFloat(point.lat);
            const lon = parseFloat(point.lon);

            const icon = point.tiene_recoleccion === 1 ? greenIcon : redIcon;

            L.marker([lat, lon], {
                    icon
                }).addTo(map)
                .bindPopup(`Recolección: ${point.tiene_recoleccion ? 'Sí' : 'No'}`);
        });
    </script>
@endsection