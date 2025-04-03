@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PROGRAMA DE RECOLECCIÓN DE RESIDUOS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">PROGRAMA DE RECOLECCIÓN DE RESIDUOS</div>
                                <div class="card-tools">
                                    <button id="generatePdfBtn" class="btn btn-primary">Generar PDF</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="empresa">Empresa</label>
                                        <select class="form-control" name="empresa" id="empresa">
                                            <option value="">Todos</option>
                                            @foreach ($empresas as $empresa)
                                                <option value="{{ $empresa->razon_social }}">
                                                    {{ $empresa->razon_social }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="planta">Planta / Instalación</label>
                                        <select class="form-control" name="planta" id="planta">
                                            <option value="">Todos</option>
                                            @foreach ($plantas as $planta)
                                                <option value="{{ $planta->denominacion_planta }}">
                                                    {{ $planta->denominacion_planta }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="area">Área</label>
                                        <select class="form-control" name="area" id="area">
                                            <option value="">Todos</option>
                                            @foreach ($areas as $area)
                                                <option data-id="{{ $area->id }}"
                                                    value="{{ $area->denominacion_area }}">
                                                    {{ $area->denominacion_area }}</option>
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
                                            <th>CÓDIGO</th>
                                            <th>PUNTO DE ACOPIO </th>
                                            <th>FRECUENCIA</th>
                                            <th>L</th>
                                            <th>M</th>
                                            <th>M</th>
                                            <th>J</th>
                                            <th>V</th>
                                            <th>S</th>
                                            <th>D</th>
                                            <th>DETALLES</th>
                                            <th>Acciones</th>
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

    <div class="modal fade" id="puntoAcopioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Punto de Acopio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="puntoAcopioForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="puntoAcopioId">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">INFORMACIÓN
                                        GENERAL</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="frecuencia">Frecuencia de recolección</label>
                                            <select name="frecuencia" id="frecuencia" class="form-control" required>
                                                <option value="Diario">Diario</option>
                                                <option value="Interdiario">Interdiario</option>
                                                <option value="Semanal">Semanal</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-8 mt-4">
                                            <div class="row">
                                                <div class="form-group col-md-1">
                                                    <label for="lun">Lun</label>
                                                    <input type="checkbox" name="lun" id="lun">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="mar">Mar</label>
                                                    <input type="checkbox" name="mar" id="mar">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="mie">Mie</label>
                                                    <input type="checkbox" name="mie" id="mie">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="jue">Jue</label>
                                                    <input type="checkbox" name="jue" id="jue">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="vie">Vie</label>
                                                    <input type="checkbox" name="vie" id="vie">
                                                </div>
                                                <div class="form-group col-md-1">
                                                    <label for="sab">Sáb</label>
                                                    <input type="checkbox" name="sab" id="sab">
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label for="dom">Dom</label>
                                                    <input type="checkbox" name="dom" id="dom">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label for="descripcion">Detalle</label>
                                        <input type="text" class="form-control" id="detalles" name="detalles"
                                            required>
                                    </div>
                                </div>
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

        var tabla = $('#table').DataTable({
            responsive: false,
            "pageLength": 100,
            "ajax": {
                "url": '{{ route('recoleccion.getAllAcopio') }}',
                "data": function(d) {
                    d.empresa = $('#empresa').val(); // Obtener valor de Empresa
                    d.area = $('#area').val(); // Obtener valor de Empresa
                    d.planta = $('#planta').val(); // Obtener valor de Estado
                },
                "dataSrc": ""
            },
            "order": [
                [0, "DESC"]
            ],
            "columns": [{
                    "data": "codigo"
                },
                {
                    "data": "descripcion"
                },
                {
                    "data": "frecuencia"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.lun == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.mar == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.mie == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.jue == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.vie == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.sab == 1 ? 'X' : '';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.dom == 1 ? 'X' : '';
                    }
                },

                {
                    "data": null,
                    "render": function(data, type, row) {
                        return row.detalles ?? '-';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` <button type="button" class="btn action-btn btn-sm editPuntoAcopioBtn"
                                                        data-id='${ row.id }' data-bs-toggle="tooltip"
                                                        title="Editar">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>`;
                    }
                }
            ]
        });

        $('#empresa, #planta, #area').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambian los selectores
        });


        $('#frecuencia').on('change', function() {
            if ($(this).val() === 'Diario') {
                // Marcar todos los checkboxes si seleccionan "Diario"
                $('input[type="checkbox"]').prop('checked', true);
            } else {
                // Desmarcar todos los checkboxes si seleccionan otra opción
                $('input[type="checkbox"]').prop('checked', false);
            }
        });

        $(document).on('click', '.editPuntoAcopioBtn', function(e) {
            let id = $(this).data('id');
            $.get(`{{ env('APP_URL') }}/puntos-acopio/${id}`, function(data) {
                $('#puntoAcopioId').val(id);

                // Asignar valores a los campos, excluyendo el campo de imagen y manejando los checkbox
                $.each(data, function(i, v) {
                    // Excluir el campo de archivo (image)
                    if (i !== 'image') {
                        let $element = $('#' + i);

                        // Comprobar si el elemento es un checkbox
                        if ($element.is(':checkbox')) {
                            // Marcar o desmarcar el checkbox según el valor (1 o true para marcado)
                            if (v == 1 || v === true) {
                                $element.prop('checked', true);
                            } else {
                                $element.prop('checked', false);
                            }
                        } else {
                            // Para los demás tipos de campos
                            $element.val(v);
                        }
                    }
                });
                $('#puntoAcopioModal').modal('show');
            });
        });

        $('#puntoAcopioForm').on('submit', function(e) {
            e.preventDefault();

            // Crear el FormData del formulario
            let formData = new FormData(this);
            formData.append('_token', token); // Agregar el token CSRF

            // Asegurar que se envíen los valores correctos de los checkboxes
            $('#puntoAcopioForm input[type="checkbox"]').each(function() {
                if (!this.checked) {
                    formData.append(this.name, 0); // Si no está marcado, agregar como 0
                } else {
                    formData.append(this.name, 1); // Si está marcado, agregar como 1
                }
            });

            // Obtener el ID para determinar si es crear o actualizar
            let id = $('#puntoAcopioId').val();
            let url = `{{ env('APP_URL') }}/puntos-acopio/${id}`;
            let type = 'POST';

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
                        location.reload(); // Recargar la página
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

        $('#generatePdfBtn').on('click', function() {
            // Obtener los filtros actuales
            let empresa = $('#empresa').val();
            let planta = $('#planta').val();
            let area = $('#area').val();

            // Redirigir al controlador para generar el PDF
            window.location.href = `{{ route('generatePdf') }}?empresa=${empresa}&planta=${planta}&area=${area}`;
        });
    </script>
@endsection
