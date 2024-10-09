@push('empresa-script')
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('organizacion.getAll') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "language": {
                "url": "{{ asset('/js/Spanish.json') }}"
            },
            "columns": [{
                    "data": "ruc"
                },
                {
                    "data": "razon_social"
                },
                {
                    "data": "direccion",
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` <button type="button" class="btn action-btn edit-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil-square" style="color: white;"></i>
                            </button>
                            <button type="button" class="btn action-btn delete"
                                    data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                    <i class="bi bi-trash3-fill" style="color: white;"></i>
                            </button>
                            <button data-bs-toggle="tooltip" title="Lista de Empresa" class="btn action-btn listResiduosBtn"
                                data-item="${row.id}"><i class="bi bi-list-task"></i></button>
                            `;
                    },
                },
            ],

        });

        $('#addEmpresa').click(function() {
            $('#formOranizacion')[0].reset();
            $('#createOrganizacionModal').modal('show');
        });

        $('.search-btn').on('click', function() {
            // Obtener el valor del input correspondiente al botón clickeado
            let documento = $(this).siblings('.documento').val();
            let tipo = $(this).data('tipo');
            let razon = $(this).data('razon');
            let dirreccion = $(this).data('dirreccion');

            if (!documento) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo Vacío',
                    text: 'Por favor, ingrese el DNI.'
                });
                return;
            }

            // Mostrar mensaje de carga sin temporizador
            Swal.fire({
                title: 'Buscando...',
                html: 'Por favor, espere.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading(); // Mostrar el indicador de carga
                }
            });

            let ruta = tipo == 'ruc' ? '{{ route('apidocumento.ruc') }}' : '{{ route('apidocumento.dni') }}';

            $.ajax({
                url: ruta,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    documento: documento
                },
                success: function(response) {
                    Swal.close(); // Cerrar el mensaje de carga cuando la solicitud sea exitosa
                    if (response) {
                        if (tipo == 'ruc') {
                            $('#' + razon).val(response.razonSocial);
                            $('#' + dirreccion).val(response.direccion);
                        } else {
                            let datos = response.nombre ? `${response.nombre}` :
                                `${response.nombres} ${response.apellidoPaterno} ${response.apellidoMaterno}`;
                            $('#' + razon).val(datos);
                        }
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Datos no encontrados',
                            text: 'No se encontraron datos para el DNI proporcionado.'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close(); // Cerrar el mensaje de carga si hay un error
                    console.error('Error:', xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al buscar el DNI.'
                    });
                }
            });
        });

        $('#formOranizacion').on('submit', function(e) {
            e.preventDefault();

            let id = $('#id_organizacion').val();

            let formData = new FormData(this);
            formData.append('_token', token); // Agregar el token CSRF

            let url = id ? `{{ env('APP_URL') }}/organizacion/${id}` :
                '{{ env('APP_URL') }}/organizacion';
            let method = id ? 'POST' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false, // No procesar los datos como una cadena de consulta
                contentType: false, // Dejar que el navegador determine el tipo de contenido
                success: function(response) {
                    Swal.fire({
                        title: 'Éxito',
                        text: 'Registro guardado con éxito',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#createOrganizacionModal').modal('hide');
                        tabla.ajax.reload();
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Hubo un problema al guardar el registro.';
                    if (xhr.status === 400) {
                        errorMessage = xhr.responseJSON.error;
                    }
                    Swal.fire({
                        title: 'Error',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');
            // Realiza una petición AJAX para obtener los datos del empleado
            $.ajax({
                url: '{{ env('APP_URL') }}/organizacion/' + id,
                method: 'GET',
                success: function(data) {
                    $('#id_organizacion').val(id);
                    $('#ruc_grupo').val(data.ruc);
                    $('#razon_social_grupo').val(data.razon_social);
                    $('#direccion_grupo').val(data.direccion);
                    $('#createOrganizacionModal').modal('show');
                }
            });
        });

        $(document).on('click', '.delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: "Esta seguro",
                text: "¿Desea eliminar la Organizacion?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ env('APP_URL') }}/organizacion/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: token,
                        },
                        success: function(data) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "Empresa eliminado correctamente.",
                                icon: "success"
                            });
                            tabla.ajax.reload();
                        }
                    });

                }
            });
        });

        $(document).on('click', '.listResiduosBtn', function(e) {
            let id = $(this).data('item');
            $('#idOrganizacion').val(id);

            // Inicializar el DataTable si no está ya inicializado
            if ($.fn.DataTable.isDataTable('#tableResiduo')) {
                $('#tableResiduo').DataTable().destroy();
            }

            $('#tableResiduo').DataTable({
                responsive: false,
                "ajax": {
                    "type": "POST",
                    "url": '{{ route('empresa.getAll') }}',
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
                        "data": "razon_social"
                    },
                    {
                        "data": "ruc"
                    },
                    {
                        "data": "direccion"
                    },
                    {
                        "data": "telefono"
                    },
                    {
                        "data": "correo"
                    },
                    {
                        "data": "condicion"
                    },
                    {
                        "data": "dni"
                    },
                    {
                        "data": "nombre"
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            return `<button type="button" class="btn btn-icon btn-round btn-success editEmpresaBtn" data-id="${row.id}"
                                        data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                       <button type="button" class="btn btn-icon btn-round btn-danger deleteEmpresaBtn"
                                        data-id="${row.id}" data-bs-toggle="tooltip" title="Eliminar">
                                            <i class="bi bi-trash-fill"></i></button>
                                        </button>
                                        <a data-bs-toggle="tooltip" title="Planta / instalación" href="{{ env('APP_URL') }}/planta/${row.id}" 
                                        class="btn action-btn"><i class="bi bi-buildings"></i></a>
                                        `;
                        },
                    },
                ],
            });
            $('#listadoEmpresaModal').modal('show');
        });

        $('.addEmpresa').on('click', function() {
            $('#formEmpresa')[0].reset();
            $('#idOrganizacionN').val($('#idOrganizacion').val());
            $('#listadoEmpresaModal').modal('hide');
            $('#createEmpresaModal').modal('show');
        });

        $('#formEmpresa').on('submit', function(e) {
            e.preventDefault();

            let id = $('#idEmpresa').val();

            let formData = new FormData(this);
            formData.append('_token', token); // Agregar el token CSRF

            let url = id ? `{{ env('APP_URL') }}/empresa/${id}` :
                '{{ env('APP_URL') }}/empresa';
            let method = id ? 'POST' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false, // No procesar los datos como una cadena de consulta
                contentType: false, // Dejar que el navegador determine el tipo de contenido
                success: function(response) {
                    Swal.fire({
                        title: 'Éxito',
                        text: 'Registro guardado con éxito',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#listadoEmpresaModal').modal('show');
                        $('#createEmpresaModal').modal('hide');
                        $('#tableResiduo').DataTable().ajax.reload();
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Hubo un problema al guardar el registro.';
                    if (xhr.status === 400) {
                        errorMessage = xhr.responseJSON.error;
                    }
                    Swal.fire({
                        title: 'Error',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        $(document).on('click', '.editEmpresaBtn', function(e) {
            let id = $(this).data('id');
            let idOrganizacion = $('#idOrganizacion').val();

            $.get(`{{ env('APP_URL') }}/empresa/${id}`, function(response) {
                $('#ruc_empresa').val(response.ruc);
                $('#razon_social_empresa').val(response.razon_social);
                $('#direccion_empresa').val(response.direccion);
                $('#telefono_empresa').val(response.telefono);
                $('#correo_empresa').val(response.correo);
                $('#condicion_empresa').val(response.condicion);
                $('#dni_empresa').val(response.dni);
                $('#nombres_empresa').val(response.nombre);

                $('#idOrganizacionN').val(idOrganizacion);
                $('#idEmpresa').val(id);
                $('#listadoEmpresaModal').modal('hide');
                $('#createEmpresaModal').modal('show');
            });
        });

        $(document).on('click', '.deleteEmpresaBtn', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: "Esta seguro",
                text: "¿Desea eliminar la Empresa?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ env('APP_URL') }}/empresa/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: token,
                        },
                        success: function(data) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "Empresa eliminado correctamente.",
                                icon: "success"
                            });
                            $('#tableResiduo').DataTable().ajax.reload();
                        }
                    });

                }
            });
        });
    </script>
@endpush
