@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
            <form method="GET" action="{{ route('recoleccion.grafica') }}" class="row g-2 mb-3" id="formFiltros">
                <div class="col-md-3">
                    <label for="empresa" class="form-label">Empresa</label>
                    <select class="form-select" id="empresa" name="empresa">
                        <option value="">Todas</option>
                        @foreach ($empresas as $empresa)
                            <option value="{{ $empresa->razon_social }}"
                                {{ request('empresa') == $empresa->razon_social ? 'selected' : '' }}>
                                {{ $empresa->razon_social }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="planta" class="form-label">Planta</label>
                    <select class="form-select" id="planta" name="planta">
                        <option value="">Todas</option>
                        @foreach ($plantas as $planta)
                            <option value="{{ $planta->denominacion_planta }}"
                                {{ request('planta') == $planta->denominacion_planta ? 'selected' : '' }}>
                                {{ $planta->denominacion_planta }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="orden_numero" class="form-label">Nº Orden</label>
                    <select class="form-select" id="orden_numero" name="orden_numero">
                        <option value="">Todos</option>
                        @foreach ($ordenes as $orden)
                            <option value="{{ $orden->orden_numero }}"
                                {{ request('orden_numero') == $orden->orden_numero ? 'selected' : '' }}>
                                {{ $orden->orden_numero }} - {{ $orden->servicio }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="text" class="form-control" id="fecha" name="fecha" value="{{ request('fecha') }}"
                        autocomplete="off">
                </div>
            </form>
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
                            <canvas id="barKgRecoleccion1" height="150"></canvas>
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
                            <canvas id="barKgRecoleccion2" height="150"></canvas>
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
                                                <span class="legend-color-dot" style="background:#000000"></span>
                                                NO REAPROVECHABLES
                                            </td>
                                            <td>{{ $totales['noreaprovechables'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot"
                                                    style="background:white; border:1px solid #ddd;"></span>
                                                PLÁSTICOS
                                            </td>
                                            <td>{{ $totales['plastico'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <span class="legend-color-dot" style="background:#ffff00"></span>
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

    <div id="info-panel"
        style="position: fixed; right: 20px; top: 50%; transform: translateY(-50%); width: 300px; height: auto; background: white; padding: 15px; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2); display: none; z-index: 999;">
        <h5 id="info-title"></h5>
        <img id="info-image" src="" alt="Imagen del lugar" style="width: 100%; border-radius: 5px;">
        <p id="info-code"></p>
        <div id="info-details"></div>
        <button onclick="closeInfoPanel()"
            style="background: red; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar</button>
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
            'NO REAPROVECHABLES', 'PLÁSTICOS', 'METÁLICOS', 'PAPEL / CARTÓN',
            'VIDRIO', 'ORGÁNICOS REAPROVECHABLES', 'ORGÁNICOS NO REAPROVECHABLES',
            'PELIGROSOS REAPROVECHABLES', 'PELIGROSOS NO REAPROVECHABLES / BIOCONTAMINADOS'
        ];

        const colores = ['#000000', '#ddd', '#ffff00', '#4FC3F7', '#B0BEC5', '#8D6E63', '#A1887F', '#F44336', '#D32F2F'];

        const datosRecoleccion = <?php echo json_encode(array_values($valores)); ?>;
        // Cobertura Gauge (simulado como doughnut)
        new Chart(document.getElementById('gaugeCobertura'), {
            type: 'doughnut',
            data: {
                labels: ['Cobertura', 'Faltante'],
                datasets: [{
                    label: 'Cobertura',
                    data: [{{ $cobertura->porcentaje }}, {{ 100 - $cobertura->porcentaje }}],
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
                    },
                    datalabels: {
                        color: '#333',
                        anchor: 'center',
                        align: 'center',
                        font: {
                            size: 16,
                            weight: 'bold'
                        },
                        formatter: function(value, context) {
                            // Mostrar etiqueta para ambos sectores
                            if (context.dataIndex === 0) {
                                return Math.round(value) + '%';
                            } else {
                                return Math.round(value) + '%';
                            }
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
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
            },
            options: {
                plugins: {
                    datalabels: {
                        anchor: 'end', // Puedes cambiar a 'center' o 'start' según prefieras
                        align: 'end', // Puedes cambiar a 'center' o 'start' según prefieras
                        color: '#000',
                        font: {
                            weight: 'bold'
                        },
                        formatter: function(value) {
                            return value + ' Kg';
                        }
                    },
                    legend: {
                        display: false
                    }
                }
            },
            plugins: [ChartDataLabels]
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
            },
            options: {
                plugins: {
                    datalabels: {
                        anchor: 'end',
                        align: 'end',
                        color: '#000',
                        font: {
                            weight: 'bold'
                        },
                        formatter: function(value) {
                            return value + ' Kg';
                        }
                    },
                    legend: {
                        display: false
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

        // Tipos de residuos (barras verticales)
        new Chart(document.getElementById('barTiposResiduos'), {
            type: 'bar',
            data: {
                labels: etiquetas,
                datasets: [{
                    label: 'Kg',
                    data: datosRecoleccion,
                    backgroundColor: colores,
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
                    },
                    datalabels: {
                        display: function(context) {
                            return context.dataset.data[context.dataIndex] > 0;
                        },
                        color: '#fff',
                        anchor: 'center',
                        align: 'center',
                        font: {
                            weight: 'bold'
                        },
                        formatter: function(value, context) {
                            return value + ' Kg';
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
            },
            plugins: [ChartDataLabels]
        });

        // Pie chart
        new Chart(document.getElementById('piePorcentaje'), {
            type: 'pie',
            data: {
                labels: etiquetas,
                datasets: [{
                    data: datosRecoleccion,
                    backgroundColor: [
                        '#222', '#0000ff', '#999', '#ffff00',
                        '#6666ff', '#8b4513', '#666', '#ff0000'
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
                                let porcentaje = ((tooltipItem.raw / total) * 100).toFixed(1) + '%';
                                return tooltipItem.label + ': ' + tooltipItem.raw + ' Kg (' + porcentaje + ')';
                            }
                        }
                    },
                    legend: {
                        display: false
                    },
                    datalabels: {
                        display: function(context) {
                            // Solo muestra etiqueta si el valor es mayor a 0
                            return context.dataset.data[context.dataIndex] > 0;
                        },
                        color: '#fff',
                        anchor: 'end',
                        align: 'start',
                        font: {
                            weight: 'bold'
                        },
                        formatter: function(value, context) {
                            let total = context.chart.data.datasets[0].data.reduce((sum, currentValue) => sum +
                                currentValue, 0);
                            let porcentaje = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return value + ' Kg\n(' + porcentaje + '%)';
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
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
        const bounds = [];
        points.forEach(point => {
            const lat = parseFloat(point.lat);
            const lon = parseFloat(point.lon);

            if (isNaN(lat) || isNaN(lon)) return; // Salta puntos inválidos
            bounds.push([lat, lon]);

            const icon = point.tiene_recoleccion === 1 ? greenIcon : redIcon;
            console.log(`Punto: ${point.lugar}, Lat: ${lat}, Lon: ${lon}, Icono: ${icon.options.iconUrl}`);
            let marker = L.marker([lat, lon], {
                    icon
                })
                .addTo(map)
                .on("click", function() {
                    showInfoPanel(point);
                }).bindTooltip(`
            <img src="{{ env('APP_URL') }}/storage/${point.vista}" 
                style="width: 100px; height: 100px; border-radius: 5px;">
        `, {
                    permanent: false,
                    direction: "top",
                    opacity: 0.9
                });
        });
        if (bounds.length > 0) {
            map.fitBounds(bounds, {
                padding: [30, 30]
            }); // padding opcional para que no queden pegados al borde
        }

        function showInfoPanel(lugar) {
            // Si el lugar es una cadena, conviértelo en un objeto
            if (typeof lugar === "string") {
                lugar = JSON.parse(lugar);
            }

            $("#info-title").text(lugar.lugar);
            $("#info-image").attr("src", `{{ env('APP_URL') }}/storage/${lugar.vista}`);
            $("#info-code").text("Código: " + lugar.codigo);
            $("#info-panel").fadeIn();

            // Mostrar más detalles
            let details = `
                <p><strong>Planta:</strong> ${lugar.planta}</p>
                <p><strong>Área:</strong> ${lugar.area}</p>
                <p><strong>Clasificación:</strong> ${lugar.clasificacion}</p>
                <p><strong>Latitud:</strong> ${lugar.lat}</p>
                <p><strong>Longitud:</strong> ${lugar.lon}</p>
                <p><strong>Observaciones:</strong> ${lugar.obs ?? '-'}</p>
            `;
            $("#info-details").html(details);
        }

        function closeInfoPanel() {
            $("#info-panel").fadeOut();
        }

        flatpickr("#fecha", {
            dateFormat: "Y-m-d"
        });


        $('#formFiltros select, #formFiltros input[type="text"][name="fecha"]').change(function() {
            $('#formFiltros').submit();
        });
    </script>
@endsection
