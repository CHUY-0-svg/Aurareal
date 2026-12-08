<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido']);
    exit;
}

// Recibir datos en JSON
$datos = json_decode(file_get_contents('php://input'), true);

$nombre   = trim($datos['nombre'] ?? '');
$correo   = trim($datos['correo'] ?? '');
$telefono = trim($datos['telefono'] ?? '');
$mensaje  = trim($datos['mensaje'] ?? '');

if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || $mensaje === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'mensaje' => 'Verifica que tu nombre, correo y mensaje sean válidos.']);
    exit;
}

// 1. Guardar respaldo real en la base de datos MySQL
try {
    $stmt = $conexion->prepare("INSERT INTO contactos (nombre, correo, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $telefono, $mensaje);
    $stmt->execute();
    $stmt->close();
} catch (Exception $e) {
    error_log("Error al guardar contacto: " . $e->getMessage());
}

// 2. Enviar correo real de confirmación al correo ingresado + copia al asesor
$correo_asesor = "contacto@aurarealestate.mx"; // Cámbialo por tu correo real
$asunto = "Confirmación de Solicitud Privada - AURA Real Estate";

$cuerpo = "Hola {$nombre},\n\n"
        . "Hemos recibido tu solicitud privada en AURA Real Estate con los siguientes datos:\n"
        . "--------------------------------------------------\n"
        . "Nombre: {$nombre}\n"
        . "Correo: {$correo}\n"
        . "Teléfono: " . ($telefono !== '' ? $telefono : 'No especificado') . "\n"
        . "Mensaje:\n{$mensaje}\n"
        . "--------------------------------------------------\n\n"
        . "Un asesor privado se pondrá en contacto contigo a la brevedad.\n"
        . "AURA Real Estate";

// Nota: El remitente (From) debe pertenecer al dominio del hosting para evitar bloqueos de spam
$dominio = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dominio_limpio = preg_replace('/^www\./', '', preg_replace('/:\d+$/', '', $dominio));
$remitente = "no-reply@" . ($dominio_limpio === 'localhost' ? 'aurarealestate.mx' : $dominio_limpio);

$headers  = "From: AURA Real Estate <{$remitente}>\r\n";
$headers .= "Reply-To: {$correo}\r\n";
$headers .= "Bcc: {$correo_asesor}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$enviado = @mail($correo, $asunto, $cuerpo, $headers);

if ($enviado) {
    echo json_encode([
        'ok' => true,
        'mensaje' => "Solicitud enviada con éxito. Revisa la bandeja (o Spam) de {$correo}."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Se guardó en la base de datos, pero el servidor local no tiene SMTP activo. Súbelo al hosting o usa PHPMailer.'
    ]);
}