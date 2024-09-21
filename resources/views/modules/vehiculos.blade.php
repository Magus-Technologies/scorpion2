@extends('layout')

@section('content')
    <style>
        .btn-custom {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-custom:hover {
            background-color: #0056b3;
            color: white;
        }
    </style>
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Vehiculos</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Vehiculos</div>
                                <div class="card-tools" style="display: flex;">
                                    <button id="addBtn" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="vehiculos-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Placa</th>
                                            <th>Marca</th>
                                            <th>Categoria</th>
                                            <th>Color</th>
                                            <th>Año</th>
                                            <th>Condición</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Vehiculo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="direccion_actual">Placa Vehicular</label>
                                <input type="text" name="placa" class="form-control" id="placa" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="foto_placa">Foto</label>
                                <input type="file" name="foto_placa" class="form-control" accept="application/pdf">
                            </div>
                            <div class="form-group col-md-2">
                                <label for="marca">Marca:</label>
                                <div class="input-group">
                                    <select name="marca" id="marca" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        @foreach ($marcasCarro as $marcaCarro)
                                            <option value="{{ $marcaCarro->nombre }}">{{ $marcaCarro->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-secondary addTipoRegistro" data-id="MarcasCarro"
                                        data-tipo='marca'>
                                        +
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="categoria">Categoría:</label>
                                <div class="input-group">
                                    <select name="categoria" id="categoria" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->nombre }}">{{ $categoria->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-secondary addTipoRegistro" data-id="Categoria"
                                        data-tipo='categoria'>
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="form-group col-md-2">
                                <label for="color">Color:</label>
                                <input type="text" name="color" class="form-control" id="color" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="ano">Año:</label>
                                <input type="number" name="ano" class="form-control" id="ano" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="carroceria">Carrocería:</label>
                                <div class="input-group">
                                    <select name="carroceria" id="carroceria" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        @foreach ($carrocerias as $carroceria)
                                            <option value="{{ $carroceria->nombre }}">{{ $carroceria->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-secondary addTipoRegistro" data-id="Carroceria"
                                        data-tipo='carroceria'>
                                        +
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="ejes">Ejes:</label>
                                <input type="number" name="ejes" class="form-control" id="ejes" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="carga_util_m3">Carga Útil m3:</label>
                                <input type="number" step="0.01" name="carga_util_m3" class="form-control"
                                    id="carga_util_m3" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="carga_util_ton">Carga Útil Ton:</label>
                                <input type="number" step="0.01" name="carga_util_ton" class="form-control"
                                    id="carga_util_ton" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-2">
                                <label for="combustible">Combustible:</label>
                                <div class="input-group">
                                    <select name="combustible" id="combustible" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        @foreach ($combustibles as $combustible)
                                            <option value="{{ $combustible->nombre }}">{{ $combustible->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-secondary addTipoRegistro"
                                        data-id="Combustible" data-tipo='combustible'>
                                        +
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="condicion">Condición:</label>
                                <div class="input-group">
                                    <select name="condicion" id="condicion" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        @foreach ($condiciones as $condicione)
                                            <option value="{{ $condicione->nombre }}">{{ $condicione->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="btn btn-secondary addTipoRegistro" data-id="Condicion"
                                        data-tipo='condicion'>
                                        +
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="ubicacion">Ubicación:</label>
                                <select name="ubicacion" id="ubicacion" class="form-control" required>
                                    <option value="prueba">prueba</option>
                                </select>
                            </div>
                        </div>

                        <!-- Inspecciones y otros documentos -->
                        @foreach (['Inspeccion Tecnica', 'SOAT', 'Seguro Vehicular', 'GPS', 'TUC', 'Certificado Habilitacion', 'Resolucion Habilitacion', 'Poliza Responsabilidad Civil'] as $doc)
                            <div class="row">
                                <label>{{ $doc }}:</label>
                                <div class="form-group col-md-4">
                                    <label for="inicio">Inicio:</label>
                                    <input type="date" name="{{ strtolower(str_replace(' ', '_', $doc)) }}_inicio"
                                        class="form-control">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="vence">Vence:</label>
                                    <input type="date"
                                        name="{{ strtolower(str_replace(' ', '_', $doc)) }}_vencimiento"
                                        class="form-control">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="inicio">Archivo:</label>
                                    <input type="file" name="{{ strtolower(str_replace(' ', '_', $doc)) }}_archivo"
                                        class="form-control" accept="application/pdf">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detalle</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updateForm">
                    @csrf
                    <div class="modal-body">
                        <input type="text" id="idModel" value="" hidden>
                        <input type="text" id="model" value="" hidden>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombreU" name="nombre" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="documents-modal" tabindex="-1" aria-labelledby="documentsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentsModalLabel">Documentos del Vehículo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Aquí se cargan dinámicamente los documentos del vehículo -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addTipoModal" tabindex="-1" aria-labelledby="addTipoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTipoModalLabel">Agregar</h5>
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

    <div class="modal fade" id="qr-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Qr Vehicular</h1>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.0/qrious.min.js"></script>

    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#vehiculos-table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('vehiculos.showAll') }}', // Ruta que obtiene todos los vehículos
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "placa"
                },
                {
                    "data": "marca"
                },
                {
                    "data": "categoria"
                },
                {
                    "data": "color"
                },
                {
                    "data": "ano"
                },
                {
                    "data": "condicion"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `
                    <button type="button" class="btn btn-info view-documents" data-id='${row.id}'>
                        <i class="bi bi-file-earmark-text"></i> </button>
                    <button type="button" class="btn btn-secondary edit-btn" data-id='${row.id}'>
                        <i class="bi bi-pencil-square" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn btn-danger delete-btn" data-id='${row.id}'>
                        <i class="bi bi-trash3-fill" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn btn-success generate-qr" data-id='${row.id}'>
                        <i class="bi bi-qr-code"></i> 
                    </button>`;
                    }
                }
            ]
        });

        $(document).on('click', '.addTipoRegistro', function(e) {
            $('#modelo').val($(this).data('id'));
            $('#select').val($(this).data('tipo'));
            $('#createModal').modal('hide');
            $('#addTipoModal').modal('show');
        })

        $('#addTipoModal').on('hidden.bs.modal', function() {
            $('#createModal').modal('show');
        });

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
                        $('#createModal').modal('show');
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

        $(document).on('click', '#addBtn', function(e) {
            let filtro = $('#filtroAdd').val();
            $('#createModal').modal('show');
        });

        $('#createForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);

            $.ajax({
                url: '{{ route('vehiculos.store') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        title: 'Vehículo guardado!',
                        text: response.success,
                        icon: 'success'
                    });
                    $('#createModal').modal('hide');
                    tabla.ajax.reload();
                },
                error: function(error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Hubo un problema al guardar el vehículo',
                        icon: 'error'
                    });
                }
            });
        });

        $(document).on('click', '.edit-btn', function(e) {
            let id = $(this).data('id');
            let filtro = $('#filtro').val();
            $.post("{{ route('cargos.getOne') }}", {
                    _token: token,
                    id: id,
                },
                function(data, textStatus, jqXHR) {
                    $('#idModel').val(id);
                    $('#model').val(filtro);
                    $('#nombreU').val(data.nombre);
                    $('#updateModal').modal('show');
                },
            );
        });

        $(document).on('click', '.delete', function(e) {
            let id = $(this).data('id');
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
                        url: '{{ route('cargos.delete') }}',
                        type: 'POST',
                        data: {
                            _token: token,
                            id: id,
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "registro eliminado correctamente.",
                                icon: "success"
                            });
                            tabla.ajax.reload();
                        }
                    });
                }
            });
        });

        $('#updateForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('cargos.updateOne') }}',
                type: 'POST',
                data: {
                    _token: token,
                    id: $('#idModel').val(),
                    nombre: $('#nombreU').val(),
                },
                success: function(response) {
                    $('#updateModal').modal('hide');
                    tabla.ajax.reload();
                },
                error: function(error) {
                    console.log(error);
                    alert('Error al guardar el residuo');
                }
            });
        });

        $(document).on('click', '.delete-btn', function() {
            var id = $(this).data('id');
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
                        url: '{{ env('APP_URL') }}/vehiculos/delete/' + id,
                        data: {
                            _token: token
                        },
                        type: 'DELETE',
                        success: function(result) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "registro eliminado correctamente.",
                                icon: "success"
                            });
                            tabla.ajax.reload();
                        }
                    });

                }
            });
        });

        $(document).on('click', '.view-documents', function() {
            var id = $(this).data('id');
            $.ajax({
                url: '{{ env('APP_URL') }}/vehiculos/documents/' + id,
                type: 'GET',
                success: function(data) {
                    var modalBody = '';
                    $.each(data, function(key, value) {
                        if (value) { // Verificar si hay URL
                            modalBody += `
                        <p>
                            <a href="${value}" target="_blank"  class="btn-custom">
                                ${key}
                            </a>
                        </p>`;
                        } else {
                            modalBody += `<p>${key}: No disponible</p>`;
                        }
                    });
                    $('#documents-modal .modal-body').html(modalBody);
                    $('#documents-modal').modal('show');
                }
            });
        });

        $(document).on('click', '.generate-qr', function() {
            var id = $(this).data('id');

            // Establecer la URL del QR generado desde Laravel
            $('#qr-code').attr('src', '{{ env('APP_URL') }}/generate-qr/' + id);
            $('#qr-modal').modal('show');
        });
    </script>
@endsection
