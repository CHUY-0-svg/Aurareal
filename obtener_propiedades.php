<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/conexion.php';

    if (!isset($conexion) || !($conexion instanceof mysqli) || $conexion->connect_errno) {
        throw new RuntimeException('Conexión MySQL inválida en conexion.php: ' . ($conexion->connect_error ?? 'variable $conexion no definida'));
    }

    $sql = "SELECT id_propiedad, titulo, tipo, precio, ubicacion, habitaciones, banos, metros_cuadrados, imagen_principal, descripcion, estado
            FROM propiedades
            ORDER BY id_propiedad ASC";

    $resultado = $conexion->query($sql);
    if (!$resultado) {
        throw new RuntimeException('Error al consultar propiedades: ' . $conexion->error);
    }

    $propiedades = [];
    while ($fila = $resultado->fetch_assoc()) {
        $propiedades[] = [
            'id_propiedad' => (int)$fila['id_propiedad'],
            'titulo' => $fila['titulo'],
            'tipo' => $fila['tipo'],
            'precio' => (float)$fila['precio'],
            'ubicacion' => $fila['ubicacion'],
            'habitaciones' => (int)$fila['habitaciones'],
            'banos' => (float)$fila['banos'],
            'metros_cuadrados' => (int)$fila['metros_cuadrados'],
            'imagen_principal' => $fila['imagen_principal'],
            'descripcion' => $fila['descripcion'] ?? '',
            'estado' => $fila['estado'] ?? 'disponible'
        ];
    }

    echo json_encode([
        'ok' => true,
        'propiedades' => $propiedades
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
    ], JSON_UNESCAPED_UNICODE);
}