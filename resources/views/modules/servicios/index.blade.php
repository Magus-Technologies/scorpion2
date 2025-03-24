@extends('layout')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">ACTIVIDADES/SERVICIOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de actividades/servicios</div>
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
                                            <th class="emcabezado">PROCESO</th>
                                            <th class="emcabezado">SUB PROCESO</th>
                                            <th class="emcabezado">ACTIVIDAD / SERVICIO</th>
                                            <th class="emcabezado">TIPO</th>
                                            <th class="emcabezado">FRECUENCIA</th>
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Crear SubProceso</h1>
                    <!-- El título cambiará en el JS -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="idModel"> <!-- Campo oculto para el ID -->
                        <div class="mb-3">
                            <label for="codigo" class="form-label">Proceso</label>
                            <select class="form-control" id="proceso" name="proceso">
                                <option value="">--Elegir--</option>
                                @foreach ($procesos as $proceso)
                                    <option value="{{ $proceso->nombre }}">{{ $proceso->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="codigo" class="form-label">SubProceso</label>
                            <select class="form-control" id="subproceso" name="subproceso">
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="codigo" class="form-label">Actividad / Servicio</label>
                            <input type="text" class="form-control" id="actividad" name="actividad">
                        </div>
                        <div class="mb-3">
                            <label for="codigo" class="form-label">Tipo</label>
                            <select class="form-control" id="tipo" name="tipo">
                                <option value="OPERATIVO">OPERATIVO</option>
                                <option value="ADMINISTRATIVO">ADMINISTRATIVO</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="codigo" class="form-label">Frecuencia</label>
                            <select class="form-control" id="frecuencia" name="frecuencia">
                                <option value="RUTINARIA">RUTINARIA</option>
                                <option value="NO RUTINARIA">NO RUTINARIA</option>
                            </select>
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
                "url": '{{ route('servicioactividad.getAll') }}',
                "type": "GET",
                "dataSrc": "",
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "proceso"
                },
                {
                    "data": "subproceso"
                },
                {
                    "data": "actividad"
                },
                {
                    "data": "tipo"
                },
                {
                    "data": "frecuencia"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` <button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Editar">
                            <i class="bi bi-pencil-square" style="color: white;"></i>
                            </button>
                            <button type="button" class="btn action-btn btn-sm delete"
                                    data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                                    <i class="bi bi-trash3-fill" style="color: white;"></i>
                            </button>
                            `;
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
            if ($('#idModel').val()) {
                formData.append('id', $('#idModel').val());
            }

            let url = $('#idModel').val() ? '{{ route('servicioactividad.update') }}' :
                '{{ route('servicioactividad.store') }}';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false, // Evita que jQuery intente establecer el contentType
                processData: false, // Evita que jQuery procese los datos
                success: function(response) {
                    $('#createModal').modal('hide');
                    tabla.ajax.reload();
                    $('#createForm')[0].reset();
                    $('#idModel').val('');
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
            $.post("{{ route('servicioactividad.getOne') }}", {
                _token: token,
                id: id
            }, function(data, textStatus, jqXHR) {
                $('#idModel').val(id); // Establecer el ID en el formulario
                $('#actividad').val(data.actividad);
                $('#proceso').val(data.proceso);
                $('#tipo').val(data.tipo);
                $('#frecuencia').val(data.frecuencia);

                $.post("{{ route('servicioactividad.getSubprocesos') }}", {
                        _token: token,
                        proceso: data.proceso
                    },
                    function(subprocesos, textStatus, jqXHR) {
                        $('#subproceso').html('');
                        $('#subproceso').append('<option value="">--Elegir--</option>');
                        subprocesos.forEach(element => {
                            $('#subproceso').append(
                                `<option value="${element.nombre}">${element.nombre}</option>`
                            );
                        });

                        // Selecciona el subproceso después de que las opciones se hayan cargado
                        if (data.subproceso) {
                            $('#subproceso').val(data.subproceso);
                        } else {
                            console.warn('El valor de subproceso no coincide con las opciones.');
                        }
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
                        url: '{{ route('servicioactividad.delete') }}',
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

        $('#proceso').change(function() {
            let proceso = $(this).val();
            $.post("{{ route('servicioactividad.getSubprocesos') }}", {
                    _token: token,
                    proceso: proceso
                },
                function(data, textStatus, jqXHR) {
                    $('#subproceso').html('');
                    $('#subproceso').append('<option value="">--Elegir--</option>');
                    data.forEach(element => {
                        $('#subproceso').append(
                            `<option value="${element.nombre}">${element.nombre}</option>`
                        );
                    });
                },
            );
        });
    </script>
@endsection
