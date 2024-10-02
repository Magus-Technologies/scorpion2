@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Controles</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de controles</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createModal">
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
                                            <th class="emcabezado">ID</th>
                                            <th class="emcabezado">Jerarquía</th>
                                            <th class="emcabezado">nombre</th>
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

    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detalle</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Jerarquia</label>
                            <select name="jerarquia" id="jerarquia" class="form-control">
                                <option value="ADMINISTRATIVOS">ADMINISTRATIVOS</option>
                                <option value="ELIMINACIÓN">ELIMINACIÓN</option>
                                <option value="EPPs">EPPs</option>
                                <option value="INGENIERIA">INGENIERIA</option>
                                <option value="SUSTITUCION">SUSTITUCION</option>
                            </select>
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
                        <input type="text" name="idModel" id="idModel" hidden>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombreU" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Jerarquia</label>
                            <select name="jerarquia" id="jerarquiaU" class="form-control">
                                <option value="ADMINISTRATIVOS">ADMINISTRATIVOS</option>
                                <option value="ELIMINACIÓN">ELIMINACIÓN</option>
                                <option value="EPPs">EPPs</option>
                                <option value="INGENIERIA">INGENIERIA</option>
                                <option value="SUSTITUCION">SUSTITUCION</option>
                            </select>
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

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('controles.getAll') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "jerarquia"
                },
                {
                    "data": "nombre",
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

        $('#createForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('controles.store') }}',
                type: 'POST',
                data: {
                    _token: token,
                    nombre: $('#nombre').val(),
                    jerarquia: $('#jerarquia').val(),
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
            $.post("{{ route('controles.getOne') }}", {
                    _token: token,
                    id: id
                },
                function(data, textStatus, jqXHR) {
                    $('#idModel').val(id);
                    $('#nombreU').val(data.nombre);
                    $('#jerarquiaU').val(data.jerarquia);
                    $('#descripcionU').val(data.descripcion);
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
                        url: '{{ route('controles.delete') }}',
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
                url: '{{ route('controles.update') }}',
                type: 'POST',
                data: {
                    _token: token,
                    idModel: $('#idModel').val(),
                    nombre: $('#nombreU').val(),
                    jerarquia: $('#jerarquiaU').val(),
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
