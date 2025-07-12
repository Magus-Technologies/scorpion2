@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Recolección</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Crear recolección</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('recoleccion.index') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <form id="formPuntoAcopio" enctype="multipart/form-data">
                                <input type="text" id='id_recoleccion' name="id_recoleccion" value="" hidden>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="fecha" class="form-label">Fecha</label>
                                        <input type="date" class="form-control" id="fecha" name="fecha" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="hora" class="form-label">Hora</label>
                                        <input type="time" class="form-control" id="hora" name="hora" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="fecha" class="form-label">Orden de trabajo</label>
                                        <select class="form-control" name="orden" id="orden">
                                            <option value="">--Elegir--</option>
                                            @foreach ($ordenes as $orden)
                                                <option value="{{ $orden->orden_numero }}">{{ $orden->orden_numero }}
                                                    {{ $orden->servicio }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="lider" class="form-label">Líder de la actividad</label>
                                        <input type="text" class="form-control" id="lider" name="lider" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="vehiculo" class="form-label">Vehículo</label>
                                        <input type="text" class="form-control" id="vehiculo" name="vehiculo" readonly>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="puntoacopio" class="form-label">Punto de acopio</label>
                                        <div class="input-group">
                                            <select class="form-control" name="puntoacopio" id="puntoacopio"></select>
                                            <button class="btn btn-primary mt-2y" type="button" id="search-btn">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table" id="tipoResiduo">
                                        <thead>
                                            <tr>
                                                <th scope="col">TIPO DE RESIDUO</th>
                                                <th scope="col">U.M.</th>
                                                <th scope="col">CANTIDAD</th>
                                                <th scope="col">ACCIONES</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="observaciones" class="form-label">Observaciones:</label>
                                        <input class="form-control" name="observaciones" id="observaciones">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="evidencia" class="form-label">Subir evidencia</label>
                                        <input type="file" class="form-control" id="evidencia" name="evidencia"
                                            accept="application/pdf">
                                        <div id="evidencia-actual" class="mt-2"></div>
                                    </div>
                                </div>
                                <div class="row mt-3 d-flex justify-content-end ">
                                    <div class="col-md-12">
                                        <button class="btn btn-primary" id="guardarPuntoAcopio"
                                            type="submit">Guardar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTipoModalLabel">Recolección</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="text" id='codigoPunto' name="codigoPunto" value="" hidden>
                        <div class="row">
                            @php
                                $infraestructuras = [
                                    'techo' => 'Techo',
                                    'puerta' => 'Puerta',
                                    'rejas_cerco' => 'Rejas/Cerco',
                                    'seguros' => 'Seguros',
                                    'rampa_base' => 'Rampa/Base',
                                    'bandejas' => 'Bandejas',
                                    'panel_cartillas' => 'Panel/Cartillas',
                                    'senalitica' => 'Señalética',
                                    'iluminacion' => 'Iluminación',
                                    'ventilacion' => 'Ventilación',
                                ];
                            @endphp

                            @foreach ($infraestructuras as $name => $label)
                                <div class="form-group col-md-6">
                                    <label for="{{ $name }}" class="form-label">{{ $label }}:</label>
                                    <select name="{{ $name }}" id="{{ $name }}" class="form-control">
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary" id="saveTipoBtn">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="residuoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Residuos del Punto de Acopio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="residuoForm">
                        <input type="hidden" id="residuoId">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="contenedores">Condición del contenedor</label>
                                <select name="contenedores" id="contenedores" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="tapa">Condición de la pintura</label>
                                <select name="pintura" id="pintura" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="material">Condición de la rotulación</label>
                                <select name="rotulacion" id="rotulacion" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="tapa">Condición de la tapa</label>
                                <select name="tapa" id="tapa" class="form-control" required>
                                    @foreach ($condicionesContenedor as $condicion)
                                        <option value="{{ $condicion->nombre }}">{{ $condicion->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button class="btn btn-primary">Guardar</button>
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
        let token = "{{ csrf_token() }}";

        $('#generateAdd').click(function(e) {
            e.preventDefault();
            $('#addModal').modal('show');
        });

        function getPuntoAcopio() {
            let codigo = $(this).val();
            $.get("{{ route('recoleccion.orden') }}", {
                    codigo: codigo
                },
                function(data, textStatus, jqXHR) {
                    $('#lider').val(data.lider);
                    $('#vehiculo').val(data.vehiculo);
                    let opt = '<option value="">--Elegir--</option>';
                    $.each(data.puntos, function(i, v) {
                        opt +=
                            `<option data-id="${v.codigo}" value="${v.codigo}">${v.codigo} - ${v.descripcion}</option>`;
                    });
                    $('#puntoacopio').html(opt);
                },
            );
        }
        $('#orden').change(function(e) {
            let codigo = $(this).val();
            e.preventDefault();
            getPuntoAcopio(codigo);
        });


        function getPuntoAcopio(codigo, callback = null) {
            $.get("{{ route('recoleccion.orden') }}", {
                codigo: codigo
            }, function(data) {
                $('#lider').val(data.lider);
                $('#vehiculo').val(data.vehiculo);
                let opt = '<option value="">--Elegir--</option>';
                $.each(data.puntos, function(i, v) {
                    opt +=
                        `<option data-id="${v.codigo}" value="${v.codigo}">${v.codigo} - ${v.descripcion}</option>`;
                });
                $('#puntoacopio').html(opt);

                if (callback) callback(); // Ejecuta callback si existe
            });
        }

        $('#puntoacopio').change(function(e) {
            e.preventDefault();
            let id = $(this).find(':selected').data('id');
            if (id) {
                getResiduo(id);
            }
        });

        function getResiduo(id, callback = null) {
            $("#search-btn").attr('data-id', id);

            $.post("{{ route('detalleResiduo.getAll') }}", {
                codigo: id,
                _token: token
            }, function(data) {
                if (data) {
                    let tr = "";
                    $.each(data, function(i, v) {
                        tr += `<tr data-id="${v.tipo_residuo.nombre}">
                            <th scope="row">${v.tipo_residuo.nombre}</th>
                            <td>
                                <select name="unidad_medida" class="form-control unidad-medida">
                                    @foreach ($medidas as $medida)
                                        <option value="{{ $medida->id }}" {{ $medida->id == 5 ? 'selected' : '' }}>
                                            {{ $medida->nombre }}
                                        </option>                                    
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" class="form-control cantidad" min="0" step="0.1">
                            </td>
                            <td>
                                <button type="button" class="btn action-btn btn-sm editResiduoBtn" data-id="${v.id}">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                    $('#tipoResiduo tbody').html(tr);

                    // Si hay callback, lo llamamos ahora
                    if (callback) callback();
                }
            });
        }

        $(document).on('click', '.editResiduoBtn', function(e) {
            let id = $(this).data('id');
            $.get(`{{ env('APP_URL') }}/detalle-residuo/${id}`, function(response) {
                $('#residuoId').val(id);
                // Solicitar los datos para llenar los select
                $('#rotulacion').val(response.rotulacion).trigger('change');
                $('#tapa').val(response.tapa).trigger('change');
                $('#contenedores').val(response.contenedores).trigger('change');
                $('#pintura').val(response.pintura).trigger('change');

                $('#listadoResiduoModal').modal('hide');
                $('#residuoModal').modal('show');
            });
        });

        $('#search-btn').click(function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            $.get("{{ route('recoleccion.getLugarRecoleccion') }}", {
                    id: id
                },
                function(data, textStatus, jqXHR) {
                    $('#codigoPunto').val(data.id)
                    $('#bandejas').val(data.bandejas);
                    $('#puerta').val(data.puerta);
                    $('#rampa_base').val(data.rampa_base);
                    $('#rejas_cerco').val(data.rejas_cerco);
                    $('#senalitica').val(data.senalitica);
                    $('#techo').val(data.techo);
                    $('#seguros').val(data.seguros);
                    $('#panel_cartillas').val(data.panel_cartillas);
                    $('#iluminacion').val(data.iluminacion);
                    $('#ventilacion').val(data.ventilacion);
                    $('#obs').val(data.obs);

                    $('#addModal').modal('show');
                },
            );
        });

        $('#createForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this); // 'this' hace referencia al formulario completo

            // Obtener el token CSRF desde el meta tag
            var token = $('meta[name="csrf-token"]').attr('content');

            // Agregar el token CSRF al FormData si no lo está
            formData.append('_token', token);

            let url = '{{ route('recoleccion.updateLugarRecoleccion') }}';

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false, // Evita que jQuery intente establecer el contentType
                processData: false, // Evita que jQuery procese los datos
                success: function(response) {
                    $('#addModal').modal('hide');
                    $('#createForm')[0].reset();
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

        $('#residuoForm').on('submit', function(e) {
            e.preventDefault();
            let id = $('#residuoId').val();
            let url = `{{ env('APP_URL') }}/detalle-residuo/${id}`;
            let type = 'PUT';

            $.ajax({
                url: url,
                type: type,
                data: {
                    contenedores: $('#contenedores').val(),
                    tapa: $('#tapa').val(),
                    pintura: $('#pintura').val(),
                    rotulacion: $('#rotulacion').val(),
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
                    $('#residuoModal').modal('hide');
                }
            });
        });

        $(document).ready(function() {
            $("#guardarPuntoAcopio").click(function(e) {
                e.preventDefault();

                let formData = new FormData(); // Se usa FormData para incluir el archivo

                // Agregar datos al formData
                formData.append("_token", token);
                formData.append("id_recoleccion", $("#id_recoleccion").val());
                formData.append("fecha", $("#fecha").val());
                formData.append("hora", $("#hora").val());
                formData.append("orden", $("#orden").val());
                formData.append("lider", $("#lider").val());
                formData.append("vehiculo", $("#vehiculo").val());
                formData.append("observaciones", $("#observaciones").val());
                formData.append("puntoacopio", $("#puntoacopio").val());

                // Obtener el archivo de evidencia
                let evidencia = $("#evidencia")[0].files[0]; // Obtiene el archivo seleccionado
                if (evidencia) {
                    formData.append("evidencia", evidencia);
                }

                // Crear un array para los residuos
                let residuos = [];
                $("#tipoResiduo tbody tr").each(function() {
                    let tipoResiduo = $(this).find("th").text().trim();
                    let unidadMedida = $(this).find("select[name='unidad_medida']").val();
                    let cantidad = $(this).find("input[type='number']").val();

                    if (cantidad && cantidad > 0) {
                        residuos.push({
                            tipo: tipoResiduo,
                            unidad_medida: unidadMedida,
                            cantidad: cantidad
                        });
                    }
                });

                // Validar que al menos un residuo tenga cantidad válida
                if (residuos.length === 0) {
                    Swal.fire("Error", "Debe ingresar al menos un residuo con cantidad válida.", "warning");
                    return;
                }

                // Agregar los residuos al FormData como JSON
                formData.append("residuos", JSON.stringify(residuos));

                // Enviar datos al servidor mediante AJAX
                $.ajax({
                    url: "{{ route('recoleccion.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false, // No procesar datos, ya que es FormData
                    contentType: false, // No establecer el tipo de contenido, lo maneja FormData
                    dataType: "json",
                    success: function(response) {
                        Swal.fire("Éxito", "Punto de acopio guardado correctamente.", "success")
                            .then(() => {
                                location.href = "{{ route('recoleccion.index') }}";
                            });
                    },
                    error: function(xhr) {
                        Swal.fire("Error", "Hubo un problema al guardar el punto de acopio.",
                            "error");
                    }
                });
            });
        });

        let recoleccion = @json($recoleccion);

        if (recoleccion) {
            $('#orden').val(recoleccion.orden).trigger('change');
            $('#id_recoleccion').val(recoleccion.id);
            getPuntoAcopio(recoleccion.orden, function() {
                $('#puntoacopio').val(recoleccion.puntoacopio.trim()).trigger('change');
            });
            console.log(recoleccion);
            // Pasa un callback para ejecutar luego de cargar los residuos
            getResiduo(recoleccion.puntoacopio, function() {
                let residuos = @json($residuos);
                // Itera sobre cada fila de la tabla
                $('#tipoResiduo tbody tr').each(function() {
                    let tr = $(this);
                    let residuoId = tr.data('id');
                    // Busca el residuo correspondiente
                    let residuoData = residuos.find(r => r.tipo === residuoId);
                    if (residuoData) {
                        tr.find('.unidad-medida').val(residuoData.unidad_medida);
                        tr.find('.cantidad').val(residuoData.cantidad);
                    }
                });
            });

            $('#lider').val(recoleccion.lider);
            $('#vehiculo').val(recoleccion.vehiculo);
            $('#observaciones').val(recoleccion.observaciones);
            $('#fecha').val(recoleccion.fecha.trim());
            $('#hora').val(recoleccion.hora);

            if (recoleccion.evidencia) {
                let evidenciaUrl =
                    `{{ env('APP_URL') }}/storage/${recoleccion.evidencia}`; // ajusta la ruta según tu estructura
                $('#evidencia-actual').html(`
                    <a href="${evidenciaUrl}" target="_blank" class="btn btn-outline-primary btn-sm">
                        Ver evidencia actual <i class="bi bi-file-earmark-pdf-fill"></i>
                    </a>
                `);
            }
        } else {
            document.addEventListener("DOMContentLoaded", function() {
                // Obtener la fecha actual en formato YYYY-MM-DD
                let today = new Date();
                let formattedDate = today.toISOString().split("T")[0];

                // Obtener la hora actual en formato HH:MM
                let hours = today.getHours().toString().padStart(2, "0");
                let minutes = today.getMinutes().toString().padStart(2, "0");
                let formattedTime = `${hours}:${minutes}`;

                // Asignar valores a los inputs
                document.getElementById("fecha").value = formattedDate;
                document.getElementById("hora").value = formattedTime;
            });
        }
    </script>
@endsection
