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
                                            <th class="emcabezado">ID</th>
                                            <th class="emcabezado">Placa</th>
                                            <th class="emcabezado">Marca</th>
                                            <th class="emcabezado">Categoria</th>
                                            <th class="emcabezado">Color</th>
                                            <th class="emcabezado">Año</th>
                                            <th class="emcabezado">Condición</th>
                                            <th class="emcabezado">Acciones</th>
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

    @include('components.modal-create-vehiculo')
    @include('components.modal-edit-vehiculo')


    <div class="modal fade" id="documents-modal" tabindex="-1" aria-labelledby="documentsModalLabel" aria-hidden="true">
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
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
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
                    <button type="button" class="btn btn-info view-documents" data-id='${row.id}' data-bs-toggle="tooltip" title="Documentos del Vehículo">
                        <i class="bi bi-file-earmark-text"></i> </button>
                    <button type="button" class="btn btn-secondary edit-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Editar"
                        data-placa="${row.placa }"
                        data-marca="${ row.marca}"
                        data-categoria="${ row.categoria}"
                        data-ano="${ row.ano}"
                        data-color="${ row.color}"
                        data-carroceria="${ row.carroceria}"
                        data-ejes="${ row.ejes}"
                        data-combustible="${ row.combustible}"
                        data-carga_util_m3="${ row.carga_util_m3}"
                        data-carga_util_ton="${ row.carga_util_ton}"
                        data-condicion="${ row.condicion}"
                        data-placa_remolque="${ row.placaRemolque }"
                        data-ubicacion="${ row.ubicacion}"
                    >
                        <i class="bi bi-pencil-square" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn btn-danger delete-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                        <i class="bi bi-trash3-fill" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn btn-success generate-qr" data-id='${row.id}' data-bs-toggle="tooltip" title="Generar Qr">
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

            const placa = $(this).data('placa');
            const marca = $(this).data('marca');
            const categoria = $(this).data('categoria');
            const ano = $(this).data('ano');
            const color = $(this).data('color');
            const carroceria = $(this).data('carroceria');
            const ejes = $(this).data('ejes');
            const combustible = $(this).data('combustible');
            const carga_util_m3 = $(this).data('carga_util_m3');
            const carga_util_ton = $(this).data('carga_util_ton');
            const condicion = $(this).data('condicion');
            const placaRemolque = $(this).data('placa_remolque');
            const ubicacion = $(this).data('ubicacion');

            // Llenar los campos del formulario en el modal
            $('#edt-id').val(id);
            $('#edt-placa').val(placa);
            $('#edt-marca').val(marca);
            $('#edt-categoria').val(categoria);
            $('#edt-ano').val(ano);
            $('#edt-color').val(color);
            $('#edt-carroceria').val(carroceria);
            $('#edt-ejes').val(ejes);
            $('#edt-combustible').val(combustible);
            $('#edt-carga_util_m3').val(carga_util_m3);
            $('#edt-carga_util_ton').val(carga_util_ton);
            $('#edt-condicion').val(condicion);
            $('#edt-placaRemolque').val(placaRemolque);
            $('#edt-ubicacion').val(ubicacion);

            $('#updateModal').modal('show');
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

            var formData = new FormData(this);
            formData.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: '{{ route('vehiculos.update') }}', // Asegúrate de que la ruta sea la correcta para actualizar
                method: 'POST', // Cambia a PUT si usas métodos RESTful correctos
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.fire({
                        title: 'Vehículo actualizado!',
                        text: response.success,
                        icon: 'success'
                    });
                    $('#updateModal').modal('hide');
                    tabla.ajax.reload(); // Recarga la tabla para mostrar los cambios
                },
                error: function(error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Hubo un problema al actualizar el vehículo',
                        icon: 'error'
                    });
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
