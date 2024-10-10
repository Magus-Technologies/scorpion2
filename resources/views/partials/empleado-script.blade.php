@push('empleado-script')
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('empleados.show') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "dni"
                },
                {
                    "data": "nombre_completo"
                },
                {
                    "data": "empresa",
                },
                {
                    "data": "sede",
                },
                {
                    "data": "cargo"
                },
                {
                    "data": "status"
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
                            <a type="button" class="btn action-btn"
                                    href='{{ route('boleta.generate') }}' target="_blank" data-bs-toggle="tooltip" title="Imprimir Ficha de Personal">
                                   <i class="bi bi-file-fill"></i>
                            </a>
                            <button type="button" class="btn action-btn generate-qr" data-id='${row.id}' data-bs-toggle="tooltip" title="Generar Qr">
                                <i class="bi bi-qr-code"></i> 
                            </button>
                            `;
                    },
                },
            ],

        });

        $('#search-btn').on('click', function() {
            var dni = $('#dni').val();
            if (!dni) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo Vacío',
                    text: 'Por favor, ingrese el DNI.'
                });
                return;
            }

            // Mostrar mensaje de carga con temporizador
            Swal.fire({
                title: 'Buscando...',
                html: 'Por favor, espere <b></b>.',
                timer: 5000, // Tiempo máximo para la solicitud en milisegundos
                timerProgressBar: true,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                    const timer = Swal.getPopup().querySelector("b");
                    timerInterval = setInterval(() => {
                        timer.textContent =
                            `${Math.round(Swal.getTimerLeft() / 1000)} segundos`;
                    }, 100);
                },
                willClose: () => {
                    clearInterval(timerInterval);
                }
            }).then((result) => {
                if (result.dismiss === Swal.DismissReason.timer) {
                    console.log("La alerta se cerró por el temporizador.");
                }
            });

            $.ajax({
                url: '{{ route('apidocumento.dni') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    documento: dni
                },
                success: function(response) {
                    Swal.close(); // Cerrar la alerta de carga
                    console.log(response)
                    let datos;
                    if (response.success) {
                        datos = response.nombre ? `${response.nombre}` :
                            `${response.nombres} ${response.apellidoPaterno} ${response.apellidoMaterno}`
                        $('#nombre_completo').val(datos);
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Datos no encontrados',
                            text: 'No se encontraron datos para el DNI proporcionado.'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close(); // Cerrar la alerta de carga
                    console.error('Error:', xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al buscar el DNI.'
                    });
                }
            });
        });

        $('#fecha_nacimiento').on('input', function() {
            var fecha_nacimineto = $('#fecha_nacimiento').val();
            fecha_nacimineto = new Date(fecha_nacimineto)
            var edad = calcularEdad(fecha_nacimineto);
            $('#edad').val(edad);
        });
        $(document).ready(function() {
            $('#departamento').change(function() {
                let dep = $(this).val();
                $.post("{{ route('provincia.get') }}", {
                        _token: token,
                        dep: dep
                    },
                    function(data, textStatus, jqXHR) {
                        let opt = '';

                        $.each(data, function(i, v) {
                            opt += `<option value="${v.pro_id}">${v.pro_nombre}</option>`;
                        });
                        $('#provincia').html(opt);
                    },
                );
            });

            $('#provincia').change(function() {
                let prov = $(this).val();
                $.post("{{ route('distrito.get') }}", {
                        _token: token,
                        prov: prov
                    },
                    function(data, textStatus, jqXHR) {
                        let opt = '';

                        $.each(data, function(i, v) {
                            opt += `<option value="${v.dis_id}">${v.dis_nombre}</option>`;
                        });
                        $('#distrito').html(opt);
                    },
                );
            });
        });

        $(document).on('click', '.edit-btn', function() {
            var empleadoId = $(this).data('id');

            // Realiza una petición AJAX para obtener los datos del empleado
            $.ajax({
                url: '{{ env('APP_URL') }}/empleados/' + empleadoId + '/edit',
                method: 'GET',
                success: function(data) {
                    // Llena el formulario con los datos obtenidos
                    $.each(data, function(i, v) {
                        if (i !== 'image' && i !==
                            'pdf_document') {
                            $('#edt-' + i).val(v)
                        }
                    });

                    if (data.image) {
                        $('#edt-image_preview').attr('src', '{{ env('APP_URL') }}/storage/' + data
                            .image).show();
                    } else {
                        $('#edt-image_preview').hide(); // Oculta la imagen si no existe
                    }

                    // Mostrar el botón para ver el PDF si existe
                    if (data.pdf_document) {
                        $('#pdf_document_view').html(
                            `<a href="{{ env('APP_URL') }}/storage/${data.pdf_document}" target="_blank" class="btn btn-info">Ver PDF</a>`
                        );
                    } else {
                        $('#pdf_document_view').html(''); // Elimina el botón si no hay PDF
                    }

                    // Manejar la selección de departamento, provincia y distrito
                    $('#edt-departamento').val(data.departamento).trigger('change');

                    $.get("{{ route('cotizacion.getPlanta') }}", {
                            nombre: data.empresa
                        },
                        function(data, textStatus, jqXHR) {
                            let opt = '';
                            $.each(data, function(i, v) {
                                opt +=
                                    `<option value="${v.denominacion_planta}">${v.denominacion_planta}</option>`;
                            });
                            $('#edt-sede').html(opt);
                        },
                    );
                    $('#edt-sede').val(data.sede).trigger('change');
                    // Esperar a que las opciones de provincia se carguen antes de seleccionar la provincia
                    $.post("{{ route('provincia.get') }}", {
                            _token: token,
                            dep: data.departamento
                        },
                        function(provincias) {
                            let options = '';
                            $.each(provincias, function(i, v) {
                                options +=
                                    `<option value="${v.pro_id}">${v.pro_nombre}</option>`;
                            });
                            $('#edt-provincia').html(options).val(data.provincia);
                        }
                    );

                    // Esperar a que las opciones de distrito se carguen antes de seleccionar el distrito
                    $.post("{{ route('distrito.get') }}", {
                            _token: token,
                            prov: data.provincia
                        },
                        function(distritos) {
                            let options = '';
                            $.each(distritos, function(i, v) {
                                options +=
                                    `<option value="${v.dis_id}">${v.dis_nombre}</option>`;
                            });
                            $('#edt-distrito').html(options).val(data.distrito);
                        }
                    );

                    // $('#edt-referencia').val(data.referencia);
                    // $('#edt-ubicacion_google_maps').val(data.ubicacion_google_maps);
                    // $('#edt-correo').val(data.correo);
                    // $('#edt-contacto_emergencia').val(data.contacto_emergencia);
                    // $('#edt-contacto_parentesco').val(data.contacto_parentesco);
                    // $('#edt-parentesco').val(data.parentesco);

                    // Abre el modal
                    $('#editEmpleadoModal').modal('show');
                }
            });
        });

        $('#edt-provincia').change(function() {
            let prov = $(this).val();
            $.post("{{ route('distrito.get') }}", {
                    _token: token,
                    prov: prov
                },
                function(data, textStatus, jqXHR) {
                    let opt = '';

                    $.each(data, function(i, v) {
                        opt += `<option value="${v.dis_id}">${v.dis_nombre}</option>`;
                    });
                    $('#edt-distrito').html(opt);
                },
            );
        });

        $('#edt-departamento').change(function() {
            let dep = $(this).val();
            $.post("{{ route('provincia.get') }}", {
                    _token: token,
                    dep: dep
                },
                function(data, textStatus, jqXHR) {
                    let opt = '';

                    $.each(data, function(i, v) {
                        opt += `<option value="${v.pro_id}">${v.pro_nombre}</option>`;
                    });
                    $('#provincia').html(opt);
                },
            );
        });

        $(document).on('click', '.delete', function() {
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
                        url: '{{ route('empleado.delete') }}',
                        type: 'post',
                        data: {
                            _token: token,
                            id: id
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

        function calcularEdad(fechaNacimiento) {
            if (fechaNacimiento) {
                var nacimiento = new Date(fechaNacimiento);
                var hoy = new Date();

                var edad = hoy.getFullYear() - nacimiento.getFullYear();
                var mes = hoy.getMonth() - nacimiento.getMonth();

                if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
                    edad--;
                }
            }
            return edad;
        }

        function edtpreviewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('edt-image_preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image_preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        $(document).on('click', '.generate-qr', function() {
            var id = $(this).data('id');

            // Establecer la URL del QR generado desde Laravel
            $('#qr-code').attr('src', '{{ env('APP_URL') }}/generate-qr/' + id);
            $('#qr-modal').modal('show');
        });

        $(document).on('click', '.addTipoRegistro', function(e) {
            $('#modelo').val($(this).data('id'));
            $('#select').val($(this).data('tipo'));
            $('#createEmpleadoModal').modal('hide');
            $('#addTipoModal').modal('show');
        })

        $('#addTipoModal').on('hidden.bs.modal', function() {
            $('#createEmpleadoModal').modal('show');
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
                        $('#createEmpleadoModal').modal('show');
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

        $('#empresa').change(function() {
            let selectedOption = $(this).find('option:selected');
            let dataId = selectedOption.data('id');
            $.get("{{ route('cotizacion.getPlanta') }}", {
                    id: dataId
                },
                function(data, textStatus, jqXHR) {
                    let opt = '';
                    $.each(data, function(i, v) {
                        opt +=
                            `<option value="${v.denominacion_planta}">${v.denominacion_planta}</option>`;
                    });
                    $('#sede').html(opt);
                },
            );
        });

        $('#edt-empresa').change(function() {
            let selectedOption = $(this).find('option:selected');
            let dataId = selectedOption.data('id');
            $.get("{{ route('cotizacion.getPlanta') }}", {
                    id: dataId
                },
                function(data, textStatus, jqXHR) {
                    let opt = '';
                    $.each(data, function(i, v) {
                        opt +=
                            `<option value="${v.denominacion_planta}">${v.denominacion_planta}</option>`;
                    });
                    $('#edt-sede').html(opt);
                },
            );
        });
    </script>
@endpush
