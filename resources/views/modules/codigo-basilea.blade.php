@extends('layout')

@section('content')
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
                                    <button id="addPuntoAcopioBtn" class="btn btn-primary">Agregar Codigo Basilea</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="listado">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center">Descripción</th>
                                            <th style="text-align: center">SC</th>
                                            <th style="text-align: center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="puntosAcopioTable">
                                        {{-- @foreach ($codigos as $codigo)
                                            <tr data-id="{{ $codigo->id }}">
                                                <td style="text-align: left;">{{ $codigo->nombre }}</td>
                                                <td>{{ $codigo->detalles_sub_count }}</td>
                                                <td>
                                                    <button data-bs-toggle="tooltip" title="Editar"
                                                        class="btn btn-warning editPuntoAcopioBtn"><i
                                                            class="bi bi-pencil-square"></i></button>
                                                    <button data-bs-toggle="tooltip" title="Lista de sub códigos"
                                                        class="btn btn-primary listResiduosBtn"
                                                        data-item="{{ $codigo->id }}"><i
                                                            class="bi bi-list-task"></i></button>
                                                    <button data-bs-toggle="tooltip" title="Eliminar"
                                                        class="btn btn-danger deletePuntoAcopioBtn"><i
                                                            class="bi bi-trash-fill"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Punto Acopio -->
    <div class="modal fade" id="puntoAcopioModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-lg">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle Basilea</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="puntoAcopioForm">
                        <input type="hidden" id="puntoAcopioId">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" class="form-control" id="descripcion">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Residuo -->
    <div class="modal fade" id="residuoModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sub Código de Basilea</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="residuoForm">
                        <input type="hidden" id="residuoId">
                        <input type="hidden" id="puntoAcopioIdForResiduo">
                        <div class="form-group">
                            <label for="nombre">Sub Código</label>
                            <input type="text" class="form-control" id="sub_codigoS" name="sub_codigo">
                        </div>
                        <div class="form-group">
                            <label for="nombre">Descripción</label>
                            <input type="text" class="form-control" id="nombreS" name="nombre">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Residuo -->
    <div class="modal fade" id="listadoResiduoModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Lista de Sub Códigos de Basilea</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <input type="text" value="" hidden id="idCodigoBasilea">
                        <table class="table" id="table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th scope="col" style="font-size: 10px; text-align: center;">Sub Código</th>
                                    <th scope="col" style="font-size: 10px; text-align: center;">Descripción</th>
                                    <th scope="col" style="font-size: 10px; text-align: center;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyResiduo">

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button data-bs-toggle="tooltip" title="Nuevo sub código" class="btn btn-info addResiduoBtn"><i
                            class="bi bi-plus-circle"></i>Nuevo sub código</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="condicionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Condición</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Condición de PELIGROSOS REAPROVECHABLES</h6>
                    <form id="condicionForm">
                        <input type="hidden" id="residuoIdC">
                        {{-- <div class="form-group">
                            <label for="tapa">Tapas</label>
                            <select name="tapa" id="tapa" class="form-control" required>
                                @foreach ($condicionesContenedor as $condicion)
                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contenedores">Contenedores</label>
                            <select name="contenedores" id="contenedores" class="form-control" required>
                                @foreach ($condicionesContenedor as $condicion)
                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="material">Rotulación</label>
                            <select name="rotulacion" id="rotulacion" class="form-control" required>
                                @foreach ($condicionesContenedor as $condicion)
                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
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

        let listado = $('#listado').DataTable({
            responsive: false,
            "ajax": {
                "type": "GET",
                "url": '{{ route('codigos_basilea.getAll') }}',
                "dataSrc": ""
            },
            "columns": [{
                    "data": "nombre",
                    "className": "text-start"
                },
                {
                    "data": "detalles_sub_count"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `<button data-bs-toggle="tooltip" title="Editar"
                                        class="btn btn-warning editPuntoAcopioBtn"><i
                                            class="bi bi-pencil-square"></i></button>
                                    <button data-bs-toggle="tooltip" title="Lista de sub códigos"
                                        class="btn btn-primary listResiduosBtn"
                                        data-item="${row.id}"><i
                                            class="bi bi-list-task"></i></button>
                                    <button data-bs-toggle="tooltip" title="Eliminar"
                                        class="btn btn-danger deletePuntoAcopioBtn"><i
                                            class="bi bi-trash-fill"></i></button>`;
                    },
                },
            ],
        });

        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        $(document).ready(function() {
            // Add Punto Acopio
            $('#addPuntoAcopioBtn').on('click', function() {
                $('#puntoAcopioId').val('');
                $('#codigo').val('');
                $('#descripcion').val('');
                $('#puntoAcopioModal').modal('show');
            });

            // Save Punto Acopio
            $('#puntoAcopioForm').on('submit', function(e) {
                e.preventDefault();
                let id = $('#puntoAcopioId').val();
                let url = id ? `{{ env('APP_URL') }}/codigos-basilea/${id}` :
                    '{{ env('APP_URL') }}/codigos-basilea';
                let type = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: type,
                    data: {
                        nombre: $('#nombre').val(),
                        descripcion: $('#descripcion').val(),
                        _token: token,
                    },
                    success: function(response) {
                        location.reload();
                    }
                });
            });

            // Edit Punto Acopio
            $('.editPuntoAcopioBtn').on('click', function() {
                let id = $(this).closest('tr').data('id');
                $.get(`{{ env('APP_URL') }}/codigos-basilea/${id}`, function(data) {
                    $('#puntoAcopioId').val(id);
                    $.each(data, function(i, v) {
                        $('#' + i).val(v);
                    });
                    $('#puntoAcopioModal').modal('show');
                });
            });

            // Delete Punto Acopio
            $('.deletePuntoAcopioBtn').on('click', function() {
                let id = $(this).closest('tr').data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar el registro?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/codigos-basilea/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token,
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminado!",
                                    text: "registro eliminado correctamente.",
                                    icon: "success"
                                });
                                location.reload();
                            }
                        });
                    }
                });
            });

            // Add Residuo
            $('.addResiduoBtn').on('click', function() {
                $('#puntoAcopioIdForResiduo').val($('#idCodigoBasilea').val());
                $('#residuoForm')[0].reset();
                $('#listadoResiduoModal').modal('hide');
                $('#residuoModal').modal('show');
            });


            // Save Residuo
            $('#residuoForm').on('submit', function(e) {
                e.preventDefault();
                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/detalle-sub/${id}` :
                    '{{ env('APP_URL') }}/detalle-sub';
                let type = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: type,
                    data: {
                        punto_acopio_id: $('#puntoAcopioIdForResiduo').val(),
                        nombre: $('#nombreS').val(),
                        sub_codigo: $('#sub_codigoS').val(), // Asegúrate de que este id es correcto
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: "success",
                            title: "Info",
                            text: "Se guardó correctamente",
                        });
                        // Refrescar el DataTable
                        $('#table').DataTable().ajax.reload();
                        listado.ajax.reload();
                        $('#residuoModal').modal('hide');
                    },
                    error: function() {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Hubo un problema al guardar.",
                        });
                    }
                });
            });


            $('#residuoModal').on('hidden.bs.modal', function() {
                // Opcionalmente, puedes cerrar el segundo modal y abrir el primero nuevamente
                $('#listadoResiduoModal').modal('show');
            });

            //listar residuos
            $(document).on('click', '.listResiduosBtn', function(e) {
                let id = $(this).data('item');
                $('#idCodigoBasilea').val(id); // Asegúrate de que esto se llame correctamente

                // Inicializar el DataTable si no está ya inicializado
                if ($.fn.DataTable.isDataTable('#table')) {
                    $('#table').DataTable().destroy();
                }

                $('#table').DataTable({
                    responsive: false,
                    "ajax": {
                        "type": "POST", // Cambia "Method" a "type"
                        "url": '{{ route('detalleSub.getAll') }}',
                        "data": function(d) { // Usa esta función para enviar datos adicionales
                            d._token = token; // Incluye el token aquí
                            d.id = id; // Agrega el id aquí
                        },
                        "dataSrc": ""
                    },
                    "columns": [{
                            "data": "sub_codigo"
                        },
                        {
                            "data": "nombre"
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                return `<button type="button" class="btn btn-icon btn-round btn-success editResiduoBtn" data-id="${row.id}" data-idacopio="${row.pivot.id_codigo_basilea}">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" class="btn btn-icon btn-round btn-danger deleteResiduoBtn" data-id="${row.id}" data-idacopio="${row.pivot.id_codigo_basilea}">
                            <i class="bi bi-trash-fill"></i>
                        </button>`;
                            },
                        },
                    ],
                });

                $('#listadoResiduoModal').modal('show');
            });


            // Edit Residuo
            $(document).on('click', '.editResiduoBtn', function(e) {
                let id = $(this).data('id');
                let idAcopio = $(this).data('idacopio');

                $.get(`{{ env('APP_URL') }}/detalle-sub/${id}`, function(response) {
                    // Seleccionar los valores actuales
                    $('#residuoId').val(response.id);
                    $('#sub_codigoS').val(response.sub_codigo);
                    $('#nombreS').val(response.nombre);
                    $('#puntoAcopioIdForResiduo').val(idAcopio);
                    $('#listadoResiduoModal').modal('hide');
                    $('#residuoModal').modal('show');
                });
            });

            $('#condicionModal').on('hidden.bs.modal', function() {
                // Opcionalmente, puedes cerrar el segundo modal y abrir el primero nuevamente
                $('#listadoResiduoModal').modal('show');
            });

            $(document).on('click', '.editCondicion', function(e) {
                let id = $(this).data('id');

                $.post(`{{ route('detalleResiduo.getCondicion') }}`, {
                    _token: token,
                    id: id
                }, function(response) {
                    $('#residuoIdC').val(id);

                    $('#contenedores').val(response.contenedores);
                    $('#rotulacion').val(response.rotulacion);
                    $('#tapa').val(response.tapa);

                    $('#listadoResiduoModal').modal('hide');
                    $('#condicionModal').modal('show');
                });
            });

            $('#condicionForm').on('submit', function(e) {
                e.preventDefault();
                let id = $('#residuoIdC').val();

                $.ajax({
                    url: '{{ route('detalleResiduo.updateCondicion') }}',
                    type: 'POST',
                    data: {
                        id: id,
                        contenedores: $('#contenedores').val(),
                        rotulacion: $('#rotulacion').val(),
                        tapa: $('#tapa').val(),
                        _token: token,
                    },
                    success: function(response) {
                        location.reload();
                    }
                });
            });

            // Delete Residuo
            $(document).on('click', '.deleteResiduoBtn', function(e) {
                let id = $(this).data('id');
                let idAcopio = $(this).data('idacopio');

                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar el registro?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/detalle-sub/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token,
                                id: id,
                                idAcopio: idAcopio,
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminado!",
                                    text: "registro eliminado correctamente.",
                                    icon: "success"
                                });
                                location.reload();
                            }
                        });
                    }
                });

            });
        });
    </script>
@endsection
