@extends('layout')

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
                        <form method="GET" action="{{ route('recoleccion.dashboard') }}">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Empresa</label>
                                        <select class="form-control" name="empresa" id="empresa">
                                            <option value="">Todos</option>
                                            @foreach ($empresas as $empresa)
                                                <option value="{{ $empresa->razon_social }}"
                                                    {{ request('empresa') == $empresa->razon_social ? 'selected' : '' }}>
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
                                                <option value="{{ $planta->denominacion_planta }}"
                                                    {{ request('planta') == $planta->denominacion_planta ? 'selected' : '' }}>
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
                                                <option value="{{ $area->denominacion_area }}"
                                                    {{ request('area') == $area->denominacion_area ? 'selected' : '' }}>
                                                    {{ $area->denominacion_area }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" name="daterange"
                                            value="{{ request('daterange') }}" class="form-control"
                                            placeholder="Seleccione un rango de fechas" />
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2" hidden>Aplicar Filtros</button>
                        </form>

                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">ITEM</th>
                                            <th rowspan="2">CÓDIGO</th>
                                            <th rowspan="2">DESCRIPCIÓN</th>
                                            <th colspan="9">TIPO DE RESIDUOS</th>
                                            <th rowspan="2">TOTAL<br>KILOS</th>
                                            <th rowspan="2">%</th>
                                        </tr>
                                        <tr>
                                            <th style="background-color: black; color: white;">NO REAPROVECHABLES</th>
                                            <th style="background-color: white;">PLÁSTICOS</th>
                                            <th style="background-color: yellow;">METÁLICOS</th>
                                            <th style="background-color: #4FC3F7;">PAPEL / CARTÓN</th>
                                            <th style="background-color: #B0BEC5;">VIDRIO</th>
                                            <th style="background-color: #8D6E63;">ORGÁNICOS REAPROVECHABLES</th>
                                            <th style="background-color: #A1887F;">ORGÁNICOS NO REAPROVECHABLES</th>
                                            <th style="background-color: #F44336;">PELIGROSOS REAPROVECHABLES</th>
                                            <th style="background-color: #D32F2F;">PELIGROSOS NO REAPROVECHABLES /
                                                BIOCONTAMINADOS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $contador = 1; @endphp
                                        @foreach ($residuos as $i => $item)
                                            <tr>
                                                <td>{{ $contador }}</td>
                                                <td>{{ $i }}</td>
                                                <td>{{ $item['descripcion'] }}</td>
                                                @php
                                                    $noreaprovechables = $item['tipos']['noreaprovechables'] ?? 0;
                                                    $plastico = $item['tipos']['plstico'] ?? 0; // ojo: tenías 'plstico', parece un typo
                                                    $metales = $item['tipos']['metales'] ?? 0;
                                                    $papelcarton = $item['tipos']['papelcartn'] ?? 0; // también tenías 'cartn'
                                                    $vidrio = $item['tipos']['vidrio'] ?? 0;
                                                    $organicos = $item['tipos']['orgnicos'] ?? 0; // tenías 'orgnicos'
                                                    $peligrosos = $item['tipos']['peligrososnoreaprovechables'] ?? 0;
                                                    $hospitalarios =
                                                        $item['tipos']['hospitalariosbiocontaminados'] ?? 0;
                                                @endphp
                                                <td>{{ $noreaprovechables }}</td>
                                                <td>{{ $plastico }}</td>
                                                <td>{{ $metales }}</td>
                                                <td>{{ $papelcarton }}</td>
                                                <td>{{ $vidrio }}</td>
                                                <td>{{ $organicos }}</td>
                                                <td>{{ $organicos }}</td>
                                                <td>{{ $peligrosos }}</td>
                                                <td>{{ $hospitalarios }}</td>
                                                <td><strong>{{ $item['suma'] }}</strong></td>
                                                <td><strong>{{ $item['porcentaje'] }}%</strong></td>
                                            </tr>
                                            @php $contador++; @endphp
                                        @endforeach
                                        <tr style="background-color: #eee;">
                                            <td colspan="3"><strong>TOTAL</strong></td>
                                            <td><strong>{{ $totales['noreaprovechables'] }}</strong></td>
                                            <td><strong>{{ $totales['plastico'] }}</strong></td>
                                            <td><strong>{{ $totales['metales'] }}</strong></td>
                                            <td><strong>{{ $totales['papelcarton'] }}</strong></td>
                                            <td><strong>{{ $totales['vidrio'] }}</strong></td>
                                            <td><strong>{{ $totales['organicos'] }}</strong></td>
                                            <td><strong>{{ $totales['organicos'] }}</strong></td> {{-- si quieres separar organicos/otros, agrega más --}}
                                            <td><strong>{{ $totales['peligrososnoreaprovechables'] }}</strong></td>
                                            <td><strong>{{ $totales['hospitalariosbiocontaminados'] }}</strong></td>
                                            <td><strong>{{ $totales['total_kilos'] }}</strong></td>
                                            <td><strong>100%</strong></td>
                                        </tr>
                                        <tr style="background-color: #eee;">
                                            <td colspan="3"><strong>TOTAL %</strong></td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['noreaprovechables'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['plastico'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['metales'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['papelcarton'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['vidrio'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['organicos'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['organicos'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['peligrososnoreaprovechables'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? round(($totales['hospitalariosbiocontaminados'] / $totales['total_kilos']) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td><strong>{{ $totales['total_kilos'] }}</strong></td>
                                            <td><strong>{{ $totales['total_kilos'] > 0 ? '100%' : '0%' }}</strong></td>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        let token = "{{ csrf_token() }}";

        // Aplicar filtro cuando cambia el rango de fechas
        $('#daterange').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambia el rango de fechas
        });

        // Cuando cambie cualquier select, enviar el formulario
        $('#empresa, #planta, #area').change(function() {
            $(this).closest('form').submit();
        });

        // Cuando cambie la fecha, enviar el formulario
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null,
            onClose: function(selectedDates, dateStr, instance) {
                // Solo enviar si hay una fecha seleccionada
                if (dateStr.trim() !== "") {
                    $('#daterange').closest('form').submit();
                }
            }
        });
    </script>
@endsection
