@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Auxiliares – Residuos Sólidos</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">PELIGROSIDAD DE RESIDUOS</div>
                                <div class="card-tools" style="display: flex;">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <select name="filtro" id="filtro" class="form-control">
                                        <option value="CondicionUso">PELIGROSIDAD DE RESIDUOS</option>
                                        <option value="Contenedor">TIPO DE CONTENEDORES DE RESIDUOS</option>
                                        <option value="Material">TIPO DE MATERIAL DE CONTENEDORES</option>
                                        <option value="ElementoAcopio">INFRAESTRUCTURA DE PUNTOS DE ACOPIO</option>
                                        <option value="CondicionContenedor">CONDICIÓN DE LOS CONTENEDORES DE RESIDUOS
                                        </option>
                                        <option value="PeligrosidadResiduo">CARACTERÍSTICA DE RESIDUOS</option>
                                        <option value="ValoracionResiduo">CONDICIÓN DE RESIDUOS</option>
                                        <option value="EstadoResiduo">ESTADO DE RESIDUOS</option>
                                        <option value="Area">ÁREAS / LOCACIONES</option>
                                        <option value="AcondicionamientoPrevio">ACONDICIONAMIENTO PREVIO</option>
                                    </select>
                                    <button id="addBtn" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Nombre</th>
                                            <th class="emcabezado">Descripción</th>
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

    <div class="modal fade" id="createModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detalle</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm">
                    @csrf
                    <div class="modal-body">
                        <input type="text" id="filtroAdd" value="" hidden>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion</label>
                            <textarea class="form-control" id="descripcion" name="descripcion"></textarea>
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

    <div class="modal fade" id="updateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripcion</label>
                            <textarea class="form-control" id="descripcionU" name="descripcion"></textarea>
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let token = "{{ csrf_token() }}";

        $(document).ready(function() {
            // Establecer el valor inicial del filtro al cargar la página
            $('#filtroAdd').val($('#filtro').val());

            // También puedes establecer el título inicial si quieres
            var initialText = $('#filtro').find("option:selected").text();
            $('.card-title').html(initialText);
        });

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('auxiliares.getAll') }}',
                "data": function(d) {
                    d.filtro = $('#filtro').val(); // Añadir el estado seleccionado
                },
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "nombre"
                },
                {
                    "data": "descripcion",
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` <button type="button" class="btn action-btn btn-sm edit-btn" data-id='${row.id}'>
                            <i class="bi bi-pencil-square" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn action-btn btn-sm delete"
                            data-id='${row.id}'>
                            <i class="bi bi-trash3-fill" style="color: white;"></i>
                    </button>`;
                    },
                },
            ],

        });

        $('#filtro').change(function() {
            // Obtener el texto del option seleccionado
            var selectedText = $(this).find("option:selected").text();
            $('#filtroAdd').val($(this).val());
            // Actualizar el título de la tarjeta
            $('.card-title').html(selectedText);
            tabla.ajax.reload();
        });


        $(document).on('click', '#addBtn', function(e) {
            let filtro = $('#filtroAdd').val();
            $('#createModal').modal('show');
        });

        $('#createForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('auxiliares.store') }}',
                type: 'POST',
                data: {
                    _token: token,
                    filtro: $('#filtroAdd').val(),
                    nombre: $('#nombre').val(),
                    descripcion: $('#descripcion').val(),
                },
                success: function(response) {
                    $('#createModal').modal('hide');
                    tabla.ajax.reload();
                },
                error: function(error) {
                    console.log(error);
                    alert('Error al guardar el residuo');
                }
            });
        });

        $(document).on('click', '.edit-btn', function(e) {
            let id = $(this).data('id');
            let filtro = $('#filtro').val();
            $.post("{{ route('auxiliares.getOne') }}", {
                    _token: token,
                    id: id,
                    filtro: filtro
                },
                function(data, textStatus, jqXHR) {
                    $('#idModel').val(id);
                    $('#model').val(filtro);
                    $('#nombreU').val(data.nombre);
                    $('#descripcionU').val(data.descripcion);
                    $('#updateModal').modal('show');
                },
            );
        });

        $(document).on('click', '.delete', function(e) {
            let id = $(this).data('id');
            let filtro = $('#filtro').val();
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
                        url: '{{ route('auxiliares.delete') }}',
                        type: 'POST',
                        data: {
                            _token: token,
                            id: id,
                            filtro: filtro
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
                url: '{{ route('auxiliares.update') }}',
                type: 'POST',
                data: {
                    _token: token,
                    idModel: $('#idModel').val(),
                    model: $('#model').val(),
                    nombre: $('#nombreU').val(),
                    descripcion: $('#descripcionU').val(),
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
    </script>
@endsection
