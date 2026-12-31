<?php
declare(strict_types=1);

require __DIR__ . '/../includes/hoteles.php';
header('Content-Type: application/json; charset=utf-8');

$ciudad  = trim((string) filter_input(INPUT_GET, 'ciudad'));
$entrada = trim((string) filter_input(INPUT_GET, 'entrada'));
$salida  = trim((string) filter_input(INPUT_GET, 'salida'));

$error = validarEstadia($ciudad, $entrada, $salida);
if ($error !== null) {
    http_response_code(400);
    echo json_encode(['error' => $error], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $hoteles = consultarProveedor(__DIR__ . '/../datos/hoteles.json');
    echo json_encode(['hoteles' => buscarHoteles($hoteles, $ciudad, $entrada, $salida)], JSON_UNESCAPED_UNICODE);
} catch (RuntimeException $e) {
    http_response_code(503);
    echo json_encode(['error' => 'La búsqueda de hoteles no está disponible. Intenta más tarde.'], JSON_UNESCAPED_UNICODE);
}
