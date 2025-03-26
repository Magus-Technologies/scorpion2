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
                    <h3 class="fw-bold mb-3">VEHÍCULOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Vehiculos</div>
                                <div class="card-tools" style="display: flex;">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button id="addBtn" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="vehiculos-table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Placa</th>
                                            <th class="emcabezado">Marca</th>
                                            <th class="emcabezado">Categoria</th>
                                            <th class="emcabezado">Color</th>
                                            <th class="emcabezado">Año</th>
                                            <th class="emcabezado">Condición</th>
                                            <th class="emcabezado">Ubicación</th>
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


    <div class="modal fade" id="documents-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
    <div class="modal fade" id="addTipoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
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

    <div class="modal fade" id="qr-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                    "data": "ubicacion"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `
                    <button type="button" class="btn action-btn btn-sm view-documents" data-id='${row.id}' data-bs-toggle="tooltip" title="Documentos del Vehículo">
                        <i class="bi bi-file-earmark-text"></i> </button>
                    <button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Editar">
                        <i class="bi bi-pencil-square" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn action-btn btn-sm delete-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                        <i class="bi bi-trash3-fill" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn action-btn btn-sm generate-qr" data-id='${row.id}' data-bs-toggle="tooltip" title="Generar Qr">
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
            $.get("{{ route('vehiculos.getOne') }}", {
                    id: id
                },
                function(data, textStatus, jqXHR) {
                    // Llenar los campos del formulario en el modal
                    $('#edt-id').val(data.id);
                    $('#edt-placa').val(data.placa);
                    $('#edt-marca').val(data.marca);
                    $('#edt-categoria').val(data.categoria);
                    $('#edt-ano').val(data.ano);
                    $('#edt-color').val(data.color);
                    $('#edt-carroceria').val(data.carroceria);
                    $('#edt-ejes').val(data.ejes);
                    $('#edt-combustible').val(data.combustible);
                    $('#edt-carga_util_m3').val(data.carga_util_m3);
                    $('#edt-carga_util_ton').val(data.carga_util_ton);
                    $('#edt-condicion').val(data.condicion);
                    $('#edt-placaRemolque').val(data.placaRemolque);
                    $('#edt-ubicacion').val(data.ubicacion);

                    $('#edt-tarjeta_propiedad_inicio').val(data.tarjeta_propiedad_inicio);
                    $('#edt-tarjeta_propiedad_inicio').val(data.tarjeta_propiedad_vencimiento);
                    if (data.tarjeta_propiedad_archivo) {
                        $('#tarjeta_propiedad-link').attr('href', '{{ env('APP_URL') }}/storage/' + data
                            .tarjeta_propiedad_archivo);
                        $('#tarjeta_propiedad-link').show();
                    }

                    $('#edt-inspeccion_tecnica_inicio').val(data.tarjeta_propiedad_inicio);
                    $('#edt-inspeccion_tecnica_vencimiento').val(data.inspeccion_tecnica_vencimiento);
                    if (data.inspeccion_tecnica_archivo) {
                        $('#tarjeta_propiedad-link').attr('href', '{{ env('APP_URL') }}/storage/' + data
                            .inspeccion_tecnica_archivo);
                        $('#tarjeta_propiedad-link').show();
                    }

                    $('#edt-soat_inicio').val(data.soat_inicio);
                    $('#edt-soat_vencimiento').val(data.soat_vencimiento);
                    if (data.soat_archivo) {
                        $('#soat_archivo-link').attr('href', '{{ env('APP_URL') }}/storage/' + data
                            .soat_archivo);
                        $('#soat_archivo-link').show();
                    }

                    $('#edt-seguro_vehicular_inicio').val(data.seguro_vehicular_inicio);
                    $('#edt-seguro_vehicular_vencimiento').val(data.seguro_vehicular_vencimiento);
                    if (data.seguro_vehicular_archivo) {
                        $('#seguro_vehicular_archivo-link').attr('href', '{{ env('APP_URL') }}/storage/' + data
                            .seguro_vehicular_archivo);
                        $('#seguro_vehicular_archivo-link').show();
                    }

                    $('#edt-gps_inicio').val(data.gps_inicio);
                    $('#edt-gps_vencimiento').val(data.gps_vencimiento);
                    if (data.gps_archivo) {
                        $('#gps_archivo-link').attr('href', '{{ env('APP_URL') }}/storage/' + data
                            .gps_archivo);
                        $('#gps_archivo-link').show();
                    }

                    $('#edt-tuc_inicio').val(data.tuc_inicio);
                    $('#edt-tuc_vencimiento').val(data.tuc_vencimiento);
                    if (data.tuc_archivo) {
                        $('#tuc_archivo-link').attr('href', '{{ env('APP_URL') }}/storage/' + data
                            .tuc_archivo);
                        $('#tuc_archivo-link').show();
                    }

                    $('#edt-certificado_habilitacion_inicio').val(data.certificado_habilitacion_inicio);
                    $('#edt-certificado_habilitacion_vencimiento').val(data
                        .certificado_habilitacion_vencimiento);
                    if (data.certificado_habilitacion_archivo) {
                        $('#certificado_habilitacion_archivo-link').attr('href',
                            '{{ env('APP_URL') }}/storage/' + data
                            .certificado_habilitacion_archivo);
                        $('#certificado_habilitacion_archivo-link').show();
                    }

                    $('#edt-resolucion_habilitacion_inicio').val(data.resolucion_habilitacion_inicio);
                    $('#edt-resolucion_habilitacion_vencimiento').val(data
                        .resolucion_habilitacion_vencimiento);
                    if (data.resolucion_habilitacion_archivo) {
                        $('#resolucion_habilitacion_archivo-link').attr('href',
                            '{{ env('APP_URL') }}/storage/' + data
                            .resolucion_habilitacion_archivo);
                        $('#certificado_habilitacion_archivo-link').show();
                    }

                    $('#edt-poliza_responsabilidad_civil_inicio').val(data.poliza_responsabilidad_civil_inicio);
                    $('#edt-poliza_responsabilidad_civil_vencimiento').val(data
                        .poliza_responsabilidad_civil_vencimiento);
                    if (data.poliza_responsabilidad_civil_archivo) {
                        $('#poliza_responsabilidad_civil_archivo-link').attr('href',
                            '{{ env('APP_URL') }}/storage/' + data
                            .poliza_responsabilidad_civil_archivo);
                        $('#poliza_responsabilidad_civil_archivo-link').show();
                    }

                    $('#edt-tarjeta_propiedad_inicio').val(data.tarjeta_propiedad_inicio);
                    $('#edt-tarjeta_propiedad_vencimiento').val(data
                        .tarjeta_propiedad_vencimiento);
                    if (data.poliza_responsabilidad_civil_archivo) {
                        $('#tarjeta_propiedad_archivo-link').attr('href',
                            '{{ env('APP_URL') }}/storage/' + data
                            .tarjeta_propiedad_archivo);
                        $('#tarjeta_propiedad_archivo-link').show();
                    }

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
