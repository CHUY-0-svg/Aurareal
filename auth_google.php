<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

ob_start();
session_start();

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
    $credential = trim($datos['credential'] ?? '');

    if ($credential === '') {
        http_response_code(400);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'Falta credential de Google']);
        exit;
    }

    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential);
    $jsonVerify = @file_get_contents($url);
    if ($jsonVerify === false) {
        throw new RuntimeException('No se pudo contactar a Google para validar el token');
    }

    $payload = json_decode($jsonVerify, true);
    if (!is_array($payload) || empty($payload['email']) || ($payload['email_verified'] ?? 'false') !== 'true') {
        throw new RuntimeException('Token de Google inválido o correo no verificado');
    }

    $correo = trim($payload['email']);
    $nombre = trim($payload['name'] ?? explode('@', $correo)[0]);
    if ($nombre === '') {
        $nombre = 'Usuario Google';
    }

    $stmt = $conexion->prepare("SELECT id_usuario, nombre, correo, rol FROM usuarios WHERE correo = ? LIMIT 1");
    if (!$stmt) {
        throw new RuntimeException('Error en prepare(): ' . $conexion->error);
    }
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();
    $usuario = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$usuario) {
        $passHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $stmtIns = $conexion->prepare(
            "INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES (?, ?, ?, 'cliente')"
        );
        if (!$stmtIns) {
            throw new RuntimeException('Error al preparar INSERT en usuarios: ' . $conexion->error);
        }
        $stmtIns->bind_param("sss", $nombre, $correo, $passHash);
        if (!$stmtIns->execute()) {
            $err = $stmtIns->error;
            $stmtIns->close();
            throw new RuntimeException('Error al insertar usuario de Google: ' . $err);
        }
        $nuevoId = (int)$conexion->insert_id;
        $stmtIns->close();

        $usuario = [
            'id_usuario' => $nuevoId,
            'nombre' => $nombre,
            'correo' => $correo,
            'rol' => 'cliente'
        ];
    } else {
        $usuario['id_usuario'] = (int)$usuario['id_usuario'];
    }

    $_SESSION['id_usuario'] = $usuario['id_usuario'];
    $_SESSION['usuario_correo'] = $usuario['correo'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];

    ob_end_clean();
    echo json_encode([
        'ok' => true,
        'usuario' => $usuario
    ]);
} catch (Throwable $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => $e->getMessage()
    ]);
}