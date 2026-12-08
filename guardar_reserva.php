<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

ob_start();

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    require_once 'conexion.php';

    if (!isset($conexion) || !($conexion instanceof mysqli) || $conexion->connect_errno) {
        throw new RuntimeException('Conexión MySQL inválida en conexion.php: ' . ($conexion->connect_error ?? 'variable $conexion no definida'));
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
        exit;
    }

    $raw = file_get_contents('php://input');
    $datos = json_decode($raw, true);

    if (!is_array($datos)) {
        http_response_code(400);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'JSON inválido recibido']);
        exit;
    }

    $folio = trim($datos['folio'] ?? '');
    if ($folio === '') {
        http_response_code(400);
        ob_end_clean();
        echo json_encode(['ok' => false, 'mensaje' => 'El campo folio llegó vacío']);
        exit;
    }

    // 1. Buscar usuario por correo; si no existe, crearlo en `usuarios`
    $idUsuario  = 0;
    $buyerEmail = trim($datos['buyerEmail'] ?? '');
    $buyerName  = trim($datos['buyer'] ?? 'Cliente VIP');
    if ($buyerName === '') {
        $buyerName = 'Cliente VIP';
    }

    if ($buyerEmail === '') {
        $buyerEmail = 'cliente_' . time() . '@aura.local';
    }

    $stmtUser = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1");
    if (!$stmtUser) {
        throw new RuntimeException('Error al consultar usuarios: ' . $conexion->error);
    }
    $stmtUser->bind_param("s", $buyerEmail);
    $stmtUser->execute();
    $resUser = $stmtUser->get_result();
    if ($rowUser = $resUser->fetch_assoc()) {
        $idUsuario = (int)$rowUser['id_usuario'];
    }
    $stmtUser->close();

    if ($idUsuario <= 0) {
        $passHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $stmtInsertUser = $conexion->prepare(
            "INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES (?, ?, ?, 'cliente')"
        );
        if (!$stmtInsertUser) {
            throw new RuntimeException('Error al preparar inserción de usuario: ' . $conexion->error);
        }
        $stmtInsertUser->bind_param("sss", $buyerName, $buyerEmail, $passHash);
        if (!$stmtInsertUser->execute()) {
            $errUser = $stmtInsertUser->error;
            $stmtInsertUser->close();
            throw new RuntimeException('Error al crear usuario en BD: ' . $errUser);
        }
        $idUsuario = (int)$conexion->insert_id;
        $stmtInsertUser->close();
    }

    // 2. Resolver id_propiedad válido en `propiedades` si existe la tabla
    $idPropiedad = isset($datos['propertyId']) && is_numeric($datos['propertyId']) && (int)$datos['propertyId'] > 0
        ? (int)$datos['propertyId']
        : 1;

    $checkProp = @$conexion->prepare("SELECT id_propiedad FROM propiedades WHERE id_propiedad = ? LIMIT 1");
    if ($checkProp) {
        $checkProp->bind_param("i", $idPropiedad);
        $checkProp->execute();
        $resProp = $checkProp->get_result();
        if (!$resProp || !$resProp->fetch_assoc()) {
            $checkProp->close();
            $resAnyProp = $conexion->query("SELECT id_propiedad FROM propiedades ORDER BY id_propiedad ASC LIMIT 1");
            if ($resAnyProp && ($rowAnyProp = $resAnyProp->fetch_assoc())) {
                $idPropiedad = (int)$rowAnyProp['id_propiedad'];
            } else {
                throw new RuntimeException('No existe ninguna propiedad en la tabla propiedades para id_propiedad = ' . $idPropiedad);
            }
        } else {
            $checkProp->close();
        }
    }

    // 3. Mapear método de pago al ENUM ('tarjeta','spei','financiamiento')
    $metodoRaw = strtolower(trim($datos['method'] ?? ''));
    if (str_contains($metodoRaw, 'spei') || str_contains($metodoRaw, 'transferencia')) {
        $metodoEnum = 'spei';
    } elseif (str_contains($metodoRaw, 'hipoteca') || str_contains($metodoRaw, 'financ')) {
        $metodoEnum = 'financiamiento';
    } else {
        $metodoEnum = 'tarjeta';
    }

    // 4. Limpiar monto de reserva a DECIMAL(14,2)
    $depositoLimpio = preg_replace('/[^0-9.]/', '', (string)($datos['deposit'] ?? '0'));
    $montoReserva = is_numeric($depositoLimpio) ? (float)$depositoLimpio : 0.0;

    $sql = "INSERT INTO reservas (id_usuario, id_propiedad, folio_transaccion, metodo_pago, monto_reserva, estado)
            VALUES (?, ?, ?, ?, ?, 'confirmada')";

    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        throw new RuntimeException('Error en prepare(): ' . $conexion->error);
    }

    $stmt->bind_param("iissd", $idUsuario, $idPropiedad, $folio, $metodoEnum, $montoReserva);

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        throw new RuntimeException('Error en execute(): ' . $err);
    }

    $stmt->close();
    ob_end_clean();
    echo json_encode(['ok' => true, 'mensaje' => 'Reserva guardada en MySQL']);
} catch (Throwable $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
    ]);
}