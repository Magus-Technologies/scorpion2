@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header bg-light">
                            <div class="card-head-row d-flex justify-content-between align-items-center">
                                <div class="card-title text-black">CONFIGURACIÓN GENERAL</div>
                                <div class="button-seller d-flex justify-content-between align-items-center gap-3">
                                    <ul class="nav nav-pills mb-4" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active btn-asistencia" id="link-asistencia"
                                                data-bs-toggle="pill" href="#asistencia" role="tab">Tipos de
                                                Asistencias</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>

                        <div class="card-body">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="asistencia" role="tabpanel"
                                    aria-labelledby="link-asistencia">
                                    {{-- <div>
                                        <button type="button" class="btn btn-primary btn-asistencia">
                                            Codigo Plame
                                        </button>
                                    </div> --}}
                                    <div class="table-responsive">
                                        <table class="table table-asistencia table-hover" id="config-asistencia">
                                            <thead>
                                                <tr>
                                                    <th class="text-center"><i class="bi bi-arrow-down-circle"></i></th>
                                                    <th class="text-center">Code</th>
                                                    <th class="text-center">Nombre</th>
                                                    <th class="text-center">Abreviatura</th>
                                                    <th class="text-center">Es Ausentismo</th>
                                                    <th class="text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Los datos se cargarán dinámicamente -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="asistenciaModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h1 class="modal-title fs-5 text-white name-config" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="form-asistencia" action="{{ route('configuracion.storeAsistencia') }}">
                        @csrf
                        <input type="hidden" name="tipoas_id" id="tipoas_id">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                placeholder="Ingrese el nombre" required />
                        </div>
                        <div class="mb-3">
                            <label for="abreviatura" class="form-label">Abreviatura</label>
                            <input type="text" class="form-control" id="abreviatura" name="abreviatura"
                                placeholder="Ingrese la abreviatura" required />
                        </div>
                        <div class="mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="color" class="form-control" id="color" name="color"
                                placeholder="Ingrese la abreviatura" required />
                            <div id="colorDisplay"
                                style="width: 100%; height: 30px; margin-top: 10px; border: 1px solid #ccc;"></div>
                        </div>
                        <div class="mb-3">
                            <label for="code" class="form-label">Code</label>
                            <input type="text" class="form-control" id="code" name="code"
                                placeholder="Ingrese el code" required />
                        </div>
                        <div class="mb-3">
                            <label for="code" class="form-label">Es Ausentismo</label>
                            <select class="form-control" id="es_ausentismo" name="es_ausentismo">
                                <option value="1">Si</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="ing" name="ing">
                            <label for="ing" class="form-check-label">Ingreso</label>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        </div>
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

    <script>
        let baseUrlConf = "{{ route('configuracion.index') }}";
        var configAsistencia = $('#config-asistencia').DataTable({
            responsive: true,
            "pageLength": 5,
            "lengthMenu": [
                [5, 10, 25, 50],
                [5, 10, 25, 50]
            ],
            "ajax": {
                "url": "{{ route('configuracion.getTipoAsistencia') }}",
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": null,
                    "render": function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    "data": "code"
                },
                {
                    "data": "nombre"
                },
                {
                    "data": "abreviatura"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if (row.es_ausentismo == 1) {
                            return 'Si';
                        } else {
                            return 'No';
                        }
                    },
                }, {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` 
                            <a type="button" class="btn btn-sm action-btn btn-sm" onclick="editarAsistencia(${row.id})">
                                <i class="bi bi-pen" style="color: white;"></i>
                            </a>
                            <a type="button" class="btn btn-sm action-btn btn-sm" onclick="eliminarAsistencia(${row.id})">
                                <i class="bi bi-trash" style="color: white;"></i>
                            </a>
                        `;

                    },
                }
            ]
        });

        $('.btn-asistencia').on('click', function() {
            $('#tipoas_id').val('');
            $('#nombre').val('')
            $('#abreviatura').val('')
            $('#code').val('')
            $('#color').val('')
            let tipo_id = $('#tipoas_id').val();
            if (!tipo_id) {
                $('.name-config').text('Crear Asistencia')
                $('#asistenciaModal').modal('show')
            }
        })

        $('#form-asistencia').on('submit', function(e) {
            e.preventDefault();
            let tipo_id = $('#tipoas_id').val();
            let urlPost = "{{ route('configuracion.storeAsistencia') }}";
            let urlUpdate = "{{ route('configuracion.index') }}";

            let nombre = $('#nombre').val()
            let abreviatura = $('#abreviatura').val()
            let code = $('#code').val()
            let color = $('#color').val()
            let ing = $('#ing').is(':checked') ? 1 : 0;


            let uri = tipo_id ? `${urlUpdate}/update/${tipo_id}` : urlPost
            let msg = tipo_id ? "Se Actualizo el registro" : "Se Creo el registro"

            $.ajax({
                url: uri,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    nombre: nombre,
                    abreviatura: abreviatura,
                    code: code,
                    color: color,
                    ing: ing
                },
                success: function(response) {
                    $('#asistenciaModal').modal('hide')
                    $('#asistenciaModal').trigger('reset');
                    Swal.fire({
                        title: "Exito!",
                        text: msg,
                        icon: "success"
                    });
                    configAsistencia.ajax.reload();
                }
            });
        })

        function editarAsistencia(id) {
            $('#tipoas_id').val(id);

            $.ajax({
                url: `${baseUrlConf}/edit/${id}`,
                type: 'GET',
                success: function(response) {

                    $('#nombre').val(response.nombre)
                    $('#abreviatura').val(response.abreviatura)
                    $('#code').val(response.code)
                    $('#color').val(response.color)
                    $('#colorDisplay').css('background-color', response.color);
                    $('#ing').prop('checked', response.ingreso == 1);

                    $('#asistenciaModal').modal('show')
                }
            })

            $('.name-config').text('Editar Asistencia')
        }

        function eliminarAsistencia(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Desea eliminar el registro",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${baseUrlConf}/delete/${id}`,
                        type: 'GET',
                        success: function(response) {
                            Swal.fire(
                                'Elminacion confirmada',
                                'El registro ha sido eliminado.',
                                'success'
                            );
                            configAsistencia.ajax.reload();
                        },
                        error: function(error) {
                            Swal.fire(
                                'Error',
                                'No se pudo eliminar el registro.',
                                'error'
                            );
                        }
                    })
                }
            })
        }
    </script>
@endsection
