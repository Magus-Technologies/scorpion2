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
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Código</th>
                                            <th class="emcabezado">Descripción</th>
                                            <th class="emcabezado">Área</th>
                                            <th class="emcabezado">Contenedores</th>
                                            <th class="emcabezado">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="puntosAcopioTable">
                                        @foreach ($puntosAcopio as $punto)
                                            <tr data-id="{{ $punto->id }}">
                                                <td>{{ $punto->codigo }}</td>
                                                <td>{{ $punto->descripcion }}</td>
                                                <td>{{ $punto->area }}</td>
                                                <td>{{ $punto->detalles_residuos_count }}</td>
                                                <td>
                                                    <button data-bs-toggle="tooltip" title="Editar"
                                                        class="btn action-btn editPuntoAcopioBtn"><i
                                                            class="bi bi-pencil-square"></i></button>
                                                    <button data-bs-toggle="tooltip" title="Eliminar"
                                                        class="btn action-btn deletePuntoAcopioBtn"><i
                                                            class="bi bi-trash-fill"></i></button>
                                                    <button data-bs-toggle="tooltip" title="Lista de Residuos"
                                                        class="btn action-btn listResiduosBtn"
                                                        data-item="{{ $punto->id }}"><i
                                                            class="bi bi-list-task"></i></button>
                                                    <button type="button" class="btn action-btn generate-qr"
                                                        data-id='{{ $punto->id }}' data-bs-toggle="tooltip"
                                                        title="Código Qr">
                                                        <i class="bi bi-qr-code"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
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
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-lg">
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
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false"
                                        tabindex="-1">INFRAESTRUCTURA</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="codigo">Código</label>
                                            <input type="text" class="form-control" id="codigo" name="codigo"
                                                required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="descripcion">Descripción</label>
                                            <input type="text" class="form-control" id="descripcion"
                                                name="descripcion" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="lat">Coordenadas de ubicación:</label>
                                            <input type="text" name="lat" class="form-control" id="lat"
                                                required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="lat">Coordenadas de ubicación:</label>
                                            <input type="text" name="lon" class="form-control" id="lon"
                                                required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="area">Área</label>
                                            <select name="area" id="area" name="area" class="form-control">
                                                @foreach ($areas as $area)
                                                    <option value="{{ $area->denominacion_area }}">
                                                        {{ $area->denominacion_area }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="foto">Fotografía:</label>
                                            <input type="file" class="form-control" id="image" name="image"
                                                accept="image/*" onchange="previewImage(event)">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="column col-md-6 py-2 px3">
                                            <div class="form-group col-md-12 p-0 py-1">
                                                <label for="frecuencia">Frecuencia de recolección</label>
                                                <select name="frecuencia" id="frecuencia" class="form-control" required>
                                                    <option value="">--Seleccionar--</option>
                                                    <option value="Diario">Diario</option>
                                                    <option value="Interdiario">Interdiario</option>
                                                    <option value="Semanal">Semanal</option>
                                                    <option value="Quincenal">Quincenal</option>
                                                    <option value="Mensual">Mensual</option>
                                                    <option value="Trimestral">Trimestral</option>
                                                    <option value="Semestral">Semestral</option>
                                                    <option value="Anual">Anual</option>
                                                    <option value="Otros">Otros</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-12 d-flex p-0">
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="Lun">
                                                        L
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                        name="lun" id="lun">
                                                </div>
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="mar">
                                                        M
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="mar" id="mar">
                                                </div>
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="mie">
                                                        M
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="mie" id="mie">
                                                </div>
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="jue">
                                                        J
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="jue" id="jue">
                                                </div>
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="vie">
                                                        V
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="vie" id="vie">
                                                </div>
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="sab">
                                                        S
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="sab" id="sab">
                                                </div>
                                                <div class="form-check col-md-1 me-3 p-1">
                                                    <label class="form-check-label" for="dom">
                                                        D
                                                    </label>
                                                    <input class="form-check-input" type="checkbox" value=""
                                                        name="dom" id="dom">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="column col-md-6 d-flex justify-content-center">
                                            <div class="form-group col-md-12 d-flex justify-content-center">
                                                <img id="image_preview" src="#" alt="Vista previa de imagen"
                                                    style="display:none; max-width:220px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="techo" class="form-label">Techo:</label>
                                            <select name="techo" id="techo" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="puerta" class="form-label">Puerta:</label>
                                            <select name="puerta" id="puerta" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="rejas_cerco" class="form-label">Rejas/cerco</label>
                                            <select name="rejas_cerco" id="rejas_cerco" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="seguros" class="form-label">Seguros</label>
                                            <select name="seguros" id="seguros" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="rampa_base" class="form-label">Rampa/Base</label>
                                            <select name="rampa_base" id="rampa_base" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="bandejas" class="form-label">Bandejas</label>
                                            <select name="bandejas" id="bandejas" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="panel_cartillas" class="form-label">Panel/Cartillas</label>
                                            <select name="panel_cartillas" id="panel_cartillas" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="senalitica" class="form-label">Señalética</label>
                                            <select name="senalitica" id="senalitica" class="form-control">
                                                @foreach ($condicionesContenedor as $condicion)
                                                    <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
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
                        <div class="form-group">
                            <label for="tipo">Tipo Residuo</label>
                            <select name="id_tipo_residuo" id="id_tipo_residuo" class="form-control" required>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="contenedor">Contenedor</label>
                            <select name="id_contendor" id="id_contendor" class="form-control" required>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="material">Material</label>
                            <select name="id_material" id="id_material" class="form-control" required>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control" id="cantidad" name="cantidad" required>
                        </div>
                        <div class="form-group">
                            <label for="capacidad">Capacidad</label>
                            <input type="number" class="form-control" id="capacidad" name="capacidad" required>
                        </div>
                        <div class="form-group">
                            <label for="id_medida">Unidad de Medida</label>
                            <select name="id_medida" id="id_medida" class="form-control" required>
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

    <!-- Modal for Residuo -->
    <div class="modal fade" id="listadoResiduoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Residuos del Punto de Acopio</h5>
                    <div class="ms-auto">
                        <button data-bs-toggle="tooltip" title="Nuevo Residuo" class="btn btn-info addResiduoBtn"><i
                                class="bi bi-plus-circle"></i>Nuevo Residuo</button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table" id="tableResiduo">
                            <input type="text" value="" hidden id="idPuntoAcopio">
                            <thead>
                                <tr>
                                    <th scope="col" style="font-size: 10px">Tipo Residuo</th>
                                    <th scope="col" style="font-size: 10px">Contenedor</th>
                                    <th scope="col" style="font-size: 10px">Material</th>
                                    <th scope="col" style="font-size: 10px">Cantidad</th>
                                    <th scope="col" style="font-size: 10px">Capacidad</th>
                                    <th scope="col" style="font-size: 10px">Um</th>
                                    <th scope="col" style="font-size: 10px">Tapas</th>
                                    <th scope="col" style="font-size: 10px">Contenedor</th>
                                    <th scope="col" style="font-size: 10px">Rotulación</th>
                                    <th scope="col" style="font-size: 10px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Retornar</button>
                </div>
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
            $('.table').DataTable();
            $('[data-bs-toggle="tooltip"]').tooltip();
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
            $('.editPuntoAcopioBtn').on('click', function() {
                let id = $(this).closest('tr').data('id');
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
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: "success",
                            title: "Info",
                            text: "Se guardo correctamente",
                        });
                        $('#tableResiduo').DataTable().ajax.reload();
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

                // Inicializar el DataTable si no está ya inicializado
                if ($.fn.DataTable.isDataTable('#tableResiduo')) {
                    $('#tableResiduo').DataTable().destroy();
                }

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
                            "data": "capacidad"
                        },
                        {
                            "data": "medida.abreviatura"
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
                                return `<button type="button" class="btn btn-icon btn-round btn-success editResiduoBtn" data-id="${row.id}"
                                        data-idacopio="${row.pivot.id_punto_acopio}" data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                       <button type="button" class="btn btn-icon btn-round btn-danger deleteResiduoBtn"
                                        data-id="${row.id}" data-idacopio="${row.pivot.id_punto_acopio}" data-bs-toggle="tooltip" title="Eliminar">
                                            <i class="bi bi-trash-fill"></i></button>
                                        </button>
                                        <button type="button" class="btn btn-icon btn-round btn-warning editCondicion" data-id="${row.id}" data-bs-toggle="tooltip" title="Estado de accesorios">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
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
    </script>
@endsection
