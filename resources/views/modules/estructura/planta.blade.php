@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PLANTA / INSTALACIÓN</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Planta/Instalación</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('empresa.index') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createPlantaModal">
                                        Agregar Planta/Instalación
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Denominación</th>
                                            <th class="emcabezado">Tipo</th>
                                            <th class="emcabezado">Dirección</th>
                                            <th class="emcabezado">Distrito</th>
                                            <th class="emcabezado">Provincia</th>
                                            <th class="emcabezado">Departamento</th>
                                            {{-- <th class="emcabezado">Ubigeo</th>
                                            <th class="emcabezado">Norte</th>
                                            <th class="emcabezado">Sur</th>
                                            <th class="emcabezado">Zona</th>
                                            <th class="emcabezado">Actividad económica CIIU</th>
                                            <th class="emcabezado">Sector / Subsector</th>
                                            <th class="emcabezado">DNI / C.E.</th>
                                            <th class="emcabezado">Responsable de la planta</th>
                                            <th class="emcabezado">Cargo del responsable</th>
                                            <th class="emcabezado">Correo electrónico</th>
                                            <th class="emcabezado">Teléfono</th>
                                            <th class="emcabezado">IGA aprobado</th>
                                            <th class="emcabezado">Institución que aprueba</th>
                                            <th class="emcabezado">Fecha de aprobación</th>
                                            <th class="emcabezado">Número de resolución</th> --}}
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

    <div class="modal fade" id="createPlantaModal" tabindex="-1" aria-labelledby="createPlantaModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createPlantaModalLabel">Crear Planta</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formPlanta" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="text" id="id_empresa" name="id_empresa" value="{{ $id }}" hidden>
                    <input type="text" id="id_planta" name="id_planta" hidden>
                    <div class="modal-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="profesion">Denominación de la planta</label>
                                <input type="text" class="form-control" id="denominacion_planta"
                                    name="denominacion_planta">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="colegiatura_registro">Tipo de planta</label>
                                <select class="form-control" id="tipo_planta" name="tipo_planta">
                                    @foreach ($tiposPlanta as $tiposPlanta)
                                        <option value="{{ $tiposPlanta->nombre }}">{{ $tiposPlanta->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="anios_experencia">Dirección de planta</label>
                                <input type="text" class="form-control" id="direccion_planta" name="direccion_planta">
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Departamento</label>
                                <select class="form-control" name="departamento_planta" id="departamento">
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->dep_cod }}">
                                            {{ strtoupper($departamento->dep_nombre) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Provincia</label>
                                <select class="form-control" name="provincia_planta" id="provincia">

                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Distrito</label>
                                <select class="form-control" name="distrito_planta" id="distrito">

                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Ubigeo</label>
                                <input type="text" class="form-control" id="ubigeo_planta" name="ubigeo_planta">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="anios_cargo">Coordenadas UTM WGS84</label>
                                <div class="d-flex">
                                    <input type="text" class="form-control mr-2" id="norte_planta" name="norte_planta"
                                        placeholder="Norte">
                                    <input type="text" class="form-control" id="sur_planta" name="sur_planta"
                                        placeholder="Sur">
                                </div>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Zona</label>
                                <input type="text" class="form-control" id="zona_planta" name="zona_planta">
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Actividad económica CIIU</label>
                                <select class="form-control" id="actividad_planta"
                                name="actividad_planta">
                                
                                    @foreach ($actividades as $actividad)
                                        <option value="{{ $actividad->nombre }}">{{ $actividad->nombre }} / {{ $actividad->decripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Sector / Subsector</label>
                                <select class="form-control" id="sector_planta" name="sector_planta">
                                    @foreach ($sectores as $sector)
                                        <option value="{{ $sector->nombre }}">{{ $sector->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Longitud</label>
                                <input class="form-control" type="text" id="lon" name="lon">
                            </div>
                            <div class="form-group col-md-2">
                                <label for="anios_cargo">Latitud</label>
                                <input class="form-control" type="text" id="lat" name="lat">
                            </div>
                            <hr>
                            <div class="row">
                                <h5>Rersponsable de la Gestión de los RS</h5>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">DNI / C.E.</label>
                                <div class="input-group">
                                    <input type="text" class="form-control documento" id="dni_planta"
                                        name="dni_planta" required>
                                    <button class="btn btn-primary mt-2y search-btn" type="button" id="search-btn"
                                        data-tipo="dni" data-razon="nombres_planta" data-dirreccion="">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Datos del Responsable</label>
                                <input type="text" class="form-control" id="nombres_planta" name="nombres_planta"
                                    required readonly>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Cargo</label>
                                <input type="text" class="form-control" id="cargo_planta" name="cargo_planta"
                                    required>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Correo electrónico</label>
                                <input type="text" class="form-control" id="correo_planta" name="correo_planta"
                                    required>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Teléfono</label>
                                <input type="text" class="form-control" id="telefono_planta" name="telefono_planta"
                                    required>
                            </div>
                            <hr>
                            <div class="row">
                                <h5>Datos del Instrumento de Gestión</h5>
                            </div>
                            <div class="mb-3 form-group col-md-3">
                                <label for="dni" class="form-label">Cuenta con IGA aprobado</label>
                                <select class="form-control" name="iga_planta" id="iga_planta">
                                    <option value="si">Sí</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                            <div class="mb-3 form-group col-md-3">
                                <label for="dni" class="form-label">Institución que aprueba</label>
                                <input type="text" class="form-control" id="institucion_planta"
                                    name="institucion_planta" required>
                            </div>
                            <div class="mb-3 form-group col-md-3">
                                <label for="dni" class="form-label">Fecha de aprobación</label>
                                <input type="date" class="form-control" id="fecha_aprobacion_planta"
                                    name="fecha_aprobacion_planta" required>
                            </div>
                            <div class="mb-3 form-group col-md-3">
                                <label for="dni" class="form-label">Número de resolución</label>
                                <input type="text" class="form-control" id="resolucion_planta"
                                    name="resolucion_planta" required>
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
        let idEmpresa = "{{ $id }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('planta.getAll') }}',
                "data": {
                    id: idEmpresa
                },
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "language": {
                "url": "{{ asset('/js/Spanish.json') }}"
            },
            "columns": [{
                    "data": "denominacion_planta"
                },
                {
                    "data": "tipo_planta"
                },
                {
                    "data": "direccion_planta"
                },
                {
                    "data": "distrito.dis_nombre"
                },
                {
                    "data": "provincia.pro_nombre"
                },
                {
                    "data": "departamento.dep_nombre"
                },
                // {
                //     "data": "ubigeo_planta"
                // },
                // {
                //     "data": "norte_planta"
                // },
                // {
                //     "data": "sur_planta"
                // },
                // {
                //     "data": "zona_planta"
                // },
                // {
                //     "data": "actividad_planta"
                // },
                // {
                //     "data": "sector_planta"
                // },
                // {
                //     "data": "dni_planta"
                // },
                // {
                //     "data": "nombres_planta"
                // },
                // {
                //     "data": "cargo_planta"
                // },
                // {
                //     "data": "correo_planta"
                // },
                // {
                //     "data": "telefono_planta"
                // },
                // {
                //     "data": "iga_planta"
                // },
                // {
                //     "data": "institucion_planta"
                // },
                // {
                //     "data": "fecha_aprobacion_planta"
                // },
                // {
                //     "data": "resolucion_planta"
                // },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` 
                    <button type="button" class="btn action-btn edit-btn" data-id='${row.id}' data-bs-toggle="tooltip" title="Editar">
                        <i class="bi bi-pencil-square" style="color: white;"></i>
                    </button>
                    <button type="button" class="btn action-btn delete" data-id='${row.id}' data-bs-toggle="tooltip" title="Eliminar">
                        <i class="bi bi-trash3-fill" style="color: white;"></i>
                    </button>
                    <a data-bs-toggle="tooltip" title="Áreas" href="{{ env('APP_URL') }}/area/empresa/${row.id}/{{$id}}" 
                            class="btn action-btn"><i class="bi bi-buildings"></i></a>
                `;
                    },
                },
            ],
        });

        $('.search-btn').on('click', function() {
            // Obtener el valor del input correspondiente al botón clickeado
            let documento = $(this).siblings('.documento').val();
            let tipo = $(this).data('tipo');
            let razon = $(this).data('razon');
            let dirreccion = $(this).data('dirreccion');

            if (!documento) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo Vacío',
                    text: 'Por favor, ingrese el DNI.'
                });
                return;
            }

            // Mostrar mensaje de carga sin temporizador
            Swal.fire({
                title: 'Buscando...',
                html: 'Por favor, espere.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading(); // Mostrar el indicador de carga
                }
            });

            let ruta = tipo == 'ruc' ? '{{ route('apidocumento.ruc') }}' : '{{ route('apidocumento.dni') }}';

            $.ajax({
                url: ruta,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    documento: documento
                },
                success: function(response) {
                    Swal.close(); // Cerrar el mensaje de carga cuando la solicitud sea exitosa
                    if (response) {
                        if (tipo == 'ruc') {
                            $('#' + razon).val(response.razonSocial);
                            $('#' + dirreccion).val(response.direccion);
                        } else {
                            let datos = response.nombre ? `${response.nombre}` :
                                `${response.nombres} ${response.apellidoPaterno} ${response.apellidoMaterno}`;
                            $('#' + razon).val(datos);
                        }
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Datos no encontrados',
                            text: 'No se encontraron datos para el DNI proporcionado.'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close(); // Cerrar el mensaje de carga si hay un error
                    console.error('Error:', xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al buscar el DNI.'
                    });
                }
            });
        });

        $('#formPlanta').on('submit', function(e) {
            e.preventDefault();

            let id = $('#id_planta').val();

            let formData = new FormData(this);
            formData.append('_token', token); // Agregar el token CSRF

            let url = id ? `{{ env('APP_URL') }}/planta/${id}` :
                '{{ env('APP_URL') }}/planta';
            let method = id ? 'POST' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false, // No procesar los datos como una cadena de consulta
                contentType: false, // Dejar que el navegador determine el tipo de contenido
                success: function(response) {
                    Swal.fire({
                        title: 'Éxito',
                        text: 'Registro guardado con éxito',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#createPlantaModal').modal('hide');
                        tabla.ajax.reload();
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Hubo un problema al guardar el registro.';
                    if (xhr.status === 400) {
                        errorMessage = xhr.responseJSON.error;
                    }
                    Swal.fire({
                        title: 'Error',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });

        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');
            // Realiza una petición AJAX para obtener los datos del empleado
            $.ajax({
                url: '{{ env('APP_URL') }}/planta/show/' + id,
                method: 'GET',
                success: function(data) {
                    $('#id_planta').val(id);
                    $.each(data, function(i, v) {
                        $('#' + i).val(v);
                    });
                    $('#createPlantaModal').modal('show');
                }
            });
        });

        $(document).on('click', '.delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: "Esta seguro",
                text: "¿Desea eliminar la Planta?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ env('APP_URL') }}/planta/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: token,
                        },
                        success: function(data) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "Planta eliminado correctamente.",
                                icon: "success"
                            });
                            tabla.ajax.reload();
                        }
                    });

                }
            });
        });

        $(document).ready(function() {
            $('#departamento').change(function() {
                let dep = $(this).val();
                $.post("{{ route('provincia.get') }}", {
                        _token: token,
                        dep: dep
                    },
                    function(data, textStatus, jqXHR) {
                        let opt = '';

                        $.each(data, function(i, v) {
                            opt += `<option value="${v.pro_id}">${v.pro_nombre}</option>`;
                        });
                        $('#provincia').html(opt);
                    },
                );
            });

            $('#provincia').change(function() {
                let prov = $(this).val();
                $.post("{{ route('distrito.get') }}", {
                        _token: token,
                        prov: prov
                    },
                    function(data, textStatus, jqXHR) {
                        let opt = '';

                        $.each(data, function(i, v) {
                            opt += `<option value="${v.dis_id}">${v.dis_nombre}</option>`;
                        });
                        $('#distrito').html(opt);
                    },
                );
            });

            $('#distrito').change(function() {
                let dep = $('#departamento').val();
                let prov = $('#provincia').val();
                let dis = $(this).val();
                $.get("{{ route('planta.ubigeoCod') }}", {
                        prov: prov,
                        dis: dis,
                    },
                    function(data, textStatus, jqXHR) {
                        $('#ubigeo_planta').val(`${dep}${data}`);
                    },
                );


            });
        });
    </script>
@endsection
