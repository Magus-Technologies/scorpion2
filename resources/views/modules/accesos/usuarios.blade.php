@extends('layout')

@section('content')
    <style>
        #cod_sap_results {
            max-height: 200px;
            overflow-y: auto;
            position: absolute;
            z-index: 1000;
            width: 100%;
        }
    </style>
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">USUARIOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de usuario</div>
                                <div class="card-tools">
                                    <button id="agregar" class="btn btn-primary"><i class="bi bi-plus-circle-fill"></i>
                                        Agregar</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Planta/Instalación</label>
                                        <select class="form-control" name="sede" id="sede">
                                            <option value="">Todos</option>
                                            @foreach ($sedes as $sede)
                                                <option value="{{ $sede->id }}">{{ $sede->denominacion_planta }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="estado">Perfil</label>
                                        <select class="form-control" name="rol" id="rol">
                                            <option value="">Todos</option>
                                            @foreach ($roles as $rol)
                                                <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">#</th>
                                            <th class="emcabezado">Usuario</th>
                                            <th class="emcabezado">Nombre</th>
                                            <th class="emcabezado">Perfil</th>
                                            <th class="emcabezado">Email</th>
                                            <th class="emcabezado">Telefono</th>
                                            <th class="emcabezado">Unidad</th>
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

    <div class="modal fade" id="inventarioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="inventarioModalLabel">Agregar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="inventarioForm">
                        <input type="text" id="id_almacen" name="id_almacen" hidden>
                        <div class="row">
                            <input type="hidden" id="id_empleado" name="id_empleado">
                            <div class="form-group col-md-3">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                                <ul id="cod_sap_results" class="list-group"></ul>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="correo" name="correo" required readonly>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="telefono_1">Teléfono</label>
                                <input type="text" class="form-control" id="celular" name="celular" required readonly>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="usuario">Usuario</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="clave">Clave</label>
                                <input type="password" class="form-control" id="clave" name="clave">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="rol">Rol</label>
                                <select class="form-control" id="rol" name="rol" required>
                                    @foreach ($roles as $rol)
                                        <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="sede">Sede</label>
                                <select class="form-control" id="planta" name="planta_disabled" disabled>
                                    @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}">{{ $sede->denominacion_planta }}</option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="planta" value="{{ $sedes->first()->id }}">
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="py-2 col-12 mb-3" style="padding-left: 12px;">
                                <h5 class="text-primary">Seleccionar Módulos</h5>
                                <p class="text-muted">Elige los módulos que deseas activar para esta usuario.</p>
                            </div>
                            @foreach ($modulosUser as $modulo)
                                <div class="col-md-4 mb-3">
                                    <div class="form-check p-3">
                                        <input class="form-check-input module-checkbox" type="checkbox" name="modulos[]"
                                            value="{{ $modulo->id }}" id="modulo{{ $modulo->id }}">
                                        <label class="form-check-label" for="modulo{{ $modulo->id }}">
                                            {{ $modulo->nombre }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
    <script>
        let token = "{{ csrf_token() }}";
        let csrfToken = '{{ csrf_token() }}';

        let tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('usuarios.getAll') }}',
                "data": function(d) {
                    d.planta = $('#sede').val();
                    d.id_rol = $('#rol').val();
                },
                "dataSrc": ""
            },
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "usuario"
                },
                {
                    "data": "nombre"
                },
                {
                    "data": "rol.nombre"
                },
                {
                    "data": "correo"
                },
                {
                    "data": "celular"
                },
                {
                    "data": "planta.denominacion_planta"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return `<button type="button" class="btn action-btn editIngresoBtn" data-id="${row.id}"
                                 data-bs-toggle="tooltip" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn action-btn deleteIngresoBtn"
                                data-id="${row.id}"  data-bs-toggle="tooltip" title="Eliminar">
                                    <i class="bi bi-trash-fill"></i></button>
                                </button>
                               `;
                    },
                },
            ],
        });

        $('#sede, #rol').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambian los selectores
        });

        $(document).ready(function() {
            $('#agregar').click(function() {
                $('#inventarioForm')[0].reset();
                $('#inventarioModal').modal('show');
            });

            // Save Punto Acopio
            $('#inventarioForm').on('submit', function(e) {
                e.preventDefault();
                let modulosData = [];

                $('.module-checkbox').each(function() {
                    let moduloId = $(this).val();
                    let estado = $(this).is(':checked') ? 1 : 0;
                    modulosData.push({
                        id: moduloId,
                        estado: estado
                    });
                });

                let tieneAlMenosUnoActivo = modulosData.some(function(modulo) {
                    return modulo.estado === 1;
                });

                if (!tieneAlMenosUnoActivo) {
                    Swal.fire({
                        title: "Info",
                        text: "Necesita asignar al menos un módulo.",
                        icon: "info"
                    });
                    return; // Detén el flujo si no se cumple la condición
                }

                // Crear el FormData del formulario
                let formData = new FormData(this);
                formData.append('_token', csrfToken);
                formData.append('modulosData', JSON.stringify(modulosData));

                // Obtener el ID para determinar si es crear o actualizar
                let id = $('#id_almacen').val();
                let url = id ? `{{ env('APP_URL') }}/usuarios/${id}` :
                    '{{ env('APP_URL') }}/usuarios';
                let type = id ? 'POST' : 'POST';

                $.ajax({
                    url: url,
                    type: type,
                    data: formData,
                    processData: false, // No procesar los datos como una cadena de consulta
                    contentType: false, // Dejar que el navegador determine el tipo de contenido
                    success: function(response) {
                        Swal.fire({
                            title: 'Éxito',
                            text: 'Los datos se guardaron correctamente.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            $('#inventarioModal').modal('hide');
                            tabla.ajax.reload(); // Recargar la página
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Ocurrió un error al guardar los datos.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                });
            });

            // Edit 
            $(document).on('click', '.editIngresoBtn', function(e) {
                let id = $(this).data('id');
                $.get(`{{ env('APP_URL') }}/usuarios/${id}`, function(data) {
                    $('#id_almacen').val(id);
                    // Asignar valores a los campos, excluyendo el campo de imagen y manejando los checkbox
                    $.each(data.usuario, function(i, v) {
                        let $element = $('#' + i);
                        if (i == 'clave') {
                            $element.val('');
                        } else {
                            $element.val(v);
                        }
                    });
                    console.log(data.modulos);

                    $.each(data.modulos, function(i, v) {
                        if (v.estado === 1) {
                            $(`#modulo${v.id_modulo}`).prop('checked',
                                true); // Marca el checkbox
                        } else {
                            $('#modulo' + v.id_modulo).prop('checked',
                                false); // Desmarca el checkbox
                        }
                    });

                    $('#inventarioModal').modal('show');
                });
            });

            // Delete Punto Acopio
            $(document).on('click', '.deleteIngresoBtn', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/usuarios/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token,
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
        });

        $('#nombre').on('input', function() {
            var query = $(this).val();

            if (query.length > 2) {
                $.ajax({
                    url: '{{ env('APP_URL') }}/buscar-empleado',
                    method: 'GET',
                    data: {
                        query: query
                    },
                    success: function(response) {
                        $('#cod_sap_results').empty();

                        response.forEach(function(producto) {
                            $('#cod_sap_results').append(
                                `<li class="list-group-item list-group-item-action" data-nombre="${producto.nombre_completo}" data-sede="${producto.idPlanta}" data-correo="${producto.correo}" data-celular="${producto
                                .celular}" data-idempleado="${producto.id}" data-existeusuario="${producto.existeusuario}">${producto.nombre_completo}</li>`
                            );
                        });

                        $('#cod_sap_results').show();
                    }
                });
            } else {
                $('#cod_sap_results').empty().hide();
            }
        });

        // Selección de un producto
        $(document).on('click', '#cod_sap_results li', function() {
            var existeusuario = $(this).data('existeusuario');
            if (existeusuario) {
                Swal.fire({
                    title: "Info",
                    text: "El Empleado ya tiene usuario registrado",
                    icon: "info"
                });
                return;
            }

            var sede = $(this).data('sede');
            var correo = $(this).data('correo');
            var celular = $(this).data('celular');
            var nombre = $(this).data('nombre');
            var idEmpleado = $(this).data('idempleado');

            $('#correo').val(correo);
            $('#celular').val(celular);
            $('#nombre').val(nombre);
            $('#id_empleado').val(idEmpleado);
            $('#planta').val(sede).trigger('change');

            $('#cod_sap_results').empty().hide();
        });

        // Cerrar la lista si se hace clic fuera
        $(document).click(function(e) {
            if (!$(e.target).closest('#cod_sap, #cod_sap_results').length) {
                $('#cod_sap_results').hide();
            }
        });
    </script>
@endsection
