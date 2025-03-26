@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PELIGROS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Peligros</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" id="agregarModal">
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
                                            <th class="emcabezado">Tipo</th>
                                            <th class="emcabezado">Nombre</th>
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
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Tipo</label>
                            <select name="tipo" id="tipo" class="form-control">
                                <option value="Seguridad">Seguridad</option>
                                <option value="Salud">Salud</option>
                                <option value="Medio Ambiente">Medio Ambiente</option>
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
                        <input type="text" name="idModel" id="idModel" hidden>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombreU" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Tipo</label>
                            <select name="tipo" id="tipoU" class="form-control">
                                <option value="Seguridad">Seguridad</option>
                                <option value="Salud">Salud</option>
                                <option value="Medio Ambiente">Medio Ambiente</option>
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

    <div class="modal fade" id="listadoResiduoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Peligros: <span id="nombrePeligro"></span></h5>
                    <div class="ms-auto">
                        <button data-bs-toggle="tooltip" title="Nuevo Residuo" class="btn btn-info addResiduoBtn"><i
                                class="bi bi-plus-circle"></i>Nuevo Riesgo/Control</button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table" id="tableResiduo">
                            <input type="text" value="" hidden id="idPeligro">
                            <thead>
                                <tr>
                                    <th scope="col" style="font-size: 10px">Riesgo</th>
                                    <th scope="col" style="font-size: 10px">Control de Eliminación</th>
                                    <th scope="col" style="font-size: 10px">Control de Sustitución</th>
                                    <th scope="col" style="font-size: 10px">Control de Ingeniería</th>
                                    <th scope="col" style="font-size: 10px">Control Administrativo</th>
                                    <th scope="col" style="font-size: 10px">Control de EPP</th>
                                    <th scope="col" style="font-size: 10px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Retornar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="riesgoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detalle</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="riesgoForm">
                    @csrf
                    <div class="modal-body">
                        <input type="text" name="idPeligroForm" id="idPeligroForm" hidden>
                        <input type="text" name="idPeligroControl" id="idPeligroControl" hidden>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Riesgo</label>
                            <select class="form-control" name="id_riesgo" id="id_riesgo">
                                <option value=""></option>
                                @foreach ($riesgos as $riesgo)
                                    <option value="{{ $riesgo->id }}">{{ $riesgo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Control de Eliminación</label>
                            <select class="form-control" name="id_control_eliminacion" id="id_control_eliminacion">
                                <option value=""></option>
                                @foreach ($eliminaciones as $eli)
                                    <option value="{{ $eli->id }}">{{ $eli->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Control de Sustitución</label>
                            <select class="form-control" name="id_control_sustitucion" id="id_control_sustitucion">
                                <option value=""></option>
                                @foreach ($sustituciones as $susti)
                                    <option value="{{ $susti->id }}">{{ $susti->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Control de ingeniería</label>
                            <select class="form-control" name="id_control_ingenieria" id="id_control_ingenieria">
                                <option value=""></option>
                                @foreach ($ingenierias as $inge)
                                    <option value="{{ $inge->id }}">{{ $inge->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Control Administrativo</label>
                            <select class="form-control" name="id_control_administrativo" id="id_control_administrativo">
                                <option value=""></option>
                                @foreach ($administrativos as $admin)
                                    <option value="{{ $admin->id }}">{{ $admin->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Control de EPP</label>
                            <select class="form-control" name="id_control_epp" id="id_control_epp">
                                <option value=""></option>
                                @foreach ($epps as $epp)
                                    <option value="{{ $epp->id }}">{{ $epp->nombre }}</option>
                                @endforeach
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

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('peligros.getAll') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            "columns": [{
                    "data": "tipo"
                },
                {
                    "data": "nombre",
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
                    <button type="button" class="btn action-btn btn-sm agregarRiesgo"
                            data-id='${row.id}' data-nombre='${row.nombre}' data-bs-toggle="tooltip" title="Agregar Riesgo">
                            <i class="bi bi-list-task"></i>
                    </button>
                    `;
                    },
                },
            ],

        });

        $('#agregarModal').click(function() {
            $('#createForm')[0].reset();
            $('#createModal').modal('show');
        })

        $('#createForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('peligros.store') }}',
                type: 'POST',
                data: {
                    _token: token,
                    nombre: $('#nombre').val(),
                    tipo: $('#tipo').val(),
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
            $.post("{{ route('peligros.getOne') }}", {
                    _token: token,
                    id: id
                },
                function(data, textStatus, jqXHR) {
                    $('#idModel').val(id);
                    $('#nombreU').val(data.nombre);
                    $('#tipoU').val(data.tipo);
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
                        url: '{{ route('peligros.delete') }}',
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
                url: '{{ route('peligros.update') }}',
                type: 'POST',
                data: {
                    _token: token,
                    idModel: $('#idModel').val(),
                    nombre: $('#nombreU').val(),
                    tipo: $('#tipoU').val(),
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

        $(document).on('click', '.agregarRiesgo', function(e) {
            let id = $(this).data('id');
            $('#idPeligro').val(id);
            $('#nombrePeligro').text($(this).data('nombre'));
            // Inicializar el DataTable si no está ya inicializado
            if ($.fn.DataTable.isDataTable('#tableResiduo')) {
                $('#tableResiduo').DataTable().destroy();
            }

            $('#tableResiduo').DataTable({
                responsive: false,
                "ajax": {
                    "type": "POST",
                    "url": '{{ route('peligros.getOneRiesgo') }}',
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
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.riesgo) {
                                return row.riesgo.nombre;
                            }
                            return '-';
                        },
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.control_eliminacion) {
                                return row.control_eliminacion.nombre;
                            }
                            return '-';
                        },
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.control_sustitucion) {
                                return row.control_sustitucion.nombre;
                            }
                            return '-';
                        },
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.control_ingenieria) {
                                return row.control_ingenieria.nombre;
                            }
                            return '-';
                        },
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.control_administrativo) {
                                return row.control_administrativo.nombre;
                            }
                            return '-';
                        },
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.control_epp) {
                                return row.control_epp.nombre;
                            }
                            return '-';
                        },
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            return `<button type="button" class="btn btn-icon btn-round btn-success editResiduoBtn" data-id="${row.id}" data-peligro="${row.id_peligro}"
                                         data-bs-toggle="tooltip" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                       <button type="button" class="btn btn-icon btn-round btn-danger deleteResiduoBtn"
                                        data-id="${row.id}"  data-bs-toggle="tooltip" title="Eliminar">
                                            <i class="bi bi-trash-fill"></i></button>
                                        </button>
                                       `;
                        },
                    },
                ],
            });
            $('#listadoResiduoModal').modal('show');
        });

        $('.addResiduoBtn').on('click', function() {
            $('#riesgoForm')[0].reset();
            $('#idPeligroForm').val($('#idPeligro').val());
            $('#listadoResiduoModal').modal('hide');
            $('#riesgoModal').modal('show');
        });

        $('#riesgoForm').on('submit', function(e) {
            e.preventDefault();
            let id = $('#idPeligroControl').val();
            let url = id ? `{{ env('APP_URL') }}/peligros/control/${id}` :
                '{{ env('APP_URL') }}/peligros/control';
            let type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: {
                    id_peligro: $('#idPeligroForm').val(),
                    id_riesgo: $('#id_riesgo').val(),
                    id_control_eliminacion: $('#id_control_eliminacion').val(),
                    id_control_sustitucion: $('#id_control_sustitucion').val(),
                    id_control_ingenieria: $('#id_control_ingenieria').val(),
                    id_control_administrativo: $('#id_control_administrativo').val(),
                    id_control_epp: $('#id_control_epp').val(),
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    Swal.fire({
                        icon: "success",
                        title: "Info",
                        text: "Se guardo correctamente",
                    });
                    $('#tableResiduo').DataTable().ajax.reload();
                    // listado.ajax.reload();
                    $('#riesgoModal').modal('hide');
                    $('#listadoResiduoModal').modal('show');
                }
            });
        });

        // Edit Residuo
        $(document).on('click', '.editResiduoBtn', function(e) {
            let id = $(this).data('id');
            let idPeligro = $(this).data('peligro');
            $.get(`{{ env('APP_URL') }}/detalle-control-peligro/${id}`, function(response) {
                $('#idPeligroForm').val(idPeligro);
                $('#idPeligroControl').val(id);
                $('#id_riesgo').val(response.id_riesgo);
                $('#id_control_eliminacion').val(response.id_control_eliminacion);
                $('#id_control_sustitucion').val(response.id_control_sustitucion);
                $('#id_control_ingenieria').val(response.id_control_ingenieria);
                $('#id_control_administrativo').val(response.id_control_administrativo);
                $('#id_control_epp').val(response.id_control_epp);
                $('#riesgoModal').modal('show');
                $('#listadoResiduoModal').modal('hide');
            });
        });

        $(document).on('click', '.deleteResiduoBtn', function(e) {
            let id = $(this).data('id');
            let idAcopio = $(this).data('idacopio');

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
                        url: `{{ env('APP_URL') }}/detalle-control-peligro/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: token,
                            id: id,
                            idAcopio: idAcopio,
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "registro eliminado correctamente.",
                                icon: "success"
                            });
                            $('#tableResiduo').DataTable().ajax.reload();
                        }
                    });
                }
            });

        });

        $(document).ready(function() {
            $('#riesgoModal').on('hidden.bs.modal', function() {
                $('#listadoResiduoModal').modal('show');
            });
        });
    </script>
@endsection
