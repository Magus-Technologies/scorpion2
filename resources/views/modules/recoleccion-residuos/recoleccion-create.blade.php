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

                            </div>
                        </div>
                        <div class="card-body">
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
                                            <option value="{{ $orden->orden_numero }}">{{ $orden->orden_numero }}</option>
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
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">TIPO DE RESIDUO</th>
                                            <th scope="col">U.M.</th>
                                            <th scope="col">CANTIDAD</th>
                                            <th scope="col">ACCIONES</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tipos as $tipo)
                                            <tr>
                                                <th scope="row">{{ $tipo->nombre }}</th>
                                                <td><select name="um" id="um" class="form-control">
                                                        @foreach ($medidas as $medida)
                                                            <option value="{{ $medida->id }}">{{ $medida->nombre }}
                                                            </option>
                                                        @endforeach
                                                    </select></td>
                                                <td><input type="number" class="form-control"></td>
                                                <td><button type="button" class="btn action-btn btn-sm">
                                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                                    </button></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="mb-3">
                                    <label for="observaciones" class="form-label">Observaciones:</label>
                                    <input class="form-control" name="observaciones" id="observaciones">
                                </div>
                            </div>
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

        $('#orden').change(function(e) {
            let codigo = $(this).val();
            e.preventDefault();
            $.get("{{ route('recoleccion.orden') }}", {
                    codigo: codigo
                },
                function(data, textStatus, jqXHR) {
                    $('#lider').val(data.lider);
                    $('#vehiculo').val(data.vehiculo);
                    let opt = '<option value="">--Elegir--</option>';
                    $.each(data.puntos, function(i, v) {
                        opt +=
                            `<option data-id="${v.codigo}" value="${v.descripcion}">${v.descripcion}</option>`;
                    });
                    $('#puntoacopio').html(opt);
                },
            );
        });

        $('#puntoacopio').change(function(e) {
            e.preventDefault();
            let id = $(this).find(':selected').data('id');
            if (id) {
                $("#search-btn").attr('data-id', id);
            }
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
    </script>
@endsection
