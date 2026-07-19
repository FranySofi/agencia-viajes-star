<?php
// Solo aceptar solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: hoteles.php');
    exit;
}

require_once 'conexion.php';

// Validación servidor
$errores = [];

$nombre      = trim($_POST['nombre']      ?? '');
$ubicacion   = trim($_POST['ubicacion']   ?? '');
$habitaciones = $_POST['habitaciones_disponibles'] ?? '';
$tarifa       = $_POST['tarifa_noche']             ?? '';

// 1. Nombre del hotel: no vacío
if ($nombre === '') {
    $errores[] = 'El nombre del hotel es obligatorio.';
}

// 2. Ubicación: no vacía
if ($ubicacion === '') {
    $errores[] = 'La ubicación es obligatoria.';
}

// 3. Habitaciones disponibles: entero positivo
if (!is_numeric($habitaciones) || (int)$habitaciones <= 0) {
    $errores[] = 'Las habitaciones disponibles deben ser un entero mayor que cero.';
}

// 4. Tarifa por noche: número positivo
if (!is_numeric($tarifa) || (float)$tarifa <= 0) {
    $errores[] = 'La tarifa por noche debe ser un valor mayor que cero.';
}

// Si hay errores, redirigir con el primer mensaje de error
if (!empty($errores)) {
    $msg = urlencode(implode(' | ', $errores));
    header("Location: hoteles.php?error=$msg");
    exit;
}

// INSERT con sentencia preparada
try {
    $sql = "INSERT INTO hotel (nombre, ubicacion, habitaciones_disponibles, tarifa_noche)
            VALUES (:nombre, :ubicacion, :habitaciones, :tarifa)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre'       => $nombre,
        ':ubicacion'    => $ubicacion,
        ':habitaciones' => (int)   $habitaciones,
        ':tarifa'       => (float) $tarifa,
    ]);

    // POST-Redirect-GET
    header('Location: hoteles.php?ok=1');
    exit;

} catch (PDOException $e) {
    error_log('[AGENCIA] Error al insertar hotel: ' . $e->getMessage());
    $msg = urlencode('No se pudo registrar el hotel. Intente nuevamente.');
    header("Location: hoteles.php?error=$msg");
    exit;
}
