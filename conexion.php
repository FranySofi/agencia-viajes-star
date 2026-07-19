<?php
// Parámetros de conexión
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'agencia');
define('DB_USER', 'postgres');
define('DB_PASS', '23jpr861');

try {
    // DSN para PostgreSQL
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME);

    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

} catch (PDOException $e) {
    error_log('[AGENCIA] ' . $e->getMessage());
    http_response_code(503);
    die('<p style="color:red;font-family:Arial;padding:20px;">No se pudo conectar a la base de datos.</p>');
}
