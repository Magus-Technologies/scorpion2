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
                                    <option value="{{ $empresa->razon_social }}">{{ $empresa->razon_social }}</option>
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
                                    <option value="{{ $area->denominacion_area }}">{{ $area->denominacion_area }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="daterange">Rango de Fechas</label>
                                <input type="text" id="daterange" name="daterange" class="form-control" placeholder="Seleccione un rango de fechas" autocomplete="off"/>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaResiduos" class="table table-bordered text-center" style="width:100%">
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
                                        <th style="background-color: #D32F2F;">PELIGROSOS NO REAPROVECHABLES / BIOCONTAMINADOS</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">TOTAL</th>
                                        <th id="total_noreaprovechables"></th>
                                        <th id="total_plastico"></th>
                                        <th id="total_metales"></th>
                                        <th id="total_papelcarton"></th>
                                        <th id="total_vidrio"></th>
                                        <th id="total_organicos"></th>
                                        <th id="total_organicos2"></th>
                                        <th id="total_peligrosos"></th>
                                        <th id="total_hospitalarios"></th>
                                        <th id="total_kilos"></th>
                                        <th>100%</th>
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

// Datepicker
flatpickr("#daterange", {
    mode: "range",
    dateFormat: "d/m/Y",
    defaultDate: null,
    onClose: function(selectedDates, dateStr, instance) {
        tabla.ajax.reload();
    }
});

function getFilters() {
    return {
        empresa: $('#empresa').val(),
        planta: $('#planta').val(),
        area: $('#area').val(),
        daterange: $('#daterange').val(),
        _token: token
    };
}

$(document).ready(function () {
    // Inicializa DataTable
    tabla = $('#tablaResiduos').DataTable({
        processing: true,
        serverSide: true,
        searching: false, // O true si quieres el box de búsqueda de DataTable
        ajax: {
            url: '{{ route("recoleccion.data") }}', // Ruta Laravel que retorna los datos en JSON
            type: 'POST',
            data: function(d) {
                return $.extend({}, d, getFilters());
            }
        },
        columns: [
            { data: 'item', name: 'item' },
            { data: 'codigo', name: 'codigo' },
            { data: 'descripcion', name: 'descripcion' },
            { data: 'noreaprovechables', name: 'noreaprovechables' },
            { data: 'plastico', name: 'plastico' },
            { data: 'metales', name: 'metales' },
            { data: 'papelcarton', name: 'papelcarton' },
            { data: 'vidrio', name: 'vidrio' },
            { data: 'organicos', name: 'organicos' },
            { data: 'organicos2', name: 'organicos2' },
            { data: 'peligrosos', name: 'peligrosos' },
            { data: 'hospitalarios', name: 'hospitalarios' },
            { data: 'suma', name: 'suma' },
            { data: 'porcentaje', name: 'porcentaje' }
        ],
        drawCallback: function(settings) {
            // Puedes llenar los totales en el tfoot usando datos del backend
            let api = this.api();
            let json = api.ajax.json();
            if(json && json.totales) {
                $('#total_noreaprovechables').text(json.totales.noreaprovechables);
                $('#total_plastico').text(json.totales.plastico);
                $('#total_metales').text(json.totales.metales);
                $('#total_papelcarton').text(json.totales.papelcarton);
                $('#total_vidrio').text(json.totales.vidrio);
                $('#total_organicos').text(json.totales.organicos);
                $('#total_organicos2').text(json.totales.organicos2);
                $('#total_peligrosos').text(json.totales.peligrososnoreaprovechables);
                $('#total_hospitalarios').text(json.totales.hospitalariosbiocontaminados);
                $('#total_kilos').text(json.totales.total_kilos);
            }
        }
    });

    $('#empresa').change(function() {
        let empresa = $(this).val();
        $.ajax({
            url: '{{ route("cotizacion.getPlanta") }}',
            type: 'GET',
            data: {
                nombre: empresa,
                _token: token
            },
            success: function(data) {
                $('#planta').empty().append('<option value="">Todos</option>');
                $.each(data, function(index, planta) {
                    $('#planta').append('<option value="' + planta.denominacion_planta + '">' + planta.denominacion_planta + '</option>');
                });
                $('#planta').trigger('change'); // Recargar áreas al cambiar planta
            }
        });
    });

    $('#planta').change(function() {
        let planta = $(this).val();
        $.ajax({
            url: '{{ route("lugares.getAreas") }}',
            type: 'GET',
            data: {
                planta: planta,
                _token: token
            },
            success: function(data) {
                $('#area').empty().append('<option value="">Todos</option>');
                $.each(data, function(index, area) {
                    $('#area').append('<option value="' + area.denominacion_area + '">' + area.denominacion_area + '</option>');
                });
            }
        });
    });

    // Recargar tabla al cambiar filtros
    $('#empresa, #planta, #area').change(function() {
        tabla.ajax.reload();
    });
});
</script>
@endsection