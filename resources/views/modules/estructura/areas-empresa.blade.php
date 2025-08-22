@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">ÁREA</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Área</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ env('APP_URL') }}/planta/{{ $idPlanta }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createAreaModal" id="addAreaBtn">
                                        Agregar Área
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Denominación del área</th>
                                            <th class="emcabezado">Tipo de área</th>
                                            <th class="emcabezado">Nº Colaboradores</th>
                                            <th class="emcabezado">Datos del Responsable</th>
                                            <th class="emcabezado">Cargo</th>
                                            <th class="emcabezado">Correo electrónico</th>
                                            <th class="emcabezado">Teléfono</th>
                                            <th class="emcabezado">Acciones</th>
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

    <div class="modal fade" id="createAreaModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createAreaModalLabel">Crear Área</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formArea" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="text" id="id_planta" name="id_planta" value="{{ $id }}" hidden>
                        <input type="text" id="id_area" name="id_area" hidden>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="profesion">Denominación del área</label>
                                <input type="text" class="form-control" id="denominacion_area" name="denominacion_area">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="colegiatura_registro">Tipo de área</label>
                                <select class="form-control" id="tipo_area" name="tipo_area">
                                    <option value="OPERATIVA">OPERATIVA</option>
                                    <option value="ADMINSTRATIVA">ADMINSTRATIVA</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="numero_colaboradores">Número de colaboradores</label>
                                <input type="number" class="form-control" id="numero_colaboradores" name="numero_colaboradores" min="0">
                            </div>
                            <hr>
                            <div class="row">
                                <h5>Rersponsable del Área
                                </h5>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">DNI / C.E.</label>
                                <div class="input-group">
                                    <input type="text" class="form-control documento" id="dni_area" name="dni_area"
                                        required>
                                    <button class="btn btn-primary mt-2y search-btn" type="button" id="search-btn"
                                        data-tipo="dni" data-razon="responsable_area" data-dirreccion="">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="anios_cargo">Datos del Responsable</label>
                                <input type="text" class="form-control" id="responsable_area" name="responsable_area">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="anios_cargo">Cargo</label>
                                <input type="text" class="form-control" id="cargo_area" name="cargo_area">
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Correo electrónico</label>
                                <input type="text" class="form-control" id="correo_area" name="correo_area" required>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono_area" name="telefono_area"
                                    required>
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


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let token = "{{ csrf_token() }}";
        let idEmpresa = "{{ $id }}";

        // Función para limpiar el formulario
        function limpiarFormulario() {
            $('#formArea')[0].reset(); // Resetear todos los campos del formulario
            $('#id_area').val(''); // Limpiar el ID de área
            $('#createAreaModalLabel').text('Crear Área'); // Cambiar el título del modal
            
            // Limpiar específicamente cada campo para asegurar que estén vacíos
            $('#denominacion_area').val('');
            $('#tipo_area').val('OPERATIVA'); // Valor por defecto
            $('#numero_colaboradores').val('');
            $('#dni_area').val('');
            $('#responsable_area').val('');
            $('#cargo_area').val('');
            $('#correo_area').val('');
            $('#telefono_area').val('');
        }

        // Event listener para cuando se abre el modal para crear
        $('#addAreaBtn').on('click', function() {
            limpiarFormulario();
        });

        // Event listener para cuando se cierra el modal
        $('#createAreaModal').on('hidden.bs.modal', function () {
            limpiarFormulario();
        });

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('areaEmpresa.getAll') }}',
                'type': 'POST',
                "data": {
                    id: idEmpresa,
                    _token: token
                },
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "language": {
                "url": "{{ asset('/js/Spanish.json') }}"
            },
            "columns": [{
                    "data": "denominacion_area"
                },
                {
                    "data": "tipo_area"
                },
                {
                    "data": "numero_colaboradores"
                },
                {
                    "data": "responsable_area"
                },
                {
                    "data": "cargo_area"
                },
                {
                    "data": "correo_area"
                },
                {
                    "data": "telefono_area"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` 
                            <button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Editar">
                                <i class="bi bi-pencil-square" style="color: white;"></i>
                            </button>
                            <button type="button" class="btn action-btn btn-sm delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                <i class="bi bi-trash3-fill" style="color: white;"></i>
                            </button>
                            
                        `;
                    },
                },
            ],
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

        $('#formArea').on('submit', function(e) {
            e.preventDefault();

            let id = $('#id_area').val();

            let formData = new FormData(this);
            formData.append('_token', token); // Agregar el token CSRF

            let url = id ? `{{ env('APP_URL') }}/area/empresa/${id}` :
                '{{ env('APP_URL') }}/area/empresa';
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
                        $('#createAreaModal').modal('hide');
                        limpiarFormulario(); // Limpiar formulario después de guardar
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
                url: '{{ route('areaEmpresa.show') }}',
                method: 'POST',
                data: {
                    _token: token,
                    id: id
                },
                success: function(data) {
                    // Limpiar formulario primero
                    limpiarFormulario();
                    
                    // Cambiar título del modal para edición
                    $('#createAreaModalLabel').text('Editar Área');
                    
                    // Llenar los datos
                    $('#id_area').val(id);
                    $.each(data, function(i, v) {
                        $('#' + i).val(v);
                    });
                    $('#createAreaModal').modal('show');
                }
            });
        });


        $(document).on('click', '.delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: "Esta seguro",
                text: "¿Desea eliminar la Area?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ env('APP_URL') }}/area/empresa/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: token,
                        },
                        success: function(data) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "Area eliminado correctamente.",
                                icon: "success"
                            });
                            tabla.ajax.reload();
                        }
                    });

                }
            });
        });
    </script>
@endsection
