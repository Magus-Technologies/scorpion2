@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">VENTAS</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Solicitud de Ventas</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="table" class="display">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">Documento</th>
                                            <th class="emcabezado">Fecha V.</th>
                                            <th class="emcabezado">Cliente</th>
                                            <th class="emcabezado">Sub. Total</th>
                                            <th class="emcabezado">IGV</th>
                                            <th class="emcabezado">Total</th>
                                            <th class="emcabezado">Sunat</th>
                                            <th class="emcabezado">Estado</th>
                                            <th class="emcabezado">Detalles</th>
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

    <div class="modal fade" id="servicioModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="servicioModalLabel">Servicios</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Servicio</th>
                                    <th scope="col">Detalle</th>
                                    <th scope="col">Estado</th>
                                </tr>
                            </thead>
                            <tbody id="body_servicio">

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="ventaDetalle" tabindex="-1" aria-labelledby="ventaDetalleLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ventaDetalleLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="mensajeDocumento" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="mensajeDocumentoLabel">Servicios</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="id_venta" value="" hidden>
                    <div class="row text-start">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Enviar Por Email</label>
                                <div class="input-group mb-3">
                                    <input value="" required="" name="email" type="email"
                                        class="form-control" placeholder="ejemplo@gmail.com" id="email">
                                    <div class="input-group-prepend">
                                        <button type="submit" class="btn btn-primary send-email"><i
                                                class="fa fa-send"></i>
                                            Enviar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Enviar a Whatsapp</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">+51</span>
                                    <input type="text" class="form-control" placeholder="0000" aria-label="Username"
                                        aria-describedby="basic-addon1" id="celular">
                                    <div class="input-group-prepend">
                                        <button type="submit" class="btn btn-primary send-whatsapp"><i
                                                class="fa fa-send"></i>
                                            Enviar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        let token = "{{ csrf_token() }}";

        var tabla = $('#table').DataTable({
            responsive: false,
            "ajax": {
                "url": '{{ route('ventas.getAll') }}',
                "data": function(d) {
                    d.empresa = $('#empresa').val(); // Obtener valor de Empresa
                    d.estado = $('#estado').val(); // Obtener valor de Estado
                    d.fecha_range = $('#daterange').val(); // Obtener rango de fechas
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
                    "data": "sn_v",
                    "render": function(data, type, row) {
                        return `<a href="{{ env('APP_URL') }}/ventas/pdf/${row.id_coti}" target="_blank">${data}</a>`;
                    }
                },
                {
                    "data": "fecha_emision"
                },
                {
                    "data": "datos_cl"
                },
                {
                    "data": "subtotal"
                },
                {
                    "data": "igv_v"
                },
                {
                    "data": "total"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        if(row.enviado_sunat == 1){
                            return '<span class=" badge bg-success">Enviado</span>';
                        }else{
                            return `<span class="badge bg-warning">Pendiente</span> 
                            <i data-venta="${row.cod_v}" class="btn-send-sunat btn-sm btn btn-info bi bi-send-arrow-up-fill"></i>`;
                        }
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return '<span class="badge bg-success">Normal</span>'
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        let buttons ='';

                        buttons += `<span id="129-nom-xml" style="display: none">-</span><button data-venta="${row.id_coti}" type="button" class="btn-send-fac btn btn-sm btn-success"><i class="bi bi-send-arrow-up-fill"></i></button> `;

                        if(row.nombre_xml){
                            buttons += `<a href="{{env('APP_URL')}}/xml_sunat/${row.nombre_xml}.xml" target="_blank" class="btn btn-sm btn-info" alt="ver archivo XML" title="ver archivo XML"> <i class=""></i>XML</a>  `;
                        }

                        if(row.enviado_sunat == 1){
                            buttons += `<a href="{{env('APP_URL')}}/cdrs/R-${row.nombre_xml}.zip" target="_blank" class="btn btn-sm btn-success" alt="Ver CDR" title="Ver CDR"> <i class="fa fa-file-zip"></i>CDR</a> `;
                        }
                       
                        buttons += `<button type="button" data-venta="${row.cod_v}" class="btn btn-sm btn-primary btn-detalle-vent" id="detalleVentaA" alt="Ver Detalle" title="Ver Detalle"><i class="bi bi-list-task"></i></button>`;

                        buttons += `<button type="button" data-venta="${row.cod_v}" class="btn-anular-vent btn btn-sm btn-danger" alt="Anular Venta" title="Anular Venta"><i class="bi bi-archive-fill"></i></button>`;

                        buttons += `<a href="{{ env('APP_URL') }}/ventas/generar/${row.id_coti}/1" type="button" data-venta="129" class="btn-editar-venta btn btn-sm btn-warning" alt="btn-editar-venta" title="Editar"><i class="bi bi-pencil-square"></i></a>`;
                        return buttons;
                    }
                },

            ]
        });

        $(document).ready(function() {
            $(document).on('click', '.aprobarCotizacion', function(e) {
                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea generar la Venta?",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Aceptar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `{{ env('APP_URL') }}/ventas/generar/${id}`;
                    }
                });

            });

            $(document).on('click', '.servicios-btn', function(e) {
                let id = $(this).data('id');
                $.get("{{ env('APP_URL') }}/cotizacion/servicio/" + id,
                    function(data, textStatus, jqXHR) {
                        let tbody = '';
                        $.each(data, function(i, v) {
                            tbody += `<tr>`;
                            tbody += `<td>${v.nombre}</td>`;
                            tbody += `<td>${v.descripcion}</td>`;
                            tbody += `<td>${v.estado == 1 ? 'Activo' : 'Anulado' }</td>`;
                            tbody += `</tr>`;
                        });
                        $('#body_servicio').html(tbody);
                        $('#servicioModal').modal('show');
                    },
                );
            });
        });

        $(document).on('click', '.btn-detalle-vent', function(e) {
            let id = $(this).data('venta');
            $.get("{{ env('APP_URL') }}/ventas/get/detalle/" + id,
                function(data, textStatus, jqXHR) {
                    $html = '';
                    $html += `Fecha: ${data.venta.fecha_emision}<br>`;
                    $html += `Documento: ${data.venta.serie} - ${data.venta.numero}<br>`;
                    $html += `Cliente: ${data.cliente.ruc} - ${data.cliente.razon_social}<br>`;
                    $html += `Total: ${data.venta.total}<br>`;

                    $html += `<table class="table">`;
                    $html += `<tr>`;
                    $html += `<th>Cantidad</th>`;
                    $html += `<th>Cod</th>`;
                    $html += `<th>Producto</th>`;
                    $html += `<th>Precio</th>`;
                    $html += `</tr>`;
                    $.each(data.detalle, function(i, v) {
                        $html += `<tr>`;
                        $html += `<td>1</td>`;
                        $html += `<td>${v.id_servicio}</td>`;
                        $html += `<td>${v.nombre}</td>`;
                        $html += `<td>${v.costo}</td>`;
                        $html += `</tr>`;
                    });

                    $html += `</table>`;
                    $('#ventaDetalle .modal-body').html($html);
                    $('#ventaDetalleLabel').html(`Detalle de Venta ${id}`);
                    $('#ventaDetalle').modal('show');
                },
            );
        });

        $(document).on('click', '.btn-send-fac', function(e) {
            let id = $(this).data('venta');
            $('#id_venta').val(id);
            $('#mensajeDocumento').modal('show');
        });

        $(document).on('click', '.send-whatsapp', function(e) {
            e.preventDefault();

            let celular = $('#celular').val();
            let idVenta = $('#id_venta').val();
            let link = `{{ env('APP_URL') }}/ventas/pdf/${idVenta}`;

            let mensaje =
                `Por la presente, le hacemos llegar nuestros saludos cordiales y agradecemos su preferencia por nuestros servicios. Enseguida, ponemos a su disposición el documento de venta para su consideración: ${link}`;

            let url = `https://wa.me/51${celular}?text=${encodeURIComponent(mensaje)}`;

            window.open(url, '_blank');
        });

        $(document).on('click', '.send-email', function(e) {
            e.preventDefault();

            let email = $('#email').val();
            let idVenta = $('#id_venta').val();

            if (!email || !idVenta) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    text: 'Por favor, ingresa un correo válido y asegúrate de tener un ID de venta.',
                });
                return;
            }

            Swal.fire({
                title: 'Enviando correo...',
                text: 'Por favor, espera mientras se envía el documento.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '{{ env('APP_URL') }}/ventas/enviar-email',
                type: 'POST',
                data: {
                    email: email,
                    id: idVenta,
                    _token: token
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Correo enviado!',
                        text: 'El correo se ha enviado correctamente.',
                    });
                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un problema al enviar el correo. Inténtalo nuevamente.',
                    });
                }
            });
        });
    </script>
@endsection
