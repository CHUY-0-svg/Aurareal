<?php


$servidor = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$servidor = strtolower(preg_replace('/:\d+$/', '', $servidor));

$es_local = in_array($servidor, ['localhost', '127.0.0.1', '[::1]'])
    || preg_match('/^(192\.168\.\d+\.\d+|10\.\d+\.\d+\.\d+|172\.(1[6-9]|2\d|3[01])\.\d+\.\d+)$/', $servidor);

if ($es_local) {
   
    $host       = 'localhost';
    $usuario    = 'root';
    $contrasena = '';
    $base_datos = 'aura_real_estate';
} else {
    
    $host       = 'alumnos2125.pruebastemp.com';
    $usuario    = 'diacompu_alumnos21226';
    $contrasena = 'Alumnos_212#2026';
    $base_datos = 'diacompu_cbt212';
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli($host, $usuario, $contrasena, $base_datos);
    $conexion->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    $entorno = $es_local ? 'local' : 'hosting';
    exit("Error de conexión con la base de datos ($entorno). Verifica credenciales, nombre de BD y servicio MySQL.");
}