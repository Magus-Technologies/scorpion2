@extends('layout')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table principal" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">ITEM</th>
                                            <th class="emcabezado">FECHA</th>
                                            <th class="emcabezado">RESPONSABLE</th>
                                            <th class="emcabezado">ALMACÉN</th>
                                            <th class="emcabezado">POR PELIGROSIDAD</th>
                                            <th class="emcabezado">POR VALORIZACIÓN</th>
                                            <th class="emcabezado">NOMBRE DEL RESIDUO</th>
                                            <th class="emcabezado">CANTIDAD</th>
                                            <th class="emcabezado">U.M.</th>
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
                        <input type="hidden" id="idModel"> <!-- Campo oculto para el ID -->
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
                                <input type="text" name="datos_generador" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label>Área/Sponsor</label>
                                <input type="text" name="area" class="form-control">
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
                                    @foreach ($operarios as $operario)
                                        <option value="{{ $operario->nombre_completo }}">{{ $operario->nombre_completo }}
                                        </option>
                                    @endforeach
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
                        <div class="mb-2">
                            <label>Resíduo</label>
                            <select class="form-control" name="nombre" required>
                                <option value="">Seleccione...</option>
                                @foreach ($residuos as $residuo)
                                    <option data-id="{{ $residuo->id }}" value="{{ $residuo->nombre }}">
                                        {{ $residuo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Cantidad</label>
                            <input type="number" step="0.01" class="form-control" name="cantidad" required>
                        </div>
                        <div class="mb-2">
                            <label>U.M.</label>
                            <select class="form-control" name="unidad" required>
                                @foreach ($medidas as $medida)
                                    <option value="{{ $medida->nombre }}">{{ $medida->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Calidad de segregación</label>
                            <select class="form-control" name="calidad" required>
                                @foreach ($condicionesContenedor as $condicion)
                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Acondicionamiento previo</label>
                            <select class="form-control" name="acondicionamiento" required>
                                <option value="Ninguno">Ninguno</option>
                                @foreach ($acondicionamientos as $acondicionamiento)
                                    <option value="{{ $acondicionamiento->nombre }}">{{ $acondicionamiento->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Almacén de destino</label>
                            <select class="form-control" name="almacen_destino" required>
                                @foreach ($lugares as $lugar)
                                    <option value="{{ $lugar->lugar }}">{{ $lugar->lugar }}</option>
                                @endforeach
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

    <script>
        let token = "{{ csrf_token() }}";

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
                    "data": "id"
                },
                {
                    "data": "fecha"
                },
                {
                    "data": "responsable"
                },
                {
                    "data": "almacen"
                },
                {
                    "data": "por_peligrosidad"
                },
                {
                    "data": "por_valorizacion"
                },
                {
                    "data": "nombre"
                },
                {
                    "data": "cantidad"
                },
                {
                    "data": "unidad"
                },
            ],

        });

        $(document).ready(function() {
            let residuos = [];

            // Abrir modal de residuo y ocultar el principal
            $('#openResiduoModal').on('click', function() {
                $('#createModal').modal('hide'); // Oculta el principal
                $('#modalResiduo').modal('show'); // Muestra el secundario
                $('#formResiduo')[0].reset();
            });

            // Guardar residuo y regresar al modal principal
            $('#formResiduo').on('submit', function(e) {
                e.preventDefault();
                let form = $(this).serializeArray();
                let data = {};
                form.forEach(function(item) {
                    data[item.name] = item.value;
                });

                // Obtener el id del residuo seleccionado en el select
                let $option = $('select[name="nombre"] option:selected');
                let residuo_id = $option.data('id'); // Aquí obtienes el data-id del option

                data.residuo_id = residuo_id; // Lo guardas en el objeto para enviar

                residuos.push(data);

                // Agregar fila visual con data-id en el tr
                let fila = `<tr data-id="${residuo_id}">
                        <td>${data.nombre}</td>
                        <td>${data.cantidad}</td>
                        <td>${data.unidad}</td>
                        <td>${data.calidad}</td>
                        <td>${data.acondicionamiento}</td>
                        <td>${data.almacen_destino}</td>
                        <td><button type="button" class="btn btn-danger btn-sm removeResiduoRow">X</button></td>
                    </tr>`;

                $('#tablaResiduos tbody').append(fila);

                $('#modalResiduo').modal('hide');
                $('#createModal').modal('show');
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

                $.ajax({
                    url: '{{ route('almacen.store') }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#createModal').modal('hide');
                        $('.principal').DataTable().ajax.reload();
                        Swal.fire('¡Éxito!', 'Registro guardado correctamente.', 'success');
                        residuos = [];
                        $('#tablaResiduos tbody').empty();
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
                    datos_generador: $('input[name="datos_generador"]').val(),
                    area: $('input[name="area"]').val(),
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
    </script>
@endsection
