@extends('layout')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Tipos de Residuos</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">TIPO DE RESIDUOS</div>
                            <div class="card-tools" style="display: flex;">
                                <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                    Retornar
                                </a>
                                <button id="addBtn" class="btn btn-primary" style="margin-left: 5px;">Agregar</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table" id="table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Color</th>
                                        <th>¿Reaprovechable?</th>
                                        <th>¿Peligroso?</th>
                                        <th>Estado</th>
                                        <th>Descripción</th>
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

{{-- Modal Crear --}}
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Tipo de Residuo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="color" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="color" name="color" value="#000000">
                    </div>
                    <div class="mb-3">
                        <label for="es_reaprovechable" class="form-label">¿Es Reaprovechable?</label>
                        <select class="form-control" id="es_reaprovechable" name="es_reaprovechable" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="es_peligroso" class="form-label">¿Es Peligroso?</label>
                        <select class="form-control" id="es_peligroso" name="es_peligroso" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-control" id="estado" name="estado" required>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion"></textarea>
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

{{-- Modal Editar --}}
<div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Tipo de Residuo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateForm">
                @csrf
                <input type="hidden" id="idModel" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombreU" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombreU" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="colorU" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="colorU" name="color" value="#000000">
                    </div>
                    <div class="mb-3">
                        <label for="es_reaprovechableU" class="form-label">¿Es Reaprovechable?</label>
                        <select class="form-control" id="es_reaprovechableU" name="es_reaprovechable" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="es_peligrosoU" class="form-label">¿Es Peligroso?</label>
                        <select class="form-control" id="es_peligrosoU" name="es_peligroso" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="estadoU" class="form-label">Estado</label>
                        <select class="form-control" id="estadoU" name="estado" required>
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcionU" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcionU" name="descripcion"></textarea>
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

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let token = "{{ csrf_token() }}";
    var tabla = $('#table').DataTable({
        responsive: false,
        "ajax": {
            "url": '{{ route('tipos_residuos.getAll') }}',
            "dataSrc": ""
        },
        "order": [
            [0, "asc"]
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "columns": [
            { "data": "nombre" },
            { 
                "data": "color",
                "render": function(data, type, row) {
                    return `<span style="background:${data};color:transparent;padding:2px 10px;border-radius:3px;">----</span> <small>${data}</small>`;
                }
            },
            { 
                "data": "es_reaprovechable",
                "render": function(data) { return data==1 ? 'Sí' : 'No'; }
            },
            { 
                "data": "es_peligroso",
                "render": function(data) { return data==1 ? 'Sí' : 'No'; }
            },
            { 
                "data": "estado",
                "render": function(data) { return data==1 ? 'Activo' : 'Inactivo'; }
            },
            { "data": "descripcion" },
            {
                "data": null,
                "render": function(data, type, row) {
                    return `<button type="button" class="btn action-btn btn-sm  edit-btn" data-id="${row.id}"><i class="bi bi-pencil-square"></i></button>
                            <button type="button" class="btn action-btn btn-sm delete-btn" data-id="${row.id}"><i class="bi bi-trash3-fill"></i></button>`;
                }
            },
        ],
    });

    $('#addBtn').click(function() {
        $('#createForm')[0].reset();
        $('#createModal').modal('show');
    });

    $('#createForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route('tipos_residuos.store') }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#createModal').modal('hide');
                tabla.ajax.reload();
            },
            error: function(error) {
                alert('Error al guardar el registro');
            }
        });
    });

    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        $.post("{{ route('tipos_residuos.getOne') }}", {_token:token, id:id}, function(data){
            $('#idModel').val(data.id);
            $('#nombreU').val(data.nombre);
            $('#colorU').val(data.color);
            $('#es_reaprovechableU').val(data.es_reaprovechable);
            $('#es_peligrosoU').val(data.es_peligroso);
            $('#estadoU').val(data.estado);
            $('#descripcionU').val(data.descripcion);
            $('#updateModal').modal('show');
        });
    });

    $('#updateForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route('tipos_residuos.update') }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#updateModal').modal('hide');
                tabla.ajax.reload();
            },
            error: function(error) {
                alert('Error al actualizar el registro');
            }
        });
    });

    $(document).on('click', '.delete-btn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: "¿Está seguro?",
            text: "¿Desea eliminar el registro?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Eliminar",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("{{ route('tipos_residuos.delete') }}", {_token:token, id:id}, function(response){
                    Swal.fire("Eliminado!", "Registro eliminado correctamente.", "success");
                    tabla.ajax.reload();
                });
            }
        });
    });
</script>
@endsection