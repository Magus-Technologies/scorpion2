@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        .table>tbody>tr>td,
        .table>tbody>tr>th {
            padding: 9px 24px !important;
            font-size: .8rem !important;
        }
    </style>
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">REPORTE DE RECOLECCIÓN DE RESIDUOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">REPORTE DE RECOLECCIÓN DE RESIDUOS</div>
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
                                    <div><strong>{{ fechaFormateada() }}</strong></div>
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
                                        <h5 class="text-center">Cobertura de puntos de acopio <p class="text-center mt-2">
                                                <strong class="text-primary">{!! $cobertura->puntos_con_recoleccion !!} de
                                                    {{ $cobertura->total_puntos_acopio }}</strong>
                                            </p>
                                        </h5>

                                        <canvas id="gaugeCobertura"></canvas>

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

                                <div class="row my-4" style="width: 100%; height: 300px;">
                                    <div class="col-md-6" style="width: 50%; height: 300px;">
                                        <canvas id="barTiposResiduos"></canvas>
                                    </div>
                                    <div class="col-md-6" style="width: 50%; height: 300px;">
                                        <canvas id="piePorcentaje"></canvas>
                                    </div>
                                </div>

                                <div id="map" class="my-4" style="height: 500px; position: relative;"></div>

                                <div class="mt-4"
                                    style="position: absolute; bottom: 40px; right: 50px; z-index: 1000; background: white; width: 200px">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Kg</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="background-color: black; color: white;">NO REAPROVECHABLES</td>
                                                <td>{{ $totales['noreaprovechables'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: white;">PLÁSTICOS</td>
                                                <td>{{ $totales['plastico'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: yellow;">METÁLICOS</td>
                                                <td>{{ $totales['metales'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #4FC3F7;">PAPEL / CARTÓN</td>
                                                <td>{{ $totales['papelcarton'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #B0BEC5;">VIDRIO</td>
                                                <td>{{ $totales['vidrio'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #8D6E63;">ORGÁNICOS REAPROVECHABLES</td>
                                                <td>{{ $totales['organicos'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #A1887F;">ORGÁNICOS NO REAPROVECHABLES</td>
                                                <td>{{ $totales['organicos'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #F44336;">PELIGROSOS REAPROVECHABLES</td>
                                                <td>{{ $totales['peligrososnoreaprovechables'] }}</td>
                                            </tr>
                                            <tr>
                                                <td style="background-color: #D32F2F;">PELIGROSOS NO REAPROVECHABLES /
                                                    BIOCONTAMINADOS</td>
                                                <td>{{ $totales['hospitalariosbiocontaminados'] }}</td>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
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

        // Cobertura Gauge (simulado como bar)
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

        // Barras recolectados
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
        // Crear el gráfico de barras
        new Chart(document.getElementById('barTiposResiduos'), {
            type: 'bar', // Tipo gráfico de barras
            data: {
                labels: etiquetas, // Etiquetas (tipos de residuos)
                datasets: [{
                    label: 'Kg', // Etiqueta para el eje Y
                    data: datosRecoleccion, // Datos para las barras
                    backgroundColor: '#8b4513', // Color de las barras
                    borderColor: '#fff', // Color de borde
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false // No mostramos la leyenda
                    },
                    tooltip: {
                        enabled: true, // Activamos los tooltips para mostrar los valores
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.raw + ' Kg'; // Mostrar el valor en Kg
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true, // Aseguramos que el eje Y empiece desde 0
                        ticks: {
                            stepSize: 5, // Establecer el paso entre las divisiones del eje Y
                        }
                    }
                }
            }
        });

        // Pie chart
        new Chart(document.getElementById('piePorcentaje'), {
            type: 'pie', // Tipo pastel completo (no dona)
            data: {
                labels: etiquetas,
                datasets: [{
                    data: datosRecoleccion,
                    backgroundColor: ['#222', '#0000ff', '#999', '#ffff00', '#6666ff', '#8b4513', '#666',
                        '#ff0000'
                    ],
                    borderWidth: 2, // Añadir borde para separar las secciones
                    borderColor: '#fff', // Color del borde
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        enabled: true, // Activamos los tooltips
                        callbacks: {
                            label: function(tooltipItem) {
                                let total = tooltipItem.dataset.data.reduce((sum, currentValue) => sum +
                                    currentValue, 0);
                                let porcentaje = ((tooltipItem.raw / total) * 100).toFixed(1) +
                                    '%'; // Calcular el porcentaje
                                return porcentaje; // Mostrar solo el porcentaje en el tooltip
                            }
                        }
                    },
                    legend: {
                        display: false // No mostramos la leyenda
                    }
                }
            }
        });

        // Mapa Leaflet
        const map = L.map('map').setView([-12.05, -77.05], 7); // Lima, Perú centrado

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

        const points = @json($mapaAcopio); // tu array de Laravel con lat, lon, tiene_recoleccion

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
