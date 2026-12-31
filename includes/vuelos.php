<?php
declare(strict_types=1);

/** Devuelve los vuelos con cupos suficientes, del más barato al más caro. */
function buscarVuelos(array $vuelos, string $origen, string $destino, int $pasajeros): array
{
    $encontrados = array_filter($vuelos, fn(array $v): bool =>
        mb_strtolower($v['origen']) === mb_strtolower($origen)
        && mb_strtolower($v['destino']) === mb_strtolower($destino)
        && $v['cupos'] >= $pasajeros
    );

    usort($encontrados, fn(array $a, array $b): int => $a['precio'] <=> $b['precio']);

    return $encontrados;
}

/** Devuelve un mensaje de error, o null si la búsqueda es válida. */
function validarBusqueda(string $origen, string $destino, string $fecha, int $pasajeros): ?string
{
    if ($origen === '' || $destino === '' || $fecha === '') {
        return 'Debes completar origen, destino y fecha.';
    }
    if (mb_strtolower($origen) === mb_strtolower($destino)) {
        return 'El origen y el destino deben ser distintos.';
    }
    $fechaVuelo = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
    if ($fechaVuelo === false || $fechaVuelo->format('Y-m-d') !== $fecha) {
        return 'La fecha no es válida.';
    }
    if ($fechaVuelo < new DateTimeImmutable('today')) {
        return 'La fecha del vuelo no puede estar en el pasado.';
    }
    if ($pasajeros < 1 || $pasajeros > 9) {
        return 'La cantidad de pasajeros debe estar entre 1 y 9.';
    }
    return null;
}
