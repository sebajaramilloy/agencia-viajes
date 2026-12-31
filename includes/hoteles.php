<?php
declare(strict_types=1);

/** Simula la consulta al sistema externo de reservas de hoteles. */
function consultarProveedor(string $archivo): array
{
    return json_decode(file_get_contents($archivo), true);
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
