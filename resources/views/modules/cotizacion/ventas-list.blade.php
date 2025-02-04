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
                    "data": "sn_v"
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
                        return `<span class="badge bg-warning">Pendiente</span> 
                        <i data-venta="${row.cod_v}" class="btn-send-sunat btn-sm btn btn-info bi bi-send-arrow-up-fill"></i>`;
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
                        return `<span id="129-nom-xml" style="display: none">-</span><button data-venta="129" type="button" class="btn-send-fac btn btn-sm btn-success"><i class="bi bi-send-arrow-up-fill"></i></button> 
                        <a hidden="" href="https://lencika.com/files/facturacion/xml/20602281761/-.xml" target="_blank" class="btn btn-sm btn-info" alt="ver archivo XML" title="ver archivo XML"> <i class=""></i>XML</a> 
                        <a hidden="" href="https://lencika.com/files/facturacion/cdr/20602281761/R--.zip" target="_blank" class="btn btn-sm btn-success" alt="Ver CDR" title="Ver CDR"> <i class="fa fa-file-zip"></i>CDR</a> 
                        <button type="button" data-venta="${row.cod_v}" class="btn btn-sm btn-primary btn-detalle-vent" id="detalleVentaA" alt="Ver Detalle" title="Ver Detalle"><i class="bi bi-list-task"></i></button> 
                        <button type="button" data-venta="129" class="btn-anular-vent btn btn-sm btn-danger" alt="Anular Venta" title="Anular Venta"><i class="bi bi-archive-fill"></i></button> 
                        <a href="{{ env('APP_URL') }}/ventas/generar/${row.id_coti}/1" type="button" data-venta="129" class="btn-editar-venta btn btn-sm btn-warning" alt="btn-editar-venta" title="Editar"><i class="bi bi-pencil-square"></i></a>`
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
    </script>
@endsection
