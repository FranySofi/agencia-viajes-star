<?php
// Solo aceptar solicitudes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reservas.php');
    exit;
}

require_once 'conexion.php';

// Validación servidor
$errores = [];

$id_cliente    = $_POST['id_cliente']    ?? '';
$fecha_reserva = trim($_POST['fecha_reserva'] ?? '');
$id_vuelo      = $_POST['id_vuelo']      ?? '';
$id_hotel      = $_POST['id_hotel']      ?? '';

// 1. ID cliente: entero positivo
if (!is_numeric($id_cliente) || (int)$id_cliente <= 0) {
    $errores[] = 'El número de cliente debe ser un entero mayor que cero.';
}

// 2. Fecha de reserva: formato válido
if ($fecha_reserva === '') {
    $errores[] = 'La fecha de reserva es obligatoria.';
} elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_reserva)) {
    $errores[] = 'El formato de fecha de reserva no es válido.';
}

// 3. Al menos vuelo o hotel
if ($id_vuelo === '' && $id_hotel === '') {
    $errores[] = 'Debe seleccionar al menos un vuelo o un hotel para la reserva.';
}

// 4. Si se especificó id_vuelo, verificar que exista en la tabla vuelo
if ($id_vuelo !== '') {
    if (!is_numeric($id_vuelo) || (int)$id_vuelo <= 0) {
        $errores[] = 'El vuelo seleccionado no es válido.';
    } else {
        $chk = $pdo->prepare("SELECT 1 FROM vuelo WHERE id_vuelo = :id");
        $chk->execute([':id' => (int)$id_vuelo]);
        if (!$chk->fetchColumn()) {
            $errores[] = 'El vuelo seleccionado no existe en la base de datos.';
        }
    }
}

// 5. Si se especificó id_hotel, verificar que exista en la tabla hotel
if ($id_hotel !== '') {
    if (!is_numeric($id_hotel) || (int)$id_hotel <= 0) {
        $errores[] = 'El hotel seleccionado no es válido.';
    } else {
        $chk = $pdo->prepare("SELECT 1 FROM hotel WHERE id_hotel = :id");
        $chk->execute([':id' => (int)$id_hotel]);
        if (!$chk->fetchColumn()) {
            $errores[] = 'El hotel seleccionado no existe en la base de datos.';
        }
    }
}

// Si hay errores, redirigir con mensaje
if (!empty($errores)) {
    $msg = urlencode(implode(' | ', $errores));
    header("Location: reservas.php?error=$msg");
    exit;
}

// INSERT con sentencia preparada
try {
    $sql = "INSERT INTO reserva (id_cliente, fecha_reserva, id_vuelo, id_hotel)
            VALUES (:id_cliente, :fecha_reserva, :id_vuelo, :id_hotel)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_cliente'    => (int) $id_cliente,
        ':fecha_reserva' => $fecha_reserva,
        ':id_vuelo'      => ($id_vuelo !== '') ? (int) $id_vuelo : null,
        ':id_hotel'      => ($id_hotel !== '') ? (int) $id_hotel : null,
    ]);

    // POST-Redirect-GET
    header('Location: reservas.php?ok=1');
    exit;

} catch (PDOException $e) {
    error_log('[AGENCIA] Error al insertar reserva: ' . $e->getMessage());
    $msg = urlencode('No se pudo registrar la reserva. Intente nuevamente.');
    header("Location: reservas.php?error=$msg");
    exit;
}
