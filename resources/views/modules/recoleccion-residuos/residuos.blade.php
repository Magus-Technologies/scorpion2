@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Residuos</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Residuos</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#residuoModal">
                                        Registro de Residuo
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tablaResiduos" class="display">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Residuo</th>
                                            <th class="emcabezado">Tipo</th>
                                            <th class="emcabezado">Por Peligrosidad</th>
                                            <th class="emcabezado">Por Valorización</th>
                                            <th class="emcabezado">Estado</th>
                                            <th class="emcabezado">UM</th>
                                            <th class="emcabezado">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($residuos as $residuo)
                                            @if (isset($residuo->tipoResiduo->nombre))
                                                <tr>
                                                    <td>{{ $residuo->nombre }}</td>
                                                    <td>{{ $residuo->tipoResiduo->nombre }}</td>
                                                    <td>{{ $residuo->por_peligrosidad }}</td>
                                                    <td>{{ $residuo->por_valorizacion }}</td>
                                                    <td>{{ $residuo->estado }}</td>
                                                    <td>{{ $residuo->unidad->nombre }}</td>
                                                    <td>
                                                        <button class="btn action-btn btn-sm editResiduoBtn"
                                                            data-bs-toggle="tooltip" title="Editar"
                                                            data-id="{{ $residuo->id }}"><i
                                                                class="bi bi-pencil-square"></i></button>
                                                        <button class="btn action-btn btn-sm deleteResiduoBtn"
                                                            data-bs-toggle="tooltip" title="Borrar"
                                                            data-id="{{ $residuo->id }}"><i
                                                                class="bi bi-trash-fill"></i></button>
                                                    </td>
                                                </tr>
                                            @endif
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

    <!-- Modal -->
    <div class="modal fade" id="residuoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="residuoModalLabel">Añadir Residuo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="residuoForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="residuoId" name="residuoId">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select name="tipo" id="tipo" class="form-control">
                                    @foreach ($tipoResiduo as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="caracteristica" class="form-label">Característica</label>
                                <select class="form-control" name="caracteristica" id="caracteristica">
                                    @foreach ($peligrosidades as $peligrosidad)
                                        <option value="{{ $peligrosidad->nombre }}">{{ $peligrosidad->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="condicion" class="form-label">Condición</label>
                                <select name="condicion" id="condicion" class="form-control">
                                    @foreach ($valoraciones as $valoracion)
                                        <option value="{{ $valoracion->nombre }}">{{ $valoracion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-control" id="estado" name="estado" required>
                                    @foreach ($estados as $estado)
                                        <option value="{{ $estado->nombre }}">{{ $estado->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="peligrosidad" class="form-label">Peligrosidad</label>
                                <select class="form-control" id="peligrosidad" name="peligrosidad">
                                    @foreach ($condicionUsos as $condicionUso)
                                        <option value="{{ $condicionUso->nombre }}">{{ $condicionUso->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="um" class="form-label">Unidad de Medida (UM)</label>
                                <select name="um" id="um" class="form-control">
                                    @foreach ($medidas as $medida)
                                        <option value="{{ $medida->id }}">{{ $medida->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="factor" class="form-label">Factor de conversión (de UM a Kg.)</label>
                                <input type="text" class="form-control" id="factor" name="factor">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="costo_comercializacion" class="form-label">Costo por comercialización (S/. x
                                    UM)</label>
                                <input type="text" class="form-control" id="costo_comercializacion"
                                    name="costo_comercializacion">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="costo_disposicion" class="form-label">Costo por disposición final (S/. x
                                    Ton)</label>
                                <input type="text" class="form-control" id="costo_disposicion"
                                    name="costo_disposicion">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="codigo_basilea" class="form-label">Código Basilea</label>
                                <select class="form-control" id="codigo_basilea" name="codigo_basilea" required>
                                    <option value="">Selecciona un código</option>
                                    @foreach ($codigosBasilea as $codigo)
                                        <option value="{{ $codigo->nombre }}">{{ $codigo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="sub_cod_basilea" class="form-label">Sub Código Basilea</label>
                                <select class="form-control" id="sub_cod_basilea" name="sub_cod_basilea" required>
                                    <option value="">Selecciona un subcódigo</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="descripcion" class="form-label">Descripción Sub Código de Basilea</label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="msds" class="form-label">MSDS del residuo</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" id="msds" name="msds"
                                        accept="application/pdf">
                                    <button type="button" class="btn btn-info" id="verPdfBtn">Ver PDF</button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="saveResiduoBtn">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addTipoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTipoModalLabel">Agregar nuevo tipo de residuo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="modelo" hidden>
                    <input type="text" id="select" hidden>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombreT" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripcion</label>
                        <textarea class="form-control" id="descripcionT" name="descripcion"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveTipoBtn">Guardar</button>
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

        $(document).ready(function() {
            $('#tablaResiduos').DataTable();
            $('#addTipoModal').on('hidden.bs.modal', function() {
                $('#residuoModal').modal('show');
            });
        });

        $('.addTipoRegistro').click(function() {
            $('#modelo').val($(this).data('id'));
            $('#select').val($(this).data('tipo'));
            $('#residuoModal').modal('hide');
            $('#addTipoModal').modal('show');
        })

        $('#addTipoModal').on('hidden.bs.modal', function() {
            $('#residuoModal').modal('show');
        });

        $('#saveTipoBtn').click(function() {
            $.post("{{ route('auxiliares.store') }}", {
                    _token: token,
                    filtro: $('#modelo').val(),
                    nombre: $('#nombreT').val(),
                    descripcion: $('#descripcionT').val()
                },
                function(data) {
                    // Si el guardado es exitoso
                    if (data) {
                        $('#addTipoModal').modal('hide');
                        $('#residuoModal').modal('show');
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

        $(document).ready(function() {
            $('#codigo_basilea').on('change', function() {
                let codigoSeleccionado = $(this).val();
                $.ajax({
                    url: '{{ env('APP_URL') }}/codigos-basilea/' + codigoSeleccionado +
                        '/subcodigos',
                    type: 'GET',
                    success: function(data) {
                        let subCodigoSelect = $('#sub_cod_basilea');
                        subCodigoSelect.empty(); // Limpiar las opciones anteriores

                        // Añadir nueva opción predeterminada
                        subCodigoSelect.append(
                            '<option value="">Selecciona un subcódigo</option>');

                        // Rellenar el select con los subcódigos recibidos
                        $.each(data, function(key, subcodigo) {
                            subCodigoSelect.append('<option value="' + subcodigo
                                .id + '">' + subcodigo.sub_codigo + '</option>');
                        });
                    },
                    error: function() {
                        // Manejo de errores
                        alert('Error al obtener los subcódigos');
                    }
                });
            });

            $('#sub_cod_basilea').change(function() {
                let id = $(this).val();
                $.post("{{ route('codigos_basilea.obtenerDescripcion') }}", {
                        _token: token,
                        id: id
                    },
                    function(data, textStatus, jqXHR) {
                        $('#descripcion').val(data.nombre);
                    },
                );
            });

            // Crear o editar residuo
            $('#residuoForm').on('submit', function(e) {
                e.preventDefault();

                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/residuos/${id}` : '{{ env('APP_URL') }}/residuos';
                let method = id ? 'PUT' : 'POST';

                // Crear FormData para enviar archivos
                let formData = new FormData();

                // Agregar todos los campos
                formData.append('_token', token);
                formData.append('nombre', $('#nombre').val());
                formData.append('tipo', $('#tipo').val());
                formData.append('por_peligrosidad', $('#caracteristica').val()); // Corrección del campo
                formData.append('por_valorizacion', $('#condicion').val()); // Corrección del campo
                formData.append('estado', $('#estado').val());
                formData.append('codigo_basilea', $('#codigo_basilea').val());
                formData.append('sub_cod_basilea', $('#sub_cod_basilea').val());
                formData.append('um', $('#um').val());
                formData.append('descripcion', $('#descripcion').val());
                formData.append('factor', $('#factor').val());
                formData.append('costo_comercializacion', $('#costo_comercializacion').val());
                formData.append('costo_disposicion', $('#costo_disposicion').val()); // Sin tilde
                formData.append('peligrosidad', $('#peligrosidad').val()); // Campo adicional

                // Agregar el archivo MSDS si existe
                let msdsFile = $('#msds')[0].files[0];
                if (msdsFile) {
                    formData.append('msds', msdsFile);
                }

                // Si es edición, agregar _method
                if (id) {
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    type: 'POST', // Siempre POST cuando usas FormData
                    data: formData,
                    processData: false, // No procesar los datos
                    contentType: false, // No establecer content-type (se hace automáticamente)
                    success: function(response) {
                        $('#residuoModal').modal('hide');
                        Swal.fire('¡Éxito!', 'Residuo guardado correctamente.', 'success');
                        location.reload(); // Recargar la página o actualizar la tabla
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        let errorMessage = 'Error al guardar el residuo';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                    }
                });
            });

            $('#verPdfBtn').on('click', function() {
                let fileInput = $('#msds')[0];
                let residuoId = $('#residuoId').val();

                if (fileInput.files.length > 0) {
                    // Archivo recién seleccionado
                    let file = fileInput.files[0];
                    if (file.type === 'application/pdf') {
                        let fileURL = URL.createObjectURL(file);
                        window.open(fileURL, '_blank');
                    } else {
                        Swal.fire('Error', 'El archivo seleccionado no es un PDF', 'error');
                    }
                } else if (residuoId) {
                    // PDF existente en el servidor - hacer petición AJAX
                    $.ajax({
                        url: `{{ route('residuos.verPdf', '') }}/${residuoId}`,
                        type: 'GET',
                        success: function(response) {
                            // response contiene la URL del PDF
                            window.open(response, '_blank');
                        },
                        error: function(xhr) {
                            if (xhr.status === 404) {
                                Swal.fire('Error', 'PDF no encontrado', 'error');
                            } else {
                                Swal.fire('Error', 'Error al cargar el PDF', 'error');
                            }
                        }
                    });
                } else {
                    Swal.fire('Información', 'No hay ningún archivo PDF seleccionado', 'info');
                }
            });

            // CAMBIO: Usar delegación de eventos para botón editar
            $(document).on('click', '.editResiduoBtn', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: `{{ env('APP_URL') }}/residuos/${id}`,
                    type: 'GET',
                    success: function(residuo) {
                        $('#residuoId').val(residuo.id);
                        $('#nombre').val(residuo.nombre);
                        $('#tipo').val(residuo.tipo);
                        $('#por_peligrosidad').val(residuo.por_peligrosidad);
                        $('#por_valorizacion').val(residuo.por_valorizacion);
                        $('#estado').val(residuo.estado);
                        $('#codigo_basilea').val(residuo.codigo_basilea);
                        $('#um').val(residuo.um);
                        $('#descripcion').val(residuo.descripcion);
                        $('#factor').val(residuo.factor);
                        $('#costo_comercializacion').val(residuo.costo_comercializacion);
                        $('#costo_disposición').val(residuo.costo_disposición);
                        $('#created_at').val(residuo.created_at);
                        $('#updated_at').val(residuo.updated_at);

                        cargarSubCodigos(residuo.codigo_basilea, residuo.sub_cod_basilea);

                        $('#residuoModalLabel').text('Editar Residuo');
                        $('#residuoModal').modal('show');
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al cargar los datos del residuo');
                    }
                });
            });

            function cargarSubCodigos(codigoBasilea, subCodSeleccionado) {
                // Primero, busca los subcódigos
                $.ajax({
                    url: '{{ env('APP_URL') }}/codigos-basilea/' + codigoBasilea + '/subcodigos',
                    type: 'GET',
                    success: function(data) {
                        let subCodigoSelect = $('#sub_cod_basilea');
                        subCodigoSelect.empty(); // Limpiar las opciones anteriores

                        // Añadir nueva opción predeterminada
                        subCodigoSelect.append('<option value="">Selecciona un subcódigo</option>');

                        // Rellenar el select con los subcódigos recibidos
                        $.each(data, function(key, subcodigo) {
                            subCodigoSelect.append('<option value="' + subcodigo.id + '">' +
                                subcodigo.sub_codigo + '</option>');
                        });

                        // Seleccionar el subcódigo correspondiente, si existe
                        subCodigoSelect.val(subCodSeleccionado);
                    },
                    error: function() {
                        // Manejo de errores
                        alert('Error al obtener los subcódigos');
                    }
                });
            }

            // CAMBIO: Usar delegación de eventos para botón eliminar
            $(document).on('click', '.deleteResiduoBtn', function() {
                let id = $(this).data('id');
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
                            url: `{{ env('APP_URL') }}/residuos/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminado!",
                                    text: "Registro eliminado correctamente.",
                                    icon: "success"
                                });
                                location.reload();
                            },
                            error: function(error) {
                                console.log(error);
                                alert('Error al eliminar el residuo');
                            }
                        });
                    }
                });
            });

            // Limpiar el modal al abrirlo para crear un nuevo residuo
            $('#residuoModal').on('hidden.bs.modal', function() {
                $('#residuoForm')[0].reset();
                $('#residuoId').val('');
                $('#residuoModalLabel').text('Añadir Residuo');
            });
        });
    </script>
@endsection
