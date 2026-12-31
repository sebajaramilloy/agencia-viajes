<?php
// Ejecutar con: php tests/vuelos_test.php
declare(strict_types=1);

date_default_timezone_set('America/Santiago');
require __DIR__ . '/../includes/vuelos.php';

function comprobar(string $caso, bool $condicion): void
{
    echo ($condicion ? 'OK    ' : 'FALLA ') . $caso . PHP_EOL;
    if (!$condicion) {
        exit(1);
    }
}

$vuelos = json_decode(file_get_contents(__DIR__ . '/../datos/vuelos.json'), true);
$manana = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
$ayer   = (new DateTimeImmutable('yesterday'))->format('Y-m-d');

$lima = buscarVuelos($vuelos, 'santiago', 'LIMA', 1);
comprobar('Encuentra vuelos sin distinguir mayúsculas', count($lima) === 2);
comprobar('Ordena por precio', $lima[0]['codigo'] === 'AV205');
comprobar('Descarta vuelos sin cupos suficientes', count(buscarVuelos($vuelos, 'Santiago', 'Lima', 5)) === 1);
comprobar('Acepta una búsqueda válida', validarBusqueda('Santiago', 'Lima', $manana, 1) === null);
comprobar('Rechaza una fecha pasada', validarBusqueda('Santiago', 'Lima', $ayer, 1) !== null);
comprobar('Rechaza una fecha inexistente', validarBusqueda('Santiago', 'Lima', '2027-02-30', 1) !== null);
comprobar('Rechaza origen igual a destino', validarBusqueda('Lima', 'lima', $manana, 1) !== null);
