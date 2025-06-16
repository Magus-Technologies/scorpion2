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
                                    <button class="btn btn-primary" id="btnCrear">
                                        Agregar
                                    </button>
                                    <a id="btnMapa" class="btn btn-primary" target="_blank" href="#">
                                        Mapa
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-tools">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="plantaFiltro">Planta / Instalación</label>
                                        <select class="form-control" name="plantaFiltro" id="plantaFiltro">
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
                                        <label for="areaFiltro">Área</label>
                                        <select class="form-control" name="areaFiltro" id="areaFiltro">
                                            <option value="">Todos</option>
                                            @foreach ($areas as $area)
                                                <option data-id="{{ $area->id }}"
                                                    value="{{ $area->denominacion_area }}">
                                                    {{ $area->denominacion_area }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="clasificacionFiltro">Clasificación</label>
                                        <select class="form-control" name="clasificacionFiltro" id="clasificacionFiltro">
                                            <option value="">Todos</option>
                                            @foreach ($clasificaciones as $clasificacion)
                                                <option value="{{ $clasificacion->nombre }}">
                                                    {{ $clasificacion->nombre }}
                                                </option>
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
                                            <th class="emcabezado">PLANTA / INSTALACIÓN</th>
                                            <th class="emcabezado">AREA</th>
                                            <th class="emcabezado">CÓDIGO</th>
                                            <th class="emcabezado">DESCRIPCIÓN</th>
                                            <th class="emcabezado">CLASIFICACIÓN</th>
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
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Punto de Acopio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" id="idModel">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                        role="tab" aria-controls="pills-home" aria-selected="true">
                                        INFORMACIÓN GENERAL
                                    </a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                        role="tab" aria-controls="pills-profile" aria-selected="false">
                                        INFRAESTRUCTURA
                                    </a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-servicio-tab" data-bs-toggle="pill"
                                        href="#line-servicio" role="tab" aria-controls="pills-servicio"
                                        aria-selected="false">
                                        FRECUENCIA DE SERVICIO
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <!-- INFORMACIÓN GENERAL -->
                                <div class="tab-pane fade show active" id="line-home" role="tabpanel"
                                    aria-labelledby="line-home-tab">
                                    <input type="hidden" id="idModel">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="planta" class="form-label">Planta / Instalación</label>
                                            <select name="planta" id="planta" class="form-control">
                                                <option value="">--Elegir--</option>
                                                @foreach ($plantas as $planta)
                                                    <option value="{{ $planta->denominacion_planta }}">
                                                        {{ $planta->denominacion_planta }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="area" class="form-label">Área</label>
                                            <select name="area" id="area" class="form-control">
                                                <!-- Áreas dinámicas -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="codigo" class="form-label">Código</label>
                                            <input type="text" class="form-control" id="codigo" name="codigo"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="codigo" class="form-label">Clasificación</label>
                                            <select name="clasificacion" id="clasificacion" class="form-control">
                                                @foreach ($clasificaciones as $clasificacion)
                                                    <option value="{{ $clasificacion->nombre }}">
                                                        {{ $clasificacion->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="planta" class="form-label">Responsable</label>
                                            <select name="responsable" id="responsable" class="form-control">
                                                <option value="">--Elegir--</option>
                                                <option value="Titular">Titular</option>
                                                <option value="Contratista">Contratista</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="asignado" class="form-label">Asignado a</label>
                                            <select name="asignado" id="asignado" class="form-control">

                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="lugar" class="form-label">Descripción</label>
                                            <input type="text" class="form-control" id="lugar" name="lugar"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="capacidad" class="form-label">Capacidad de almacenamiento en
                                                m3</label>
                                            <input type="text" class="form-control" id="capacidad" name="capacidad"
                                                required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="lat" class="form-label">Latitud</label>
                                            <input type="text" class="form-control" id="lat" name="lat"
                                                required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="lon" class="form-label">Longitud</label>
                                            <input type="text" class="form-control" id="lon" name="lon"
                                                required>
                                        </div>
                                    </div>
                                    <div class="mb-3" style="display: flex; flex-direction: column;">
                                        <label for="vista" class="form-label">Subir fotografía</label>
                                        <input type="file" class="form-control" id="vista" name="vista"
                                            accept="image/*">
                                        <img id="preview" src="" alt="Vista previa"
                                            style="margin-top: 10px; max-width: 100%; height: 300px; display: none; 
                                        border: 1px solid #ccc; padding: 5px; border-radius: 8px; text-align: center;">
                                    </div>
                                </div>

                                <!-- INFRAESTRUCTURA -->
                                <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                    aria-labelledby="line-profile-tab">
                                    <div class="row">
                                        @php
                                            $infraestructuras = [
                                                'techo' => 'Techo',
                                                'puerta' => 'Puerta',
                                                'rejas_cerco' => 'Cerco/Paredes',
                                                'seguros' => 'Seguros',
                                                'rampa_base' => 'Rampa/Piso',
                                                'bandejas' => 'Bandejas/Papeleras',
                                                'panel_cartillas' => 'Panel/Cartillas',
                                                'senalitica' => 'Señalética/Código',
                                                'iluminacion' => 'Iluminación',
                                                'ventilacion' => 'Ventilación',
                                            ];
                                        @endphp

                                        @foreach ($infraestructuras as $name => $label)
                                            <div class="form-group col-md-6">
                                                <label for="{{ $name }}"
                                                    class="form-label">{{ $label }}:</label>
                                                <select name="{{ $name }}" id="{{ $name }}"
                                                    class="form-control">
                                                    @foreach ($condicionesContenedor as $condicion)
                                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endforeach
                                        <div class="mb-3 form-group col-md-12">
                                            <label for="lat" class="form-label">Observación</label>
                                            <textarea type="text" class="form-control" id="obs" name="obs"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="line-servicio" role="tabpanel"
                                    aria-labelledby="line-servicio-tab">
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
                                                <div class="form-group col-md-1 d-flex align-items-center">
                                                    <input type="checkbox" name="lun" id="lun" class="mr-1">
                                                    <label for="lun" class="mb-0 ml-1">Lun</label>
                                                </div>
                                                <div class="form-group col-md-1 d-flex align-items-center">
                                                    <input type="checkbox" name="mar" id="mar" class="mr-1">
                                                    <label for="mar" class="mb-0 ml-1">Mar</label>
                                                </div>
                                                <div class="form-group col-md-1 d-flex align-items-center">
                                                    <input type="checkbox" name="mie" id="mie" class="mr-1">
                                                    <label for="mie" class="mb-0 ml-1">Mie</label>
                                                </div>
                                                <div class="form-group col-md-1 d-flex align-items-center">
                                                    <input type="checkbox" name="jue" id="jue" class="mr-1">
                                                    <label for="jue" class="mb-0 ml-1">Jue</label>
                                                </div>
                                                <div class="form-group col-md-1 d-flex align-items-center">
                                                    <input type="checkbox" name="vie" id="vie" class="mr-1">
                                                    <label for="vie" class="mb-0 ml-1">Vie</label>
                                                </div>
                                                <div class="form-group col-md-1 d-flex align-items-center">
                                                    <input type="checkbox" name="sab" id="sab" class="mr-1">
                                                    <label for="sab" class="mb-0 ml-1">Sáb</label>
                                                </div>
                                                <div class="form-group col-md-2 d-flex align-items-center">
                                                    <input type="checkbox" name="dom" id="dom" class="mr-1">
                                                    <label for="dom" class="mb-0 ml-1">Dom</label>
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
                            </div> <!-- Cierre de .tab-content -->
                        </div> <!-- Cierre de .card-body -->
                    </div> <!-- Cierre de .modal-body -->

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

        var tabla = $('.table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('lugares.getAll') }}',
                "data": function(d) {
                    d.areaFiltro = $('#areaFiltro').val();
                    d.plantaFiltro = $('#plantaFiltro').val();
                    d.clasificacionFiltro = $('#clasificacionFiltro').val();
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
                    "data": "clasificacion",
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
                    </button>`;
                    },
                },
            ],

        });

        $('#areaFiltro, #plantaFiltro, #clasificacionFiltro').change(function() {
            tabla.ajax.reload(); // Recargar la tabla cuando cambian los selectores
        });

        $('#btnCrear').click(function(e) {
            e.preventDefault();
            $('#createForm')[0].reset();
            $('#preview').hide();
            $('#idModel').val('');
            $('#createModal').modal('show');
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

            $('#createForm input[type="checkbox"]').each(function() {
                if (!this.checked) {
                    formData.append(this.name, 0); // Si no está marcado, agregar como 0
                } else {
                    formData.append(this.name, 1); // Si está marcado, agregar como 1
                }
            });


            let url = $('#idModel').val() ? '{{ route('lugares.update') }}' : '{{ route('lugares.store') }}';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false, // Evita que jQuery intente establecer el contentType
                processData: false, // Evita que jQuery procese los datos
                success: function(response) {
                    $('#createModal').modal('hide');
                    $('#createForm')[0].reset();
                    $('#idModel').val();
                    tabla.ajax.reload();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON;
                        let errorMessages = '';

                        $.each(errors, function(key, value) {
                            errorMessages += value + '<br>';
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Error al guardar',
                            html: errorMessages,
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Hubo un problema al procesar la solicitud.',
                        });
                    }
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
                $('#capacidad').val(data.capacidad);
                $('#clasificacion').val(data.clasificacion);
                $('#techo').val(data.techo);
                $('#puerta').val(data.puerta);
                $('#rejas_cerco').val(data.rejas_cerco);
                $('#seguros').val(data.seguros);
                $('#rampa_base').val(data.rampa_base);
                $('#bandejas').val(data.bandejas);
                $('#panel_cartillas').val(data.panel_cartillas);
                $('#senalitica').val(data.senalitica);
                $('#iluminacion').val(data.iluminacion);
                $('#ventilacion').val(data.ventilacion);
                $('#obs').val(data.obs);
                $('#frecuencia').val(data.frecuencia);
                $('#detalles').val(data.detalles);
                $('#responsable').val(data.responsable);
                if (data.responsable) {
                    $.get("{{ route('getEmpresaTipo') }}", {
                            tipo: data.responsable,
                        },
                        function(response, textStatus, jqXHR) {
                            $('#asignado').html('');
                            $('#asignado').append('<option value="">--Elegir--</option>');
                            response.forEach(element => {
                                $('#asignado').append(
                                    `<option value="${element.razon_social}">${element.razon_social}</option>`
                                );
                            });
                            $('#asignado').val(data.asignado);
                        },
                    );
                }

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

                $.each(data, function(i, v) {
                    let $element = $('#' + i);
                    // Comprobar si el elemento es un checkbox
                    if ($element.is(':checkbox')) {
                        // Marcar o desmarcar el checkbox según el valor (1 o true para marcado)
                        if (v == 1 || v === true) {
                            $element.prop('checked', true);
                        } else {
                            $element.prop('checked', false);
                        }
                    }
                });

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

        document.getElementById('btnMapa').addEventListener('click', function(e) {
            e.preventDefault(); // Evita el redireccionamiento por defecto

            const planta = document.getElementById('plantaFiltro').value;
            const area = document.getElementById('areaFiltro').value;
            const clasificacion = document.getElementById('clasificacionFiltro').value;

            const url = new URL("{{ route('lugares.renderMap') }}");

            if (planta) url.searchParams.append('planta', planta);
            if (area) url.searchParams.append('area', area);
            if (clasificacion) url.searchParams.append('clasificacion', clasificacion);

            window.open(url.toString(), '_blank'); // Abre en una nueva pestaña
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

        $('#responsable').on('change', function() {
            let tipo = $(this).val() === 'Titular' ? 'titular' : 'contratista';

            $.get("{{ route('getEmpresaTipo') }}", {
                    tipo: tipo,
                },
                function(data, textStatus, jqXHR) {
                    $('#asignado').html('');
                    $('#asignado').append('<option value="">--Elegir--</option>');
                    data.forEach(element => {
                        $('#asignado').append(
                            `<option value="${element.razon_social}">${element.razon_social}</option>`
                        );
                    });
                },
            );
        });
    </script>
@endsection
