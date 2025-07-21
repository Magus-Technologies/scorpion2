<?php

if (!function_exists('numeroALetras')) {
    function numeroALetras($numero, $moneda = 'Soles')
    {
        $unidad = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        $decena = ['', 'DIEZ', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        $centena = ['', 'CIEN', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];
        $especiales = [
            11 => 'ONCE',
            12 => 'DOCE',
            13 => 'TRECE',
            14 => 'CATORCE',
            15 => 'QUINCE',
            16 => 'DIECISÉIS',
            17 => 'DIECISIETE',
            18 => 'DIECIOCHO',
            19 => 'DIECINUEVE'
        ];

        $numEntero = intval($numero); // Parte entera
        $numDecimal = round(($numero - $numEntero) * 100); // Parte decimal

        function convertir($n, $unidad, $decena, $centena, $especiales)
        {
            if ($n == 0) return 'CERO';
            if ($n < 10) return $unidad[$n];
            if ($n < 20) return $especiales[$n];
            if ($n < 100) {
                return $decena[intval($n / 10)] . ($n % 10 > 0 ? ' Y ' . $unidad[$n % 10] : '');
            }
            if ($n < 1000) {
                return ($n == 100 ? 'CIEN' : $centena[intval($n / 100)]) . ($n % 100 > 0 ? ' ' . convertir($n % 100, $unidad, $decena, $centena, $especiales) : '');
            }
            if ($n < 1000000) {
                return ($n < 2000 ? 'MIL' : convertir(intval($n / 1000), $unidad, $decena, $centena, $especiales) . ' MIL') . ($n % 1000 > 0 ? ' ' . convertir($n % 1000, $unidad, $decena, $centena, $especiales) : '');
            }
            if ($n < 1000000000000) {
                return ($n < 2000000 ? 'UN MILLÓN' : convertir(intval($n / 1000000), $unidad, $decena, $centena, $especiales) . ' MILLONES') . ($n % 1000000 > 0 ? ' ' . convertir($n % 1000000, $unidad, $decena, $centena, $especiales) : '');
            }
        }

        $enteroEnLetras = convertir($numEntero, $unidad, $decena, $centena, $especiales);
        $decimalesEnLetras = sprintf('%02d', $numDecimal);

        return $enteroEnLetras . " CON " . $decimalesEnLetras . "/100 " . strtoupper($moneda);
    }
}

if (!function_exists('agregarCerosIzquierda')) {
    /**
     * Agregar ceros a la izquierda de un número.
     *
     * @param int|string $numero Número a completar con ceros.
     * @param int $cantidadDigitos Número total de dígitos que se desea.
     * @return string Número con ceros a la izquierda.
     */
    function agregarCerosIzquierda($numero, $cantidadDigitos = 8)
    {
        return str_pad($numero, $cantidadDigitos, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('formatJsonXml')) {
    function formatJsonXml($venta, $cliente, $productos, $costo_unitario)
    {
        $documento =  $venta->id_tido == 1 ? "boleta" : "factura";
        $forma_pago =  $venta->id_tipo_pago == 1 ? "contado" : "credito";
        $numeroSinCeros = ltrim($venta->numero, '0');
        $empresa = formatString($cliente->razon_social);
        $data = [
            "endpoint" => "beta", // beta o production | beta es para pruebas
            "documento" => $documento, // factura o boleta
            "empresa" => [
                "ruc" => 20489629551,
                "usuario" => "MODDATOS",
                "clave" => "moddatos",
                "razon_social" => "SCORPION EMPRESA INDIVIDUAL DE RESPONSABILIDAD LIMITADA",
                "direccion" => "CAL. NAZARENAS NRO. 13 P.J. COLUMNA PASCO",
                "ubigeo" => "190113",
                "distrito" => "pasco",
                "provincia" => "pasco",
                "departamento" => "yanacancha"
            ],
            "total" => $costo_unitario,
            "moneda" => "PEN", // PEN o USD
            "serie" => $venta->serie,
            "numero" => "$numeroSinCeros",
            "fecha_emision" => "$venta->fecha_emision",
            "fecha_vencimiento" => "$venta->fecha_vencimiento", // si es a credito es la fecha de la ultima cuota
            "forma_pago" => "$forma_pago", // contado o credito
            "cuotas_credito" => [],
            "cliente" => [
                "num_doc" => (int) $cliente->ruc,
                "rzn_social" => "$empresa",
                "direccion" => "$cliente->direccion",
            ],
        ];
        foreach ($productos as $producto) {
            $data['detalles'][] = [
                "cod_producto" => (string)$producto->id_servicio, // código como id del producto
                "cod_sunat" => '', // opcional si el producto no tiene código sunat dejar string vacío
                "unidad" => 'NIU', // unidad de medida, NIU es genérico, puede ser KL, Gr, entre otros
                "descripcion" => $producto->descripcion,
                "cantidad" => 1,
                "precio" => (float)$producto->costo
            ];
        }
        return json_encode($data);
    }
}

if (!function_exists('formatoFecha')) {
    function formatJsonFacturaBoleta($nombre_documento, $contenido_documento)
    {
        $data = [
            "endpoint" => "beta",
            "ruc" => 20489629551,
            "usuario" => "MODDATOS",
            "clave" => "moddatos",
            "nombre_documento" => $nombre_documento,
            "contenido_documento" => $contenido_documento
        ];

        return json_encode($data);
    }
}

if (!function_exists('formatString')) {
    function formatString($string)
    {
        $replace = [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'Á' => 'A',
            'É' => 'E',
            'Í' => 'I',
            'Ó' => 'O',
            'Ú' => 'U',
            'ñ' => 'n',
            'Ñ' => 'N'
        ];

        return strtr($string, $replace);
    }
}

if (!function_exists('fechaFormateada')) {
    function fechaFormateada()
    {
        $meses = [
            '01' => 'ENE',
            '02' => 'FEB',
            '03' => 'MAR',
            '04' => 'ABR',
            '05' => 'MAY',
            '06' => 'JUN',
            '07' => 'JUL',
            '08' => 'AGO',
            '09' => 'SEP',
            '10' => 'OCT',
            '11' => 'NOV',
            '12' => 'DIC'
        ];

        $dia = date('d');
        $mes = $meses[date('m')];
        $anio = date('Y');

        return $dia . $mes . $anio;
    }
}

if(!function_exists('normalizarTipoResiduoNew')) {
    function normalizarTipoResiduoNew($tipo)
    {
        $tipo = strtolower($tipo); // minúsculas
        $tipo = iconv('UTF-8', 'ASCII//TRANSLIT', $tipo); // quita tildes
        $tipo = preg_replace('/[^a-z0-9]/', '', $tipo); // quita espacios y símbolos
        return $tipo;
    }
}
