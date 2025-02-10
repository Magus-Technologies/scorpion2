<!DOCTYPE html>
<html>

<head>
    <title>Documento de Venta</title>
</head>

<body>
    <p>{{ $mensaje }}</p>
    <p>Puedes descargar el documento desde el siguiente enlace:</p>
    <a href="{{ $pdfPath }}">{{ $pdfPath }}</a>
    <br><br>
    <p>Saludos cordiales.</p>
</body>

</html>
