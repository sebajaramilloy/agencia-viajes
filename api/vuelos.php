<?php
declare(strict_types=1);

date_default_timezone_set('America/Santiago');
require __DIR__ . '/../includes/vuelos.php';
header('Content-Type: application/json; charset=utf-8');

$origen    = trim((string) filter_input(INPUT_GET, 'origen'));
$destino   = trim((string) filter_input(INPUT_GET, 'destino'));
$fecha     = trim((string) filter_input(INPUT_GET, 'fecha'));
$pasajeros = (int) filter_input(INPUT_GET, 'pasajeros', FILTER_VALIDATE_INT);

$error = validarBusqueda($origen, $destino, $fecha, $pasajeros);
if ($error !== null) {
    http_response_code(400);
    echo json_encode(['error' => $error], JSON_UNESCAPED_UNICODE);
    exit;
}

$vuelos = json_decode(file_get_contents(__DIR__ . '/../datos/vuelos.json'), true);
$resultado = buscarVuelos($vuelos, $origen, $destino, $pasajeros);

echo json_encode(['fecha' => $fecha, 'vuelos' => $resultado], JSON_UNESCAPED_UNICODE);
