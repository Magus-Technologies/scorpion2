@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Empleados</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Empleados</div>
                                <div class="card-tools">
                                    <button class="btn btn-label-success btn-round btn-sm me-2" data-bs-toggle="modal"
                                        data-bs-target="#createEmpleadoModal">
                                        Agregar Empleado
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th>DNI</th>
                                            <th>Nombre Completo</th>
                                            <th>Status</th>
                                            <th>Operación</th>
                                            <th>F.Nac.</th>
                                            <th>Edad</th>
                                            <th>Sexo</th>
                                            <th>Estado Civil</th>
                                            <th>Cargo</th>
                                            <th>Jornada</th>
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

    <!-- Modal para agregar empleado -->
    @include('components.modal-create-empleado')
    @include('components.modal-edit-empleado')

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
                "url": '{{ route('empleados.show') }}',
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": "dni"
                },
                {
                    "data": "nombre_completo"
                },
                {
                    "data": "status"
                },
                {
                    "data": "operacion"
                },
                {
                    "data": "fecha_nacimiento"
                },
                {
                    "data": "edad"
                },
                {
                    "data": "sexo"
                },
                {
                    "data": "estado_civil"
                },
                {
                    "data": "cargo"
                },
                {
                    "data": "jornada"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` <button type="button" class="btn btn-secondary edit-btn" data-id='${row.id}'>
                                        <i class="bi bi-pencil-square" style="color: white;"></i>
                                </button>
                                <button type="button" class="btn btn-danger delete"
                                        data-id='${row.id}'>
                                        <i class="bi bi-trash3-fill" style="color: white;"></i>
                                </button>`;
                    },
                },
            ],

        });

        $('#search-btn').on('click', function() {
            var dni = $('#dni').val();
            if (!dni) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo Vacío',
                    text: 'Por favor, ingrese el DNI.'
                });
                return;
            }

            // Mostrar mensaje de carga con temporizador
            Swal.fire({
                title: 'Buscando...',
                html: 'Por favor, espere <b></b>.',
                timer: 5000, // Tiempo máximo para la solicitud en milisegundos
                timerProgressBar: true,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                    const timer = Swal.getPopup().querySelector("b");
                    timerInterval = setInterval(() => {
                        timer.textContent =
                            `${Math.round(Swal.getTimerLeft() / 1000)} segundos`;
                    }, 100);
                },
                willClose: () => {
                    clearInterval(timerInterval);
                }
            }).then((result) => {
                if (result.dismiss === Swal.DismissReason.timer) {
                    console.log("La alerta se cerró por el temporizador.");
                }
            });

            $.ajax({
                url: '{{ route('apireniec.dni') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    dni: dni
                },
                success: function(response) {
                    Swal.close(); // Cerrar la alerta de carga
                    console.log(response)
                    let datos;
                    if (response.success) {
                        datos = response.nombre ? `${response.nombre}` :
                            `${response.nombres} ${response.apellidoPaterno} ${response.apellidoMaterno}`
                        $('#nombre_completo').val(datos);
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Datos no encontrados',
                            text: 'No se encontraron datos para el DNI proporcionado.'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close(); // Cerrar la alerta de carga
                    console.error('Error:', xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un error al buscar el DNI.'
                    });
                }
            });
        });

        $('#fecha_nacimiento').on('input', function() {
            var fecha_nacimineto = $('#fecha_nacimiento').val();
            fecha_nacimineto = new Date(fecha_nacimineto)
            var edad = calcularEdad(fecha_nacimineto);
            $('#edad').val(edad);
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
        });

        $(document).on('click', '.edit-btn', function() {
            var empleadoId = $(this).data('id');

            // Realiza una petición AJAX para obtener los datos del empleado
            $.ajax({
                url: '{{ env('APP_URL') }}/empleados/' + empleadoId + '/edit',
                method: 'GET',
                success: function(data) {
                    // Llena el formulario con los datos obtenidos
                    $('#edt-id').val(data.id);
                    $('#edt-dni').val(data.dni);
                    $('#edt-nombre_completo').val(data.nombre_completo);
                    $('#edt-status').val(data.status);
                    $('#edt-operacion').val(data.operacion);
                    $('#edt-fecha_nacimiento').val(data.fecha_nacimiento);
                    $('#edt-edad').val(data.edad);
                    $('#edt-sexo').val(data.sexo);
                    $('#edt-grupo_sanguineo').val(data.grupo_sanguineo);
                    $('#edt-estado_civil').val(data.estado_civil);
                    $('#edt-numero_dependientes').val(data.numero_dependientes);
                    $('#edt-documento_estado_civil').val(data.documento_estado_civil);
                    $('#edt-cargo').val(data.cargo);
                    $('#edt-jornada').val(data.jornada);
                    $('#edt-asignacion_familiar').val(data.asignacion_familiar);
                    $('#edt-tipo_contrato').val(data.tipo_contrato);
                    $('#edt-fecha_ingreso').val(data.fecha_ingreso);
                    $('#edt-fecha_fin_contrato').val(data.fecha_fin_contrato);
                    $('#edt-anios_servicio').val(data.anios_servicio);
                    $('#edt-pensiones').val(data.pensiones);
                    $('#edt-personal_confianza').val(data.personal_confianza);
                    $('#edt-sanciones').val(data.sanciones);
                    $('#edt-motivo_cese').val(data.motivo_cese);
                    $('#edt-observaciones_cese').val(data.observaciones_cese);
                    $('#edt-grado_instruccion').val(data.grado_instruccion);
                    $('#edt-institucion').val(data.institucion);
                    $('#edt-colegiatura_registro').val(data.colegiatura_registro);
                    $('#edt-profesion').val(data.profesion);
                    $('#edt-situacion_salud_dx').val(data.situacion_salud_dx);
                    $('#edt-enfermedades_trabajador').val(data.enfermedades_trabajador);
                    $('#edt-atencion_salud').val(data.atencion_salud);
                    $('#edt-centro_salud_adscrito').val(data.centro_salud_adscrito);
                    $('#edt-condicion_vivienda').val(data.condicion_vivienda);
                    $('#edt-material_vivienda').val(data.material_vivienda);
                    $('#edt-habitaciones_vivienda').val(data.habitaciones_vivienda);
                    $('#edt-dormitorios').val(data.dormitorios);
                    $('#edt-ambientes').val(data.ambientes);
                    $('#edt-servicios').val(data.servicios);
                    $('#edt-overol').val(data.overol);
                    $('#edt-polo_casaca').val(data.polo_casaca);
                    $('#edt-zapato').val(data.zapato);
                    $('#edt-lugar_nacimiento').val(data.lugar_nacimiento);
                    $('#edt-direccion_actual').val(data.direccion_actual);

                    // Manejar la selección de departamento, provincia y distrito
                    $('#edt-departamento').val(data.departamento).trigger('change');

                    // Esperar a que las opciones de provincia se carguen antes de seleccionar la provincia
                    $.post("{{ route('provincia.get') }}", {
                            _token: token,
                            dep: data.departamento
                        },
                        function(provincias) {
                            let options = '';
                            $.each(provincias, function(i, v) {
                                options +=
                                    `<option value="${v.pro_id}">${v.pro_nombre}</option>`;
                            });
                            $('#edt-provincia').html(options).val(data.provincia);
                        }
                    );

                    // Esperar a que las opciones de distrito se carguen antes de seleccionar el distrito
                    $.post("{{ route('distrito.get') }}", {
                            _token: token,
                            prov: data.provincia
                        },
                        function(distritos) {
                            let options = '';
                            $.each(distritos, function(i, v) {
                                options +=
                                    `<option value="${v.dis_id}">${v.dis_nombre}</option>`;
                            });
                            $('#edt-distrito').html(options).val(data.distrito);
                        }
                    );

                    $('#edt-referencia').val(data.referencia);
                    $('#edt-ubicacion_google_maps').val(data.ubicacion_google_maps);
                    $('#edt-correo').val(data.correo);
                    $('#edt-contacto_emergencia').val(data.contacto_emergencia);
                    $('#edt-contacto_parentesco').val(data.contacto_parentesco);
                    $('#edt-parentesco').val(data.parentesco);

                    // Abre el modal
                    $('#editEmpleadoModal').modal('show');
                }
            });
        });

        $(document).on('click', '.delete', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: "Esta seguro",
                text: "¿Desea eliminar la empresa?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('empleado.delete') }}',
                        type: 'post',
                        data: {
                            _token: token,
                            id: id
                        },
                        success: function(data) {
                            Swal.fire({
                                title: "Eliminado!",
                                text: "Empresa eliminado correctamente.",
                                icon: "success"
                            });
                            tabla.ajax.reload();
                        }
                    });

                }
            });
        });

        function calcularEdad(fechaNacimiento) {
            if (fechaNacimiento) {
                var nacimiento = new Date(fechaNacimiento);
                var hoy = new Date();

                var edad = hoy.getFullYear() - nacimiento.getFullYear();
                var mes = hoy.getMonth() - nacimiento.getMonth();

                if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
                    edad--;
                }
            }
            return edad;
        }
    </script>
@endsection
