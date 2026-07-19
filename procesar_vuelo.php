<?php
// Solo aceptar solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: vuelos.php');
    exit;
}

require_once 'conexion.php';

// Validación servidor
$errores = [];

$origen  = trim($_POST['origen']  ?? '');
$destino = trim($_POST['destino'] ?? '');
$fecha   = trim($_POST['fecha']   ?? '');
$plazas  = $_POST['plazas_disponibles'] ?? '';
$precio  = $_POST['precio']             ?? '';

// 1. Origen y destino: no vacíos
if ($origen  === '') $errores[] = 'El campo Origen es obligatorio.';
if ($destino === '') $errores[] = 'El campo Destino es obligatorio.';
if (strtolower($origen) === strtolower($destino) && $origen !== '') {
    $errores[] = 'El destino debe ser diferente al origen.';
}

// 2. Fecha: formato AAAA-MM-DD y no anterior a hoy
if ($fecha === '') {
    $errores[] = 'La fecha del vuelo es obligatoria.';
} elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    $errores[] = 'El formato de fecha no es válido.';
} elseif ($fecha < date('Y-m-d')) {
    $errores[] = 'La fecha del vuelo no puede ser anterior a hoy.';
}

// 3. Plazas: entero positivo
if (!is_numeric($plazas) || (int)$plazas <= 0) {
    $errores[] = 'Las plazas disponibles deben ser un entero mayor que cero.';
}

// 4. Precio: número positivo con hasta dos decimales
if (!is_numeric($precio) || (float)$precio <= 0) {
    $errores[] = 'El precio debe ser un número mayor que cero.';
}

// Si hay errores, redirigir con el primer mensaje de error
if (!empty($errores)) {
    $msg = urlencode(implode(' | ', $errores));
    header("Location: vuelos.php?error=$msg");
    exit;
}

// INSERT con sentencia preparada
try {
    $sql = "INSERT INTO vuelo (origen, destino, fecha, plazas_disponibles, precio)
            VALUES (:origen, :destino, :fecha, :plazas, :precio)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':origen'  => $origen,
        ':destino' => $destino,
        ':fecha'   => $fecha,
        ':plazas'  => (int) $plazas,
        ':precio'  => (float) $precio,
    ]);

    // POST-Redirect-GET
    header('Location: vuelos.php?ok=1');
    exit;

} catch (PDOException $e) {
    error_log('[AGENCIA] Error al insertar vuelo: ' . $e->getMessage());
    $msg = urlencode('No se pudo registrar el vuelo. Intente nuevamente.');
    header("Location: vuelos.php?error=$msg");
    exit;
}
