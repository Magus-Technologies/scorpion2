@extends('layout')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        #map {
            height: 500px;
            width: 100%;
        }
    </style>

    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">PUNTOS DE ACOPIO</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Mapa de puntos de acopio</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('puntos-acopio.index') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <input type="text" id="search-box" class="form-control" placeholder="Buscar lugar..." />
                            </div>

                            <div id="map"></div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="info-panel"
        style="position: absolute; right: 20px; top: 80px; width: 300px; height: auto; background: white; padding: 15px; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2); display: none; z-index: 999;">
        <h5 id="info-title"></h5>
        <img id="info-image" src="" alt="Imagen del lugar" style="width: 100%; border-radius: 5px;">
        <p id="info-code"></p>
        <div id="info-details"></div>
        <button onclick="closeInfoPanel()"
            style="background: red; color: white; border: none; padding: 5px 10px; cursor: pointer;">Cerrar</button>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let token = "{{ csrf_token() }}";
        var map = L.map('map').setView([-12.0464, -77.0428], 6); // Centrado en Lima

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let lugares = []; // Guardará los lugares obtenidos
        let markers = {}; // Guardará los marcadores

        // Obtener los lugares desde la API
        $.get("{{ route('puntos.renderCoordenadas') }}", function(data) {
            lugares = data;
            lugares.forEach(lugar => {
               if(lugar.lat && lugar.lon){
                let marker = L.marker([lugar.lat, lugar.lon]).addTo(map);

                // Mostrar el nombre en un popup debajo del punto
                // marker.bindPopup(`<b>${lugar.lugar}</b>`);

                // Mostrar imagen cuando pasas el mouse por encima
                marker.bindTooltip(`
                    <b>${lugar.codigo}</b><br>
                    <img src="{{ env('APP_URL') }}/storage/${lugar.image}" 
                        style="width: 100px; height: 100px; border-radius: 5px;">
                `, {
                    permanent: false,
                    direction: "top",
                    opacity: 0.9
                });

                // Guardar el marcador en el objeto para la búsqueda
                markers[lugar.descripcion.toLowerCase()] = marker;

                // Mostrar panel con detalles al hacer clic
                marker.on("click", function() {
                    showInfoPanel(lugar);
                });
               }
            });
        });

        // Evento para buscar el lugar
        $("#search-box").on("keyup", function() {
            let query = $(this).val().toLowerCase();

            if (query.length > 0 && markers[query]) {
                let marker = markers[query];
                map.setView(marker.getLatLng(), 15); // Zoom al marcador
                marker.openPopup(); // Mostrar popup
            }
        });

        function showInfoPanel(lugar) {
            // Si el lugar es una cadena, conviértelo en un objeto
            if (typeof lugar === "string") {
                lugar = JSON.parse(lugar);
            }

            $("#info-title").text(lugar.lugar);
            $("#info-image").attr("src", `{{ env('APP_URL') }}/storage/${lugar.vista}`);
            $("#info-code").text("Código: " + lugar.codigo);
            $("#info-panel").fadeIn();

            // Mostrar más detalles
            let details = `
                <p><strong>Planta:</strong> ${lugar.planta}</p>
                <p><strong>Área:</strong> ${lugar.area}</p>
                <p><strong>Clasificación:</strong> ${lugar.clasificacion}</p>
                <p><strong>Tipo de residuos:</strong> ${lugar.detalles_residuos_count}</p>
                <p><strong>Contenedores:</strong> ${lugar.detalles_residuos_sum_cantidad}</p>
                <p><strong>Observaciones:</strong> ${lugar.obs ?? '-'}</p>
            `;
            $("#info-details").html(details);
        }

        function closeInfoPanel() {
            $("#info-panel").fadeOut();
        }
    </script>
@endsection
