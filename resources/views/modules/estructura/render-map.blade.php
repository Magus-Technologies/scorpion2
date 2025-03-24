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
                    <h3 class="fw-bold mb-3">LUGARES</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Mapa de lugares</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('lugares.index') }}">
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
        $.get("{{ route('lugares.renderCoordenadas') }}", function(data) {
            lugares = data;
            lugares.forEach(lugar => {
                let marker = L.marker([lugar.lat, lugar.lon])
                    .addTo(map)
                    .bindPopup(`
                <div style="text-align: center;">
                    <b><a href="#" onclick='showInfoPanel(${JSON.stringify(lugar)})'>${lugar.lugar}</a></b><br>
                    <img src="{{ env('APP_URL') }}/storage/${lugar.vista}" alt="Imagen de ${lugar.lugar}" style="width: 150px; height: auto; border-radius: 5px; margin-top: 5px;">
                    <span>${lugar.codigo}</span>    
                </div>
            `);
                markers[lugar.lugar.toLowerCase()] = marker; // Guardar en objeto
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
                <p><strong>Techo:</strong> ${lugar.techo}</p>
                <p><strong>Puerta:</strong> ${lugar.puerta}</p>
                <p><strong>Observaciones:</strong> ${lugar.obs ?? '-'}</p>
            `;
            $("#info-details").html(details);
        }

        function closeInfoPanel() {
            $("#info-panel").fadeOut();
        }
    </script>
@endsection
