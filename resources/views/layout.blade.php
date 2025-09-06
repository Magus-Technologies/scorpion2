<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Scorpion</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/modules.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<style>
    .card-stats {
        cursor: pointer;
    }

    tbody {
        text-align: center;
    }
</style>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('include.sidebar')
        <!-- End Sidebar -->

        <div class="main-panel">
            <!-- navbar -->
            @include('include.navbar')
            <!-- End navbar -->

            <!-- Content -->
            @yield('content')
            <!-- End Content -->

            <!-- Footer -->
            @include('include.footer')
            <!-- End Footer -->
        </div>
    </div>
</body>
<script>
    document.getElementById('plantaList').addEventListener('change', function() {
        const plantaId = this.value;

        // Enviar el valor seleccionado mediante AJAX
        fetch('{{env('APP_URL')}}/cambiar-planta', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content')
                },
                body: JSON.stringify({
                    planta_id: plantaId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Planta cambiada con éxito');
                    location.reload();
                } else {
                    console.error('Error al cambiar la planta');
                }
            })
            .catch(error => {
                console.error('Error en la solicitud AJAX:', error);
            });
    });
</script>

</html>
