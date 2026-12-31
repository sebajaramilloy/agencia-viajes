<?php
declare(strict_types=1);

/** Simula la consulta al sistema externo de reservas de hoteles. */
function consultarProveedor(string $archivo): array
{
    $contenido = is_readable($archivo) ? file_get_contents($archivo) : false;
    $hoteles = $contenido === false ? null : json_decode($contenido, true);
    if (!is_array($hoteles)) {
        throw new RuntimeException('El proveedor de hoteles no respondió.');
    }
    return $hoteles;
}

/** Filtra por ciudad y calcula el precio total de la estadía. */
function buscarHoteles(array $hoteles, string $ciudad, string $entrada, string $salida): array
{
    $noches = (int) (new DateTimeImmutable($entrada))->diff(new DateTimeImmutable($salida))->days;
    $encontrados = [];
    foreach ($hoteles as $hotel) {
        if (mb_strtolower($hotel['ciudad']) === mb_strtolower($ciudad)) {
            $encontrados[] = $hotel + ['noches' => $noches, 'total' => $hotel['precioNoche'] * $noches];
        }
    }
    return $encontrados;
}

/** Devuelve un mensaje de error, o null si la estadía es válida. */
function validarEstadia(string $ciudad, string $entrada, string $salida): ?string
{
    if ($ciudad === '') {
        return 'Debes indicar una ciudad.';
    }
    foreach ([$entrada, $salida] as $fecha) {
        $valor = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        if ($valor === false || $valor->format('Y-m-d') !== $fecha) {
            return 'Las fechas no son válidas.';
        }
    }
    // El formato AAAA-MM-DD permite comparar las fechas como texto.
    return $salida > $entrada ? null : 'La salida debe ser posterior a la entrada.';
}
