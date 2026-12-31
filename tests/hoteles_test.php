<?php
// Ejecutar con: php tests/hoteles_test.php
declare(strict_types=1);

require __DIR__ . '/../includes/hoteles.php';

function comprobar(string $caso, bool $condicion): void
{
    echo ($condicion ? 'OK    ' : 'FALLA ') . $caso . PHP_EOL;
    if (!$condicion) {
        exit(1);
    }
}

$hoteles = consultarProveedor(__DIR__ . '/../datos/hoteles.json');
$lima = buscarHoteles($hoteles, 'lima', '2027-03-01', '2027-03-04');
comprobar('Encuentra los hoteles de la ciudad', count($lima) === 2);
comprobar('Calcula el total de la estadía', $lima[0]['total'] === 186000);
comprobar('Acepta una estadía válida', validarEstadia('Lima', '2027-03-01', '2027-03-04') === null);
comprobar('Rechaza una salida anterior a la entrada', validarEstadia('Lima', '2027-03-04', '2027-03-01') !== null);

$fallo = false;
try {
    consultarProveedor('archivo_inexistente.json');
} catch (RuntimeException $e) {
    $fallo = true;
}
comprobar('Avisa cuando el proveedor no responde', $fallo);
