<!-- filepath: c:\laragon\www\scorpion\resources\views\modules\recoleccion-residuos\reporte.blade.php -->
@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
    <style>
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .filter-panel {
            margin-bottom: 1rem;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
        }
        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }
        .filter-item {
            flex: 1;
            min-width: 150px;
        }
        .filter-item label {
            font-size: 0.8rem;
            font-weight: bold;
            margin-bottom: 3px;
            display: block;
        }
        .filter-note {
            font-size: 0.7rem;
            color: #dc3545;
            font-style: italic;
            margin-top: 3px;
        }
        .card-header-blue {
            background: #6c9bd1;
            color: white;
            padding: 5px;
            text-align: center;
            border-top-left-radius: 4px;
            border-top-right-radius: 4px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .chart-container {
            height: 250px;
        }
        .data-table th {
            background-color: #495057;
            color: white;
            font-size: 0.75rem;
        }
    </style>

    <div class="container">
        <!-- Header y título -->
        <div class="header-actions">
            <h4>Reporte de Recolección de Residuos</h4>
            <div>
                <a class="btn btn-primary btn-sm" href="{{ route('recoleccion.grafica') }}">
                    <i class="fas fa-arrow-left"></i> Regresar a Gráficas
                </a>
            </div>
        </div>
        
        <!-- Panel de filtros flotante (colapsable) -->
        <div class="filter-panel">
            <form method="GET" action="{{ route('recoleccion.reporte') }}" id="formFiltros">
                <div class="filter-row">
                    <div class="filter-item">
                        <label for="empresa">Empresa / Compañía</label>
                        <select class="form-select form-select-sm" id="empresa" name="empresa">
                            <option value="">Todas</option>
                            @if(isset($empresas))
                                @foreach($empresas as $empresa)
                                    <option value="{{ $empresa->id }}">{{ $empresa->razon_social }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="filter-note">Mostrar según logueo</div>
                    </div>
                    <div class="filter-item">
                        <label for="planta">Planta / Instalación</label>
                        <select class="form-select form-select-sm" id="planta" name="planta">
                            <option value="">Todas</option>
                            @if(isset($plantas))
                                @foreach($plantas as $planta)
                                    <option value="{{ $planta->id }}">{{ $planta->denominacion_planta }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="filter-note">Mostrar según logueo</div>
                    </div>
                    <div class="filter-item">
                        <label for="area">Área</label>
                        <select class="form-select form-select-sm" id="area" name="area">
                            <option value="">Todas</option>
                            @if(isset($areas))
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->denominacion }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="filter-note">Filtrar según planta</div>
                    </div>
                    <div class="filter-item">
                        <label for="fecha">Rango de fechas</label>
                        <input type="text" class="form-control form-control-sm" id="fecha" name="fecha">
                        <div class="filter-note">Rangos de fecha</div>
                    </div>
                    <div class="filter-item">
                        <label for="generador">Generador</label>
                        <select class="form-select form-select-sm" id="generador" name="generador">
                            <option value="">Todos</option>
                            @if(isset($generadores))
                                @foreach($generadores as $generador)
                                    <option value="{{ $generador->id }}">{{ $generador->nombre }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="filter-note">Por defecto "Todos"</div>
                    </div>
                    <div class="filter-item">
                        <label for="datos_generador">Datos del generador</label>
                        <input type="text" class="form-control form-control-sm" id="datos_generador" name="datos_generador">
                        <div class="filter-note">Por defecto "Todos"</div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Contenido principal -->
        <div class="row mb-3">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header-blue">Según sus Características</div>
                    <div class="card-body p-2">
                        <table class="table table-bordered table-sm data-table">
                            <thead>
                                <tr>
                                    <th>ÁREA</th>
                                    <th>PELIGROSO</th>
                                    <th>NO PELIGROSO</th>
                                    <th>RÉGIMEN ESPECIAL</th>
                                    <th>TOTAL</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total_peligroso = 0;
                                    $total_no_peligroso = 0;
                                    $total_regimen_especial = 0;
                                    $total_general = 0;
                                    
                                    // Datos ficticios para demostración
                                    $areas_data_ficticios = [
                                        (object)['area' => 'Mina', 'peligroso' => 25, 'no_peligroso' => 852, 'regimen_especial' => 900, 'total' => 1777, 'porcentaje' => 35],
                                        (object)['area' => 'Medio Ambiente', 'peligroso' => 85, 'no_peligroso' => 215, 'regimen_especial' => 10, 'total' => 240, 'porcentaje' => 5],
                                        (object)['area' => 'Planta', 'peligroso' => 63, 'no_peligroso' => 1550, 'regimen_especial' => 740, 'total' => 2353, 'porcentaje' => 47],
                                        (object)['area' => 'Geología', 'peligroso' => 85, 'no_peligroso' => 320, 'regimen_especial' => 50, 'total' => 455, 'porcentaje' => 9],
                                        (object)['area' => 'Laboratorio', 'peligroso' => 2, 'no_peligroso' => 30, 'regimen_especial' => 2, 'total' => 34, 'porcentaje' => 2],
                                        (object)['area' => 'Campamentos', 'peligroso' => 10, 'no_peligroso' => 50, 'regimen_especial' => 80, 'total' => 140, 'porcentaje' => 3]
                                    ];
                                    
                                    foreach($areas_data_ficticios as $area) {
                                        $total_peligroso += $area->peligroso;
                                        $total_no_peligroso += $area->no_peligroso;
                                        $total_regimen_especial += $area->regimen_especial;
                                        $total_general += $area->total;
                                    }
                                @endphp
                                
                                @foreach ($areas_data_ficticios as $area)
                                    <tr>
                                        <td style="text-align: left; font-weight: bold;">{{ $area->area }}</td>
                                        <td>{{ number_format($area->peligroso, 1) }}</td>
                                        <td>{{ number_format($area->no_peligroso, 1) }}</td>
                                        <td>{{ number_format($area->regimen_especial, 1) }}</td>
                                        <td style="font-weight: bold;">{{ number_format($area->total, 1) }}</td>
                                        <td>{{ $area->porcentaje }}%</td>
                                    </tr>
                                @endforeach
                                <tr style="background-color: #e9ecef; font-weight: bold;">
                                    <td style="text-align: left;">TOTAL</td>
                                    <td>{{ number_format($total_peligroso, 1) }}</td>
                                    <td>{{ number_format($total_no_peligroso, 1) }}</td>
                                    <td>{{ number_format($total_regimen_especial, 1) }}</td>
                                    <td>{{ number_format($total_general, 1) }}</td>
                                    <td>100%</td>
                                </tr>
                                <tr style="color: #666; font-weight: bold;">
                                    <td style="text-align: left;">%</td>
                                    <td>{{ $total_general > 0 ? number_format(($total_peligroso / $total_general) * 100, 0) : 0 }}%</td>
                                    <td>{{ $total_general > 0 ? number_format(($total_no_peligroso / $total_general) * 100, 0) : 0 }}%</td>
                                    <td>{{ $total_general > 0 ? number_format(($total_regimen_especial / $total_general) * 100, 0) : 0 }}%</td>
                                    <td>100%</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header-blue">Según su Condición</div>
                    <div class="card-body p-2">
                        <canvas id="chartCondicion"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header-blue">Recolección acumulada en kg</div>
                    <div class="card-body p-2">
                        <div class="chart-container">
                            <canvas id="chartAcumulado"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header-blue">Recolección por Áreas en kg</div>
                    <div class="card-body p-2">
                        <div class="chart-container">
                            <canvas id="chartAreas"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header-blue">Porcentaje acumulado</div>
                    <div class="card-body p-2">
                        <div class="chart-container">
                            <canvas id="chartPorcentaje"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header-blue">Porcentaje por Áreas</div>
                    <div class="card-body p-2">
                        @foreach(['Campamentos' => 3, 'Laboratorio' => 2, 'Geología' => 9, 'Planta' => 47, 'Medio Ambiente' => 5, 'Mina' => 35] as $area => $porcentaje)
                            <div class="mb-2">
                                <div class="d-flex justify-content-between mb-1">
                                    <small>{{ $area }}</small>
                                    <small>{{ $porcentaje }}%</small>
                                </div>
                                <div style="height:15px; background-color:#eee; border-radius:3px; overflow:hidden;">
                                    <div style="height:100%; background:linear-gradient(to right, 
                                        #f44336 {{ $area == 'Campamentos' ? '7%' : ($area == 'Laboratorio' ? '6%' : ($area == 'Geología' ? '19%' : ($area == 'Planta' ? '3%' : ($area == 'Medio Ambiente' ? '35%' : '1%')))) }}, 
                                        #4caf50 {{ $area == 'Campamentos' ? '36%' : ($area == 'Laboratorio' ? '88%' : ($area == 'Geología' ? '70%' : ($area == 'Planta' ? '66%' : ($area == 'Medio Ambiente' ? '60%' : '48%')))) }}, 
                                        #9e9e9e {{ $area == 'Campamentos' ? '57%' : ($area == 'Laboratorio' ? '6%' : ($area == 'Geología' ? '11%' : ($area == 'Planta' ? '31%' : ($area == 'Medio Ambiente' ? '5%' : '51%')))) }}
                                    )"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Configurar flatpickr
        flatpickr("#fecha", {
            mode: "range",
            dateFormat: "Y-m-d",
            locale: "es"
        });

        // Gráfico de condición (circular)
        new Chart(document.getElementById('chartCondicion'), {
            type: 'pie',
            data: {
                labels: ['Peligroso', 'No Peligroso', 'Régimen especial'],
                datasets: [{
                    data: [4, 61, 35],
                    backgroundColor: ['#f44336', '#4caf50', '#9e9e9e'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            font: { size: 10 },
                            padding: 10
                        }
                    }
                }
            }
        });

        // Gráfico de barras acumulado
        new Chart(document.getElementById('chartAcumulado'), {
            type: 'bar',
            data: {
                labels: ['Peligroso', 'No Peligroso', 'Régimen especial'],
                datasets: [{
                    label: 'Kg',
                    data: [210, 3107, 1782],
                    backgroundColor: ['#f44336', '#4caf50', '#9e9e9e']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: { beginAtZero: true }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Gráfico de barras por áreas
        new Chart(document.getElementById('chartAreas'), {
            type: 'bar',
            data: {
                labels: ['Mina', 'M.Ambiente', 'Planta', 'Geología', 'Laboratorio', 'Campamentos'],
                datasets: [
                    {
                        label: 'Peligroso',
                        data: [25, 85, 63, 85, 2, 10],
                        backgroundColor: '#f44336'
                    },
                    {
                        label: 'No Peligroso',
                        data: [852, 215, 1550, 320, 30, 50],
                        backgroundColor: '#4caf50'
                    },
                    {
                        label: 'Régimen especial',
                        data: [900, 10, 740, 50, 2, 80],
                        backgroundColor: '#9e9e9e'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    x: { stacked: true },
                    y: { stacked: true, beginAtZero: true }
                },
                plugins: {
                    legend: { 
                        position: 'top',
                        labels: { 
                            usePointStyle: true,
                            font: { size: 10 }
                        }
                    }
                }
            }
        });

        // Gráfico circular de porcentaje
        new Chart(document.getElementById('chartPorcentaje'), {
            type: 'pie',
            data: {
                labels: ['Peligroso', 'No Peligroso', 'Régimen especial'],
                datasets: [{
                    data: [4, 61, 35],
                    backgroundColor: ['#f44336', '#4caf50', '#9e9e9e'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            font: { size: 10 },
                            padding: 10
                        }
                    }
                }
            }
        });

        // Auto-submit del formulario
        $('#formFiltros select, #formFiltros input[type="text"]').change(function() {
            $('#formFiltros').submit();
        });
    </script>
@endsection