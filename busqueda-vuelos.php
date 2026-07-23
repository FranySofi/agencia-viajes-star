<?php
// Módulo: Búsqueda de Vuelos — Agencia de Viajes STAR
function buscarVuelos($origen, $destino, $fecha, $pasajeros) {
    if (strtotime($fecha) < strtotime('today')) {
        return ['error' => 'La fecha no puede ser anterior a hoy.'];
    }
    if ($pasajeros < 1 || $pasajeros > 9) {
        return ['error' => 'El número de pasajeros debe estar entre 1 y 9.'];
    }
    // TODO: Integrar con API real de aerolíneas (Amadeus, Sabre, etc.)
    return [
        ['vuelo'=>'LA701', 'aerolinea'=>'LATAM',       'hora'=>'08:30', 'precio'=>120000],
        ['vuelo'=>'JA205', 'aerolinea'=>'JetSMART',    'hora'=>'14:15', 'precio'=> 89000],
        ['vuelo'=>'SK312', 'aerolinea'=>'Sky Airline',  'hora'=>'19:45', 'precio'=> 95000],
    ];
}
$origen    = htmlspecialchars($_POST['origen']    ?? 'Santiago');
$destino   = htmlspecialchars($_POST['destino']   ?? '');
$fecha     = htmlspecialchars($_POST['fecha']     ?? date('Y-m-d'));
$pasajeros = (int)($_POST['pasajeros']            ?? 1);
$resultados = [];
if (!empty($destino)) {
    $resultados = buscarVuelos($origen, $destino, $fecha, $pasajeros);
}
?>