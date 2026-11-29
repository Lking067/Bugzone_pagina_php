
<?php

/**
 * Conexión PDO de BUGZONE con MySQL.
 */

$host = getenv('DB_HOST') ?: '127.0.0.1';
$base = getenv('DB_NAME') ?: 'bugzone';
$usuario = getenv('DB_USER') ?: 'root';
$contrasena = getenv('DB_PASS') ?: '';

try {

    $conexion = new PDO(
        "mysql:host={$host};dbname={$base};charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $error) {

    error_log(
        'Error de conexión MySQL de BUGZONE: ' . $error->getMessage()
    );

    throw new RuntimeException(
        'No se pudo conectar con MySQL.',
        0,
        $error
    );

}

return $conexion;
