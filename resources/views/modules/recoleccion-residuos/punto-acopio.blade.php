@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PUNTOS DE ACOPIO</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Puntos de Acopio</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button id="addPuntoAcopioBtn" class="btn btn-primary">Agregar</button>
                                    <a class="btn btn-primary" target="_blank" href="{{ route('puntos.renderMap') }}">
                                        Mapa
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Área</label>
                                        <select class="form-control" name="empresa" id="empresa">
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
                                        <label for="estado">Frecuencia del servicio</label>
                                        <select class="form-control" name="estado" id="estado">
                                            <option value="">Todos</option>
                                            <option value="Diario">Diario</option>
                                            <option value="Interdiario">Interdiario</option>
                                            <option value="Semanal">Semanal</option>
                                            <option value="Otros">Otros</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="tableacopio">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Código</th>
                                            <th class="emcabezado">Descripción</th>
                                            <th class="emcabezado">Área</th>
                                            <th class="emcabezado">Tipo de residuos</th>
                                            <th class="emcabezado">Contenedores</th>
                                            <th class="emcabezado">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="puntosAcopioTable">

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
    <div class="modal fade" id="puntoAcopioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Punto de Acopio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="puntoAcopioForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="puntoAcopioId">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">INFORMACIÓN
                                        GENERAL</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label for="lugar">Lugar</label>
                                            <select class="form-control" id="lugar" name="lugar" required>
                                                @foreach ($lugares as $lugar)
                                                    <option value="{{ $lugar->id }}">{{ $lugar->lugar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="codigo">Código</label>
                                            <input type="text" class="form-control" id="codigo" name="codigo"
                                                required readonly>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="area">Área</label>
                                            <input type="text" name="area" id="area" name="area"
                                                class="form-control" readonly>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label for="descripcion">Descripción</label>
                                            <input type="text" class="form-control" id="descripcion"
                                                name="descripcion" required readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="frecuencia">Frecuencia de recolección</label>
                                            <select name="frecuencia" id="frecuencia" class="form-control" required>
                                                <option value="Diario">Diario</option>
                                                <option value="Interdiario">Interdiario</option>
                                                <option value="Semanal">Semanal</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-8 mt-4">
                                            <div class="row">
                                                <div class="form-group col-md-1">
                                                    <label for="lun">Lun</label>
                                                    <input type="checkbox" name="lun" id="lun">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="mar">Mar</label>
                                                    <input type="checkbox" name="mar" id="mar">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="mie">Mie</label>
                                                    <input type="checkbox" name="mie" id="mie">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="jue">Jue</label>
                                                    <input type="checkbox" name="jue" id="jue">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="vie">Vie</label>
                                                    <input type="checkbox" name="vie" id="vie">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="sab">Sáb</label>
                                                    <input type="checkbox" name="sab" id="sab">
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label for="dom">Dom</label>
                                                    <input type="checkbox" name="dom" id="dom">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="descripcion">Detalle</label>
                                        <input type="text" class="form-control" id="detalles" name="detalles"
                                            required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal for Residuo -->
    <div class="modal fade" id="residuoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Residuos del Punto de Acopio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="residuoForm">
                        <input type="hidden" id="residuoId">
                        <input type="hidden" id="puntoAcopioIdForResiduo">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="tipo">Tipo Residuo</label>
                                <select name="id_tipo_residuo" id="id_tipo_residuo" class="form-control" required>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="contenedor">Contenedor</label>
                                <select name="id_contendor" id="id_contendor" class="form-control" required>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="material">Material</label>
                                <select name="id_material" id="id_material" class="form-control" required>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="cantidad">Cantidad</label>
                                <input type="number" class="form-control" id="cantidad" name="cantidad" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="capacidad">Capacidad</label>
                                <input type="number" class="form-control" id="capacidad" name="capacidad" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="id_medida">Unidad de Medida</label>
                                <select name="id_medida" id="id_medida" class="form-control" required>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="contenedores">Condición del contenedor</label>
                                <select name="contenedores" id="contenedores" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="tapa">Condición de la pintura</label>
                                <select name="pintura" id="pintura" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="material">Condición de la rotulación</label>
                                <select name="rotulacion" id="rotulacion" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="tapa">Condición de la tapa</label>
                                <select name="tapa" id="tapa" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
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
    <div class="modal fade" id="listadoResiduoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title title-listado">Detalle de Residuos del Punto de Acopio</h5>
                    <div class="ms-auto">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Retornar</button>
                        <button data-bs-toggle="tooltip" title="Nuevo Residuo"
                            class="btn btn-primary addResiduoBtn">Agregar</button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table" id="tableResiduo">
                            <input type="text" value="" hidden id="idPuntoAcopio">
                            <thead>
                                <tr>
                                    <th scope="col" style="emcabezado">Tipo Residuo</th>
                                    <th scope="col" style="emcabezado">Contenedor</th>
                                    <th scope="col" style="emcabezado">Material</th>
                                    <th scope="col" style="emcabezado">Cantidad</th>
                                    <th scope="col" style="emcabezado">Tapas</th>
                                    <th scope="col" style="emcabezado">Contenedor</th>
                                    <th scope="col" style="emcabezado">Rotulación</th>
                                    <th scope="col" style="emcabezado">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- <div class="modal-footer">
                   
                </div> --}}
            </div>
        </div>
    </div>

    <div class="modal fade" id="condicionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                        <div class="form-group">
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

    <div class="modal fade" id="addTipoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTipoModalLabel">Agregar nueva área</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="modelo" hidden>
                    <input type="text" id="select" hidden>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombreT" name="nombre" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveTipoBtn">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="qr-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Punto de Acopio Qr</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="display: flex; justify-content: center;">
                    <img id="qr-code" src="" alt="Código QR" />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="imprimirQrBtn">Imprimir</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
        let csrfToken = '{{ csrf_token() }}';
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        var tabla = $('#tableacopio').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('pruebaacopio.getAllAcopio') }}',
                "data": function(d) {
                    d.empresa = $('#empresa').val(); // Obtener valor de Empresa
                    d.estado = $('#estado').val(); // Obtener valor de Estado
                },
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "columns": [{
                    "data": "codigo"
                },
                {
                    "data": "descripcion"
                },
                {
                    "data": "area"
                },
                {
                    "data": "detalles_residuos_count"
                },
                {
                    "data": "detalles_residuos_sum_cantidad"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons = `<button data-bs-toggle="tooltip" title="Lista de Residuos"
                                                        class="btn action-btn btn-sm listResiduosBtn"
                                                        data-item="${ row.id }" data-codigo="${row.codigo}" data-descripcion="${row.descripcion}"><i
                                                            class="bi bi-list-task"></i></button>
                                                    <button type="button" class="btn action-btn btn-sm generate-qr"
                                                        data-id='${ row.id }' data-bs-toggle="tooltip"
                                                        title="Código Qr">
                                                        <i class="bi bi-qr-code"></i>
                                                    </button>
                                                    <button type="button" class="btn action-btn btn-sm editPuntoAcopioBtn"
                                                        data-id='${ row.id }' data-bs-toggle="tooltip"
                                                        title="Editar">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    `;

                        return buttons;
                    }
                },
            ]
        });

        // Aplicar los filtros cuando se seleccionan
        $('#empresa, #estado').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambian los selectores
        });

        $(document).ready(function() {

            $('.addTipoRegistro').click(function() {
                $('#modelo').val($(this).data('id'));
                $('#select').val($(this).data('tipo'));
                $('#puntoAcopioModal').modal('hide');
                $('#addTipoModal').modal('show');
            })

            $('#saveTipoBtn').click(function() {
                $.post("{{ route('auxiliares.store') }}", {
                        _token: token,
                        filtro: $('#modelo').val(),
                        nombre: $('#nombreT').val(),
                    },
                    function(data) {
                        // Si el guardado es exitoso
                        if (data) {
                            $('#addTipoModal').modal('hide');
                            $('#puntoAcopioModal').modal('show');
                            let options = ['por_peligrosidad', 'por_valorizacion', 'estado'];
                            if (options.includes($('#select').val())) {
                                $('#' + $('#select').val()).append(
                                    `<option value="${data.nombre}">${data.nombre}</option>`);
                            } else {
                                $('#' + $('#select').val()).append(
                                    `<option value="${data.id}">${data.nombre}</option>`);
                            }

                        } else {
                            alert('Error al guardar el tipo');
                        }
                    }
                );
            });

            // Add Punto Acopio
            $('#addPuntoAcopioBtn').on('click', function() {
                $('#puntoAcopioId').val('');
                $('#codigo').val('');
                $('#descripcion').val('');
                $('#lugar').prop('disabled', false);
                $('#puntoAcopioModal').modal('show');
            });

            // Save Punto Acopio
            $('#puntoAcopioForm').on('submit', function(e) {
                e.preventDefault();

                // Crear el FormData del formulario
                let formData = new FormData(this);
                formData.append('_token', csrfToken); // Agregar el token CSRF

                // Asegurar que se envíen los valores correctos de los checkboxes
                $('#puntoAcopioForm input[type="checkbox"]').each(function() {
                    if (!this.checked) {
                        formData.append(this.name, 0); // Si no está marcado, agregar como 0
                    } else {
                        formData.append(this.name, 1); // Si está marcado, agregar como 1
                    }
                });

                // Obtener el ID para determinar si es crear o actualizar
                let id = $('#puntoAcopioId').val();
                let url = id ? `{{ env('APP_URL') }}/puntos-acopio/${id}` :
                    '{{ env('APP_URL') }}/puntos-acopio';
                let type = id ? 'POST' : 'POST';

                $.ajax({
                    url: url,
                    type: type,
                    data: formData,
                    processData: false, // No procesar los datos como una cadena de consulta
                    contentType: false, // Dejar que el navegador determine el tipo de contenido
                    success: function(response) {
                        Swal.fire({
                            title: 'Éxito',
                            text: 'Los datos se guardaron correctamente.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload(); // Recargar la página
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Ocurrió un error al guardar los datos.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                });
            });

            // Edit Punto Acopio
            $(document).on('click', '.editPuntoAcopioBtn', function(e) {
                let id = $(this).data('id');
                $.get(`{{ env('APP_URL') }}/puntos-acopio/${id}`, function(data) {
                    $('#puntoAcopioId').val(id);

                    // Asignar valores a los campos, excluyendo el campo de imagen y manejando los checkbox
                    $.each(data, function(i, v) {
                        // Excluir el campo de archivo (image)
                        if (i !== 'image') {
                            let $element = $('#' + i);

                            // Comprobar si el elemento es un checkbox
                            if ($element.is(':checkbox')) {
                                // Marcar o desmarcar el checkbox según el valor (1 o true para marcado)
                                if (v == 1 || v === true) {
                                    $element.prop('checked', true);
                                } else {
                                    $element.prop('checked', false);
                                }
                            } else {
                                // Para los demás tipos de campos
                                $element.val(v);
                            }
                        }
                    });
                    $('#lugar').prop('disabled', true);
                    // Mostrar la imagen cargada en una etiqueta <img>
                    if (data.image) {
                        $('#image_preview').attr('src',
                            `{{ env('APP_URL') }}/storage/${data.image}`);
                        $('#image_preview').show();
                    }

                    $('#puntoAcopioModal').modal('show');
                });
            });

            // Delete Punto Acopio
            $('.deletePuntoAcopioBtn').on('click', function() {
                let id = $(this).closest('tr').data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar la empresa?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/puntos-acopio/${id}`,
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
                $.get("{{ route('detalleResiduo.get') }}",
                    function(data, textStatus, jqXHR) {
                        setOptions('id_tipo_residuo', data.tipoResiduo);
                        setOptions('id_contendor', data.contenedor);
                        setOptions('id_material', data.material);
                        setOptions('id_medida', data.medida);
                    },
                );
                $('#residuoId').val('');
                $('#cantidad').val('');
                $('#capacidad').val('');
                $('#puntoAcopioIdForResiduo').val($('#idPuntoAcopio').val());
                $('#listadoResiduoModal').modal('hide');
                $('#residuoModal').modal('show');
            });

            function setOptions(id, valores) {
                let opt = '<option value=""></option>';
                $.each(valores, function(i, v) {
                    opt += `<option value="${v.id}">${v.nombre}</option>`;
                });
                $("#" + id).html(opt);
            }

            // Save Residuo
            $('#residuoForm').on('submit', function(e) {
                e.preventDefault();
                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/detalle-residuo/${id}` :
                    '{{ env('APP_URL') }}/detalle-residuo';
                let type = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: type,
                    data: {
                        punto_acopio_id: $('#puntoAcopioIdForResiduo').val(),
                        id_tipo_residuo: $('#id_tipo_residuo').val(),
                        id_contendor: $('#id_contendor').val(),
                        id_material: $('#id_material').val(),
                        cantidad: $('#cantidad').val(),
                        capacidad: $('#capacidad').val(),
                        id_medida: $('#id_medida').val(),
                        contenedores: $('#contenedores').val(),
                        tapa: $('#tapa').val(),
                        pintura: $('#pintura').val(),
                        rotulacion: $('#rotulacion').val(),
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: "success",
                            title: "Info",
                            text: "Se guardo correctamente",
                        });
                        $('#tableResiduo').DataTable().ajax.reload();
                        tabla.ajax.reload(); // Recargar la tabla principal si es necesario
                        // listado.ajax.reload();
                        $('#residuoModal').modal('hide');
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
                let idPuntoAcopio = $('#idPuntoAcopio').val(id);
                let codigo = $(this).data('codigo');
                let descripcion = $(this).data('descripcion');

                // Inicializar el DataTable si no está ya inicializado
                if ($.fn.DataTable.isDataTable('#tableResiduo')) {
                    $('#tableResiduo').DataTable().destroy();
                }

                $('.title-listado').text(`Detalle: ${codigo} - ${descripcion}`);

                $('#tableResiduo').DataTable({
                    responsive: false,
                    "ajax": {
                        "type": "POST",
                        "url": '{{ route('detalleResiduo.getAll') }}',
                        "data": function(
                            d) { // Usa esta función para enviar datos adicionales
                            d._token = token; // Incluye el token aquí
                            d.id = id; // Agrega el id aquí
                        },
                        "dataSrc": ""
                    },
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
                    },
                    "columns": [{
                            "data": "tipo_residuo.nombre"
                        },
                        {
                            "data": "contenedor.nombre"
                        },
                        {
                            "data": "material.nombre"
                        },
                        {
                            "data": "cantidad"
                        },
                        {
                            "data": "tapa"
                        },
                        {
                            "data": "contenedores"
                        },
                        {
                            "data": "rotulacion"
                        },
                        {
                            "data": null,
                            "render": function(data, type, row) {
                                return `<div class="d-flex">
                                    <button type="button" class="btn action-btn btn-sm editResiduoBtn" data-id="${row.id}"
                                        data-idacopio="${row.pivot.id_punto_acopio}" data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                       <button type="button" class="btn action-btn btn-sm deleteResiduoBtn"
                                        data-id="${row.id}" data-idacopio="${row.pivot.id_punto_acopio}" data-bs-toggle="tooltip" title="Eliminar">
                                            <i class="bi bi-trash-fill"></i></button>
                                        </button>
                                </div>`;
                            },
                        },
                    ],
                    "createdRow": function(row) {
                        $('td', row).css('padding', '0'); // Elimina padding en cada celda
                    }
                });
                $('#listadoResiduoModal').modal('show');
            });

            // Edit Residuo
            $(document).on('click', '.editResiduoBtn', function(e) {
                let id = $(this).data('id');
                let idAcopio = $(this).data('idacopio');

                $.get(`{{ env('APP_URL') }}/detalle-residuo/${id}`, function(response) {
                    // Solicitar los datos para llenar los select
                    $.get("{{ route('detalleResiduo.get') }}", function(data) {
                        // Llenar los selects con los datos obtenidos
                        setOptions('id_tipo_residuo', data.tipoResiduo);
                        setOptions('id_contendor', data.contenedor);
                        setOptions('id_material', data.material);
                        setOptions('id_medida', data.medida);

                        // Seleccionar los valores actuales
                        $('#residuoId').val(response.id);
                        $('#id_tipo_residuo').val(response.id_tipo_residuo).trigger(
                            'change'); // Asegúrate de disparar el cambio si es necesario
                        $('#id_contendor').val(response.id_contendor).trigger('change');
                        $('#id_material').val(response.id_material).trigger('change');
                        $('#cantidad').val(response.cantidad);
                        $('#capacidad').val(response.capacidad);
                        $('#id_medida').val(response.id_medida).trigger('change');
                        $('#rotulacion').val(response.rotulacion).trigger('change');
                        $('#tapa').val(response.tapa).trigger('change');
                        $('#contenedores').val(response.contenedores).trigger('change');
                        $('#pintura').val(response.pintura).trigger('change');

                        $('#puntoAcopioIdForResiduo').val(idAcopio);
                        $('#listadoResiduoModal').modal('hide');
                        $('#residuoModal').modal('show');
                    });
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
                        $('#tableResiduo').DataTable().ajax.reload();
                        $('#condicionModal').modal('hide');
                        $('#listadoResiduoModal').modal('show');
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
                            url: `{{ env('APP_URL') }}/detalle-residuo/${id}`,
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
                                $('#tableResiduo').DataTable().ajax.reload();
                            }
                        });
                    }
                });

            });
        });

        $(document).on('click', '.generate-qr', function() {
            var id = $(this).data('id');

            // Establecer la URL del QR generado desde Laravel
            $('#qr-code').attr('src', '{{ env('APP_URL') }}/generate-qr/' + id);
            $('#qr-modal').modal('show');
        });

        // Funcionalidad para imprimir el código QR
        // ...dentro de tu $(document).ready o script global...
        $(document).on('click', '#imprimirQrBtn', function() {
            var qrImage = document.getElementById('qr-code');
            var qrSrc = qrImage.src;

            // Obtén los datos del punto de acopio (ajusta los selectores según tu modal)
            var area = $('#area').val() || $('#area').text();
            var codigo = $('#codigo').val() || $('#codigo').text();

            // QR pequeño abajo (puedes usar el mismo QR o uno diferente si lo tienes)
            var qrSmall = qrSrc;

            // Logo principal
            var logoUrl = "{{ asset('img/ecotrack-logo.png') }}";
            // Logo Soorpion
            var soorpionLogo = "{{ asset('img/soorpion-logo.png') }}";

            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Código QR - Punto de Acopio</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                .qr-container {
                    width: 400px;
                    margin: 0 auto;
                    border: 2px solid #222;
                    padding: 0;
                    background: #fff;
                }
                .logo {
                    width: 220px;
                    margin: 30px auto 10px auto;
                    display: block;
                }
                .line {
                    border-top: 2px solid #222;
                    margin: 10px 0 20px 0;
                }
                .qr-main {
                    display: block;
                    margin: 0 auto 20px auto;
                    width: 220px;
                    height: 220px;
                    border: 8px solid #f5f5f5;
                    background: #fff;
                }
                .area-label {
                    text-align: center;
                    font-size: 18px;
                    font-weight: 600;
                    margin-bottom: 0;
                    margin-top: 10px;
                }
                .codigo-label {
                    text-align: center;
                    font-size: 38px;
                    font-weight: bold;
                    margin: 0 0 20px 0;
                    letter-spacing: 2px;
                }
                .footer {
                    margin-top: 20px;
                    padding-bottom: 20px;
                }
                .footer-line {
                    border-top: 2px solid #222;
                    margin: 20px 0 10px 0;
                }
                .powered {
                    font-size: 13px;
                    color: #888;
                    text-align: left;
                    margin-bottom: 5px;
                }
                .soorpion-logo {
                    width: 90px;
                    display: block;
                    margin-bottom: 5px;
                }
                .qr-small {
                    width: 60px;
                    display: block;
                    margin: 0 auto 5px auto;
                }
                .frase {
                    font-size: 14px;
                    color: #222;
                    font-style: italic;
                    text-align: right;
                    margin-top: 5px;
                }
                @media print {
                    body, html { background: #fff !important; }
                    .qr-container { box-shadow: none !important; }
                }
            </style>
        </head>
        <body>
            <div class="qr-container">
                <img src="https://magus-qa.com/scorpion/public/images/scorpion-white.png" class="logo" alt="Logo Ecotrack">
                <div class="line"></div>
                <img src="${qrSrc}" class="qr-main" alt="QR Principal">
                <div class="area-label">${area}</div>
                <div class="codigo-label">${codigo}</div>
                <div class="footer">
                    <div class="footer-line"></div>
                    <div style="display: flex; align-items: flex-end; justify-content: space-between;">
                        <div>
                            <div class="powered">Powered by</div>
                            <img src="https://magus-qa.com/scorpion/public/images/scorpion.png" class="soorpion-logo" alt="Soorpion">
                        </div>
                        <div>
                            <img src="${qrSmall}" class="qr-small" alt="QR pequeño">
                            <div class="frase">
                                "El mundo cambia con tu ejemplo, no con tu opinión"
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
    `);
            printWindow.document.close();

            printWindow.onload = function() {
                setTimeout(function() {
                    printWindow.print();
                    printWindow.close();
                }, 500);
            };
        });

        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image_preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        $(document).ready(function() {
            $('#frecuencia').on('change', function() {
                if ($(this).val() === 'Diario') {
                    // Marcar todos los checkboxes si seleccionan "Diario"
                    $('input[type="checkbox"]').prop('checked', true);
                } else {
                    // Desmarcar todos los checkboxes si seleccionan otra opción
                    $('input[type="checkbox"]').prop('checked', false);
                }
            });
        });

        $('#lugar').change(function(e) {
            e.preventDefault();
            let id = $(this).val();
            $.ajax({
                type: "GET",
                url: "{{ env('APP_URL') }}/puntos-acopio/lugar/" + id,
                success: function(response) {
                    $('#codigo').val(response.codigo);
                    $('#descripcion').val(response.lugar);
                    $('#area').val(response.area);
                }
            });
        });
    </script>
@endsection
