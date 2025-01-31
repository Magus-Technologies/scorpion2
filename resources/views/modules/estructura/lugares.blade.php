@extends('layout')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">LUGARES</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Registro de lugares</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                                        Agregar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">PLANTA / INSTALACIÓN</th>
                                            <th class="emcabezado">AREA</th>
                                            <th class="emcabezado">DESCRIPCIÓN</th>
                                            <th class="emcabezado">LUGAR</th>
                                            <th class="emcabezado">VISTA FOTOGRÁFICA</th>
                                            <th class="emcabezado">ACCIONES</th>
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

    <div class="modal fade" id="createModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Lugar</h1>
                    <!-- El título cambiará en el JS -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="idModel"> <!-- Campo oculto para el ID -->
                        <div class="mb-3">
                            <label for="planta" class="form-label">Planta / Instalación</label>
                            <select name="planta" id="planta" class="form-control">
                                <option value="">--Elegir--</option>
                                @foreach ($plantas as $planta)
                                    <option value="{{ $planta->denominacion_planta }}">{{ $planta->denominacion_planta }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="area" class="form-label">Área</label>
                            <select name="area" id="area" class="form-control">
                                <!-- Áreas dinámicas -->
                            </select>
                        </div>
                        <div class="row" style="padding: 0 6px">
                            <div class="mb-3 form-group col-md-4">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control" id="codigo" name="codigo" required>
                            </div>
                            <div class="mb-3 form-group col-md-8">
                                <label for="lugar" class="form-label">Descripción</label>
                                <input type="text" class="form-control" id="lugar" name="lugar" required>
                            </div>
                        </div>
                        <div class="row" style="padding: 0 6px">
                            <div class="mb-3 form-group col-md-4">
                                <label for="lat" class="form-label">Latitud</label>
                                <input type="text" class="form-control" id="lat" name="lat" required>
                            </div>
                            <div class="mb-3 form-group col-md-8">
                                <label for="lon" class="form-label">Longitud</label>
                                <input type="text" class="form-control" id="lon" name="lon" required>
                            </div>
                        </div>
                        <div class="mb-3" style="display: flex; flex-direction: column;">
                            <label for="vista" class="form-label">Subir fotografía</label>
                            <input type="file" class="form-control" id="vista" name="vista" accept="image/*">
                            <img id="preview" src="" alt="Vista previa"
                                style="margin-top: 10px; max-width: 100%; height: 300px; display: none; border: 1px solid #ccc; padding: 5px; border-radius: 8px; text-align: center;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('lugares.getAll') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "planta"
                },
                {
                    "data": "area",
                },
                {
                    "data": "codigo",
                },
                {
                    "data": "lugar",
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.vista) {
                            return `<a class="btn action-btn" href="{{ env('APP_URL') }}/storage/${row.vista}" target="_blank"><i class="bi bi-eye-fill"></i></a>`;
                        }
                        return ``;
                    },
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
                    </button>`;
                    },
                },
            ],

        });

        // Crear o editar
        $('#createForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this); // 'this' hace referencia al formulario completo

            // Obtener el token CSRF desde el meta tag
            var token = $('meta[name="csrf-token"]').attr('content');

            // Agregar el token CSRF al FormData si no lo está
            formData.append('_token', token);
            formData.append('idModel', $('#idModel').val());

            let url = $('#idModel').val() ? '{{ route('lugares.update') }}' : '{{ route('lugares.store') }}';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false, // Evita que jQuery intente establecer el contentType
                processData: false, // Evita que jQuery procese los datos
                success: function(response) {
                    $('#createModal').modal('hide');
                    tabla.ajax.reload();
                },
                error: function(error) {
                    console.log(error);
                    alert('Error al guardar el lugar');
                }
            });
        });

        // Editar
        $(document).on('click', '.edit-btn', function(e) {
            let id = $(this).data('id');
            $.post("{{ route('lugares.getOne') }}", {
                _token: token,
                id: id
            }, function(data, textStatus, jqXHR) {
                $('#idModel').val(id); // Establecer el ID en el formulario
                $('#nombre').val(data.nombre);
                $('#jerarquia').val(data.jerarquia);
                $('#descripcion').val(data.descripcion);
                $('#planta').val(data.planta); // Asignar planta
                $('#codigo').val(data.codigo);
                $('#lugar').val(data.lugar);
                $('#lat').val(data.lat);
                $('#lon').val(data.lon);

                // Mostrar la previsualización de la imagen
                const preview = $('#preview');
                if (data.vista) {
                    preview.attr('src',
                    `{{ env('APP_URL') }}/storage/${data.vista}`); // Asignar la URL de la imagen
                    preview.show(); // Mostrar la imagen
                } else {
                    preview.hide(); // Ocultar la imagen si no hay URL
                    preview.attr('src', ''); // Limpiar el src
                }

                // Obtener las áreas basadas en la planta
                $.post("{{ route('lugares.getAreas') }}", {
                        _token: token,
                        planta: data.planta
                    },
                    function(areas, textStatus, jqXHR) {
                        $('#area').html(''); // Limpiar las opciones
                        $('#area').append('<option value="">--Elegir--</option>');
                        areas.forEach(element => {
                            $('#area').append(
                                `<option value="${element.denominacion_area}">${element.denominacion_area}</option>`
                            );
                        });
                        // Seleccionar el área correcta después de agregar las opciones
                        $('#area').val(data.area);
                    }
                );

                $('#createModal .modal-title').text('Editar Lugar'); // Cambiar el título
                $('#createModal').modal('show');
            });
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
                        url: '{{ route('lugares.delete') }}',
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

        $('#planta').change(function() {
            let planta = $(this).val();
            $.post("{{ route('lugares.getAreas') }}", {
                    _token: token,
                    planta: planta
                },
                function(data, textStatus, jqXHR) {
                    $('#area').html('');
                    $('#area').append('<option value="">--Elegir--</option>');
                    data.forEach(element => {
                        $('#area').append(
                            `<option value="${element.denominacion_area}">${element.denominacion_area}</option>`
                        );
                    });
                },
            );
        });

        document.getElementById('vista').addEventListener('change', function(event) {
            const input = event.target;
            const preview = document.getElementById('preview');

            // Verificar si se seleccionó un archivo
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                // Cargar la imagen seleccionada
                reader.onload = function(e) {
                    preview.src = e.target.result; // Asignar la imagen al src del <img>
                    preview.style.display = 'block'; // Mostrar el <img>
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                // Si no hay archivo, esconder la vista previa
                preview.style.display = 'none';
                preview.src = '';
            }
        });
    </script>
@endsection
