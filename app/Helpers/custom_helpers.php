<?php

if (!function_exists('numeroALetras')) {
    function numeroALetras($numero, $moneda = 'Soles') {
        $unidad = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        $decena = ['', 'DIEZ', 'VEINTE', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        $centena = ['', 'CIEN', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];
        $especiales = [
            11 => 'ONCE', 12 => 'DOCE', 13 => 'TRECE', 14 => 'CATORCE', 
            15 => 'QUINCE', 16 => 'DIECISÉIS', 17 => 'DIECISIETE', 
            18 => 'DIECIOCHO', 19 => 'DIECINUEVE'
        ];

        $numEntero = intval($numero); // Parte entera
        $numDecimal = round(($numero - $numEntero) * 100); // Parte decimal

        function convertir($n, $unidad, $decena, $centena, $especiales) {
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
    function agregarCerosIzquierda($numero, $cantidadDigitos = 8) {
        return str_pad($numero, $cantidadDigitos, '0', STR_PAD_LEFT);
    }
}

