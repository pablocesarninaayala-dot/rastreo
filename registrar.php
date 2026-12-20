<?php

header('Content-Type: application/json; charset=utf-8');

$ipReal = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
$fecha = (new DateTime())->format('Y-m-d H:i:s');
$linea = sprintf(
    "%s | ip_vpn_o_red=%s\n",
    $fecha,
    $ipReal
);
$archivo = __DIR__ . DIRECTORY_SEPARATOR . 'ips.txt';

$resultado = file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);

if ($resultado === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'No se pudo guardar la IP']);
    exit;
}

echo json_encode(['ok' => true]);
