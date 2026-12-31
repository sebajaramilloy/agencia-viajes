<?php
declare(strict_types=1);

require __DIR__ . '/../includes/hoteles.php';
header('Content-Type: application/json; charset=utf-8');

$ciudad  = trim((string) filter_input(INPUT_GET, 'ciudad'));
$entrada = trim((string) filter_input(INPUT_GET, 'entrada'));
$salida  = trim((string) filter_input(INPUT_GET, 'salida'));

$hoteles = consultarProveedor(__DIR__ . '/../datos/hoteles.json');

echo json_encode(['hoteles' => buscarHoteles($hoteles, $ciudad, $entrada, $salida)], JSON_UNESCAPED_UNICODE);
