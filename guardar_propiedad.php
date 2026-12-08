<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

ob_start();

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    require_once __DIR__ . '/conexion.php';

    if (!isset($conexion) || !($conexion instanceof mysqli) || $conexion->connect_errno) {
        throw new RuntimeException('Conexión MySQL inválida en conexion.php');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
        exit;
    }

    $datos = json_decode(file_get_contents('php://input'), true);
    if (!is_array($datos)) {
        http_response_code(400);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'JSON inválido']);
        exit;
    }

    $titulo = trim($datos['titulo'] ?? '');
    $tipo = trim($datos['tipo'] ?? '');
    $ubicacion = trim($datos['ubicacion'] ?? '');
    $imagenPrincipal = trim($datos['imagen_principal'] ?? '');
    $descripcion = trim($datos['descripcion'] ?? '');

    $tiposValidos = ['Villa', 'Penthouse', 'Terreno', 'Mansion', 'Departamento'];
    if ($titulo === '' || $ubicacion === '' || $imagenPrincipal === '' || !in_array($tipo, $tiposValidos, true)) {
        http_response_code(400);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'Revisa título, tipo, ubicación e imagen']);
        exit;
    }

    $precio = (float)($datos['precio'] ?? 0);
    $habitaciones = max(0, (int)($datos['habitaciones'] ?? 0));
    $banos = max(0.0, (float)($datos['banos'] ?? 0));
    $metrosCuadrados = max(0, (int)($datos['metros_cuadrados'] ?? 0));

    if ($precio <= 0 || $metrosCuadrados <= 0) {
        http_response_code(400);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'Precio y m² deben ser mayores a 0']);
        exit;
    }

    $sql = "INSERT INTO propiedades
            (titulo, tipo, precio, ubicacion, habitaciones, banos, metros_cuadrados, imagen_principal, descripcion, estado)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'disponible')";

    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        throw new RuntimeException('Error en prepare(): ' . $conexion->error);
    }

    $stmt->bind_param(
        "ssdsidiss",
        $titulo,
        $tipo,
        $precio,
        $ubicacion,
        $habitaciones,
        $banos,
        $metrosCuadrados,
        $imagenPrincipal,
        $descripcion
    );

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        throw new RuntimeException('Error en execute(): ' . $err);
    }

    $nuevoId = (int)$conexion->insert_id;
    $stmt->close();

    ob_end_clean();
    echo json_encode(['ok' => true, 'mensaje' => 'Propiedad guardada', 'id_propiedad' => $nuevoId]);
} catch (Throwable $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')']);
}