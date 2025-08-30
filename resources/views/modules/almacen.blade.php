@extends('layout')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Almacenamiento Temporal de RS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Almacenamiento Temporal de RS</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                                        Agregar
                                    </button>
                                    <a class="btn btn-primary" href="{{ route('almacen.reportePdf') }}" target="_blank">
                                        Reporte
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Empresa / compañía</label>
                                        <select class="form-control" name="empresa" id="empresa">
                                            <option value="">Todos</option>
                                            @foreach ($empresas as $empresa)
                                                <option data-id="{{ $empresa->id }}" value="{{ $empresa->razon_social }}">
                                                    {{ $empresa->razon_social }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="estado">Planta / instalación</label>
                                        <select class="form-control" name="planta" id="planta">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="estado">Área</label>
                                        <select class="form-control" name="areaFiltro" id="areaFiltro">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="daterange">Rango de Fechas</label>
                                        <input type="text" id="daterange" name="daterange" class="form-control"
                                            placeholder="Seleccione un rango de fechas" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="estado">Generador</label>
                                        <select class="form-control" name="generadorFiltro" id="generadorFiltro">
                                            <option value="">Todos</option>
                                            <option value="Titular">Titular</option>
                                            <option value="Contratista">Contratista</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="estado">Responsable</label>
                                        <select class="form-control" name="estado" id="estado">
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table principal" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">FECHA</th>
                                            <th class="emcabezado">RESPONSABLE</th>
                                            <th class="emcabezado">GENERADOR</th>
                                            <th class="emcabezado">DATOS DE GENERADOR</th>
                                            <th class="emcabezado">ÁREA SPONSOR</th>
                                            <th class="emcabezado">ENTREGADO POR</th>
                                            <th class="emcabezado">ACCIONES</th>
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
    <div class="modal fade" id="createModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Nuevo Almacenamiento Temporal de RS</h1>
                    <!-- El título cambiará en el JS -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rsForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="idModel" name="idModel">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label>Fecha</label>
                                <input type="date" name="fecha" class="form-control" required
                                    value="{{ $fecha }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Hora</label>
                                <input type="time" name="hora" class="form-control" required
                                    value="{{ $hora }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label>Origen</label>
                                <select name="origen" id="origen" class="form-control">
                                    <option value="">Seleccione un origen</option>
                                    <option value="Recolección EO-RS">Recolección EO-RS</option>
                                    <option value="Traslado a cargo del generador">Traslado a cargo del generador</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Generador</label>
                                <select name="generador" id="generador" class="form-control">
                                    <option value="Titular">Titular</option>
                                    <option value="Contratista">Contratista</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label>Datos del generador</label>
                                <select name="datos_generador" id="datos_generador" class="form-control">
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Área/Sponsor</label>
                                <select name="area" id="area" class="form-control">
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <label>Lugar específico</label>
                                <input type="text" name="lugar_especifico" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label>Vehículo</label>
                                <select name="vehiculo" id="vehiculo" class="form-control">
                                    <option value="">Seleccione un vehículo</option>
                                    @foreach ($tipoVehiculo as $vehiculo)
                                        <option value="{{ $vehiculo->id }}">{{ $vehiculo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Placa</label>
                                <input type="text" name="placa" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label>Entregado por</label>
                                <input type="text" name="entregado_por" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Recepcionado por</label>
                                <select name="recepcionado_por" id="recepcionado_por" class="form-control">

                                </select>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" id="openResiduoModal">
                            Agregar residuo
                        </button>
                        <div class="table-responsive mb-3">
                            <table class="table table-bordered" id="tablaResiduos">
                                <thead>
                                    <tr>
                                        <th>RESIDUO</th>
                                        <th>CANTIDAD</th>
                                        <th>U.M.</th>
                                        <th>PESO</th>
                                        <th>CALIDAD DE SEGREGACIÓN</th>
                                        <th>ACONDICIONAMIENTO PREVIO</th>
                                        <th>ALMACÉN DE DESTINO</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="tablaResiduos">
                                    <!-- Filas dinámicas con JS -->
                                </tbody>
                            </table>
                        </div>
                        <div class="mb-2">
                            <label>Observaciones</label>
                            <textarea name="observaciones" class="form-control"></textarea>
                        </div>
                        <div class="mb-2">
                            <label>Evidencia</label>
                            <input type="file" name="evidencia" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Salir</button>
                        <button type="button" class="btn btn-secondary" id="imprimirBtn">Imprimir</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalResiduo" tabindex="-1" aria-labelledby="modalResiduoLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <form id="formResiduo">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="modalResiduoLabel">Agregar Residuo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="editIndex" id="editIndex">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label>Resíduo</label>
                                <select class="form-control" name="nombre" required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($residuos as $residuo)
                                        <option data-id="{{ $residuo->id }}" value="{{ $residuo->nombre }}">
                                            {{ $residuo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Cantidad</label>
                                <input type="number" step="0.01" class="form-control" name="cantidad" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label>U.M.</label>
                                <select class="form-control" name="unidad" required>
                                    @foreach ($medidas as $medida)
                                        <option @selected($medida->nombre == 'Kilogramos') value="{{ $medida->nombre }}">
                                            {{ $medida->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Peso <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control" name="peso" required>
                                <small class="text-danger" id="pesoError" style="display:none;">Obligatorio</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label>Calidad de segregación</label>
                                <select class="form-control" name="calidad" required>
                                    <option value="Buena">Buena</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Mala">Mala</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label>Acondicionamiento previo</label>
                                <select class="form-control" name="acondicionamiento" required>
                                    <option value="Ninguno">Ninguno</option>
                                    @foreach ($acondicionamientos as $acondicionamiento)
                                        <option value="{{ $acondicionamiento->nombre }}">{{ $acondicionamiento->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label>Destino</label>
                            <select class="form-control" name="almacen_destino" required>
                                <!-- Opciones dinámicas -->
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </form>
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

        // Datepicker
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "d/m/Y",
            defaultDate: null,
            onClose: function(selectedDates, dateStr, instance) {
                tabla.ajax.reload();
            }
        });

        var tabla = $('.principal').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('almacen.getAll') }}',
                "type": "GET",
                "dataSrc": "",
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "fecha"
                },
                {
                    "data": "recepcionado_por"
                },
                {
                    "data": "generador"
                },
                {
                    "data": "datos_generador"
                },
                {
                    "data": "area"
                },
                {
                    "data": "entregado_por"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `<div class="d-flex">
                                    <button type="button" class="btn action-btn btn-sm editResiduoBtn" data-id="${row.id}"
                                        data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                       <button type="button" class="btn action-btn btn-sm deleteResiduoBtn"
                                        data-id="${row.id}" data-bs-toggle="tooltip" title="Eliminar">
                                            <i class="bi bi-trash-fill"></i></button>
                                        </button>
                                </div>`;
                    },
                },
            ],

        });

        getGenerador('titular');

        $('#generador').on('change', function() {
            let rol = $(this).val();
            getGenerador(rol);
        });

        function getGenerador(rol) {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: '{{ route('almacen.getGenerador') }}',
                    method: 'GET',
                    data: {
                        condicion: rol
                    },
                    success: function(data) {
                        let select = $('select[name="datos_generador"]');
                        select.empty();
                        let defaultOption = new Option('--Elegir--', '');
                        defaultOption.disabled = true;
                        defaultOption.selected = true;
                        select.append(defaultOption);
                        data.forEach(function(item) {
                            let option = new Option(item.razon_social, item.razon_social);
                            option.setAttribute('data-id', item.id);
                            select.append(option);
                        });
                        resolve();
                    },
                    error: function(xhr) {
                        reject(xhr);
                    }
                });
            });
        }

        $('#datos_generador').change(function() {
            getArea();
        });

        function getArea() {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: '{{ route('almacen.getArea') }}',
                    method: 'GET',
                    success: function(data) {
                        let select = $('select[name="area"]');
                        select.empty();
                        data.forEach(function(item) {
                            let option = new Option(item.denominacion_area, item
                                .denominacion_area);
                            option.setAttribute('data-id', item.id);
                            select.append(option);
                        });
                        // Cargar personal y almacén destino después de cargar área
                        getPersonal().then(() => getAlmacenDestino().then(resolve));
                    },
                    error: function(xhr) {
                        reject(xhr);
                    }
                });
            });
        }

        function getPersonal() {
            return new Promise(function(resolve, reject) {
                $.ajax({
                    url: '{{ route('almacen.getPersonal') }}',
                    type: 'get',
                    data: {
                        _token: token
                    },
                    success: function(data) {
                        let select = $('select[name="recepcionado_por"]');
                        select.empty();
                        data.forEach(function(item) {
                            let option = new Option(item.nombre_completo, item.nombre_completo);
                            option.setAttribute('data-id', item.id);
                            select.append(option);
                        });
                        resolve();
                    },
                    error: function(xhr) {
                        reject(xhr);
                    }
                });
            });
        }

        function getAlmacenDestino() {
            return new Promise(function(resolve, reject) {
                let area = $('#area').val();
                $.ajax({
                    url: '{{ route('almacen.getAlmacenDestino') }}',
                    type: 'get',
                    data: {
                        _token: token,
                        area: area
                    },
                    success: function(data) {
                        let select = $('select[name="almacen_destino"]');
                        select.empty();
                        data.forEach(function(item) {
                            let option = new Option(item.lugar, item.lugar);
                            option.setAttribute('data-id', item.id);
                            select.append(option);
                        });
                        resolve();
                    },
                    error: function(xhr) {
                        reject(xhr);
                    }
                });
            });
        }


        $(document).ready(function() {
            let residuos = [];

            // Abrir modal para agregar residuo
            $('#openResiduoModal').on('click', function() {
                $('#formResiduo')[0].reset();
                $('#editIndex').val('');
                $('#modalResiduoLabel').text('Agregar Residuo');
                $('#modalResiduo').modal('show');
            });

            // Guardar residuo y regresar al modal principal
            $('#formResiduo').on('submit', function(e) {
                e.preventDefault();
                let form = $(this).serializeArray();
                let data = {};
                form.forEach(function(item) {
                    data[item.name] = item.value;
                });

                // Validación de peso obligatorio
                if (!data.peso || parseFloat(data.peso) <= 0) {
                    $('#pesoError').show();
                    return;
                } else {
                    $('#pesoError').hide();
                }

                let $option = $('select[name="nombre"] option:selected');
                let residuo_id = $option.data('id');
                data.residuo_id = residuo_id;

                let editIndex = $('#editIndex').val();

                if (editIndex !== '') {
                    residuos[editIndex] = data;
                    // Actualiza la fila en la tabla
                    let $tr = $('#tablaResiduos tbody tr').eq(editIndex);
                    $tr.find('td').eq(0).text(data.nombre);
                    $tr.find('td').eq(1).text(data.cantidad);
                    $tr.find('td').eq(2).text(data.unidad);
                    $tr.find('td').eq(3).text(data.peso);
                    $tr.find('td').eq(4).text(data.calidad);
                    $tr.find('td').eq(5).text(data.acondicionamiento);
                    $tr.find('td').eq(6).text(data.almacen_destino);
                } else {
                    residuos.push(data);
                    let fila = `<tr>
            <td>${data.nombre}</td>
            <td>${data.cantidad}</td>
            <td>${data.unidad}</td>
            <td>${data.peso}</td>
            <td>${data.calidad}</td>
            <td>${data.acondicionamiento}</td>
            <td>${data.almacen_destino}</td>
            <td>
                <button type="button" class="btn action-btn btn-sm editResiduoRow"><i class="bi bi-pencil-square"></i></button>
                <button type="button" class="btn action-btn btn-sm removeResiduoRow"><i class="bi bi-trash-fill"></i></button>
            </td>
        </tr>`;
                    $('#tablaResiduos tbody').append(fila);
                }

                $('#modalResiduo').modal('hide');
            });

            // Editar residuo
            $(document).on('click', '.editResiduoRow', function() {
                let $tr = $(this).closest('tr');
                let index = $tr.index();
                let data = residuos[index];

                // Llena el formulario con los datos
                $('#formResiduo select[name="nombre"]').val(data.nombre);
                $('#formResiduo input[name="cantidad"]').val(data.cantidad);
                $('#formResiduo select[name="unidad"]').val(data.unidad);
                $('#formResiduo input[name="peso"]').val(data.peso);
                $('#formResiduo select[name="calidad"]').val(data.calidad);
                $('#formResiduo select[name="acondicionamiento"]').val(data.acondicionamiento);
                $('#formResiduo select[name="almacen_destino"]').val(data.almacen_destino);
                $('#editIndex').val(index);
                $('#modalResiduoLabel').text('Editar Residuo');
                $('#modalResiduo').modal('show');
            });

            $(document).on('click', '.editResiduoBtn', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: `{{ route('almacen.getOne', '') }}/${id}`,
                    type: 'GET',
                    data: {
                        _token: token
                    },
                    success: function(data) {
                        $('#idModel').val(data.id);
                        $('input[name="fecha"]').val(data.fecha);
                        $('input[name="hora"]').val(data.hora);
                        $('#origen').val(data.origen);

                        // 1. Generador y cargar datos_generador dependiente
                        $('#generador').val(data.generador);
                        getGenerador(data.generador).then(() => {
                            $('#datos_generador').val(data.datos_generador);

                            // 2. Cargar área dependiente de datos_generador
                            getArea().then(() => {
                                $('#area').val(data.area);

                                // 3. Cargar personal y almacén destino dependientes de área
                                // (getArea ya los carga)
                            });
                        });

                        $('input[name="lugar_especifico"]').val(data.lugar_especifico);
                        $('#vehiculo').val(data.vehiculo);
                        $('input[name="placa"]').val(data.placa);
                        $('input[name="entregado_por"]').val(data.entregado_por);
                        $('#recepcionado_por').val(data.recepcionado_por);
                        $('textarea[name="observaciones"]').val(data.observaciones);

                        // Limpia la tabla y el array de residuos
                        residuos = [];
                        $('#tablaResiduos tbody').empty();

                        // Añade los residuos al array y a la tabla
                        data.residuos.forEach(function(residuo) {
                            residuos.push(residuo);
                            let fila = `<tr>
                    <td>${residuo.nombre}</td>
                    <td>${residuo.cantidad}</td>
                    <td>${residuo.unidad}</td>
                    <td>${residuo.peso}</td>
                    <td>${residuo.calidad}</td>
                    <td>${residuo.acondicionamiento}</td>
                    <td>${residuo.almacen_destino}</td>
                    <td>
                        <button type="button" class="btn action-btn btn-sm editResiduoRow"><i class="bi bi-pencil-square"></i></button>
                        <button type="button" class="btn action-btn btn-sm removeResiduoRow"><i class="bi bi-trash-fill"></i></button>
                    </td>
                </tr>`;
                            $('#tablaResiduos tbody').append(fila);
                        });

                        $('#createModal').modal('show');
                    }
                });
            });

            $(document).on('click', '.deleteResiduoBtn', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡No podrás revertir esto!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminarlo!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ route('almacen.delete', '') }}/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire(
                                    '¡Eliminado!',
                                    'El registro ha sido eliminado.',
                                    'success'
                                );
                                tabla.ajax.reload();
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error',
                                    'Ocurrió un error al eliminar.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });


            // Eliminar fila de residuo visual y de array
            $(document).on('click', '.removeResiduoRow', function() {
                let index = $(this).closest('tr').index();
                residuos.splice(index, 1); // Elimina del array
                $(this).closest('tr').remove(); // Elimina de la tabla
            });

            // Guardar todo el almacenamiento temporal
            $('#rsForm').submit(function(e) {
                e.preventDefault();
                let formData = new FormData(this);

                // Añade los residuos al FormData
                residuos.forEach(function(residuo, i) {
                    for (const key in residuo) {
                        formData.append(`residuos[${i}][${key}]`, residuo[key]);
                    }
                });

                // Detecta si es edición o creación
                let id = $('#idModel').val();
                let url, method;
                if (id) {
                    url = `{{ route('almacen.update', '') }}/${id}`;
                    method = 'POST'; // Laravel requiere POST + _method=PUT para update vía AJAX
                    formData.append('_method', 'PUT');
                } else {
                    url = '{{ route('almacen.store') }}';
                    method = 'POST';
                }

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#createModal').modal('hide');
                        tabla.ajax.reload();
                        Swal.fire('¡Éxito!', 'Registro guardado correctamente.', 'success');
                        residuos = [];
                        $('#tablaResiduos tbody').empty();
                        $('#idModel').val(''); // Limpia el id para el siguiente registro
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Ocurrió un error al guardar.', 'error');
                    }
                });
            });

            // Botón Imprimir
            $('#imprimirBtn').click(function() {
                // Recoge los datos igual que antes
                let data = {
                    fecha: $('input[name="fecha"]').val(),
                    hora: $('input[name="hora"]').val(),
                    origen: $('#origen').val(),
                    generador: $('#generador').val(),
                    datos_generador: $('#datos_generador').val(),
                    area: $('#area').val(),
                    lugar_especifico: $('input[name="lugar_especifico"]').val(),
                    vehiculo: $('#vehiculo option:selected').text(),
                    placa: $('input[name="placa"]').val(),
                    entregado_por: $('input[name="entregado_por"]').val(),
                    recepcionado_por: $('#recepcionado_por').val(),
                    observaciones: $('textarea[name="observaciones"]').val(),
                    residuos: []
                };

                $('#tablaResiduos tbody tr').each(function() {
                    let residuo = {
                        nombre: $(this).find('td').eq(0).text(),
                        cantidad: $(this).find('td').eq(1).text(),
                        unidad: $(this).find('td').eq(2).text(),
                        calidad: $(this).find('td').eq(3).text(),
                        acondicionamiento: $(this).find('td').eq(4).text(),
                        almacen_destino: $(this).find('td').eq(5).text()
                    };
                    data.residuos.push(residuo);
                });

                $.ajax({
                    url: '{{ route('almacen.voucherPdf') }}',
                    method: 'POST',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        window.open(response.url, '_blank');
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'No se pudo generar el voucher PDF', 'error');
                    }
                });
            });
        });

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
                type: 'POST',
                data: {
                    planta: planta,
                    _token: token
                },
                success: function(data) {
                    $('#areaFiltro').empty().append('<option value="">Todos</option>');
                    $.each(data, function(index, area) {
                        $('#areaFiltro').append('<option value="' + area
                            .denominacion_area + '">' + area.denominacion_area +
                            '</option>');
                    });
                }
            });
        });
    </script>
@endsection
