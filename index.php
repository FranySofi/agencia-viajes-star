<?php
require_once 'conexion.php';

// Contar registros en cada tabla para mostrar el resumen
$counts = [];
foreach (['vuelo', 'hotel', 'reserva'] as $tabla) {
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM $tabla");
    $counts[$tabla] = (int) $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DestinosGlobales — Panel AGENCIA</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <!-- Barra de Navegación -->
  <nav class="navbar">
    <div class="nav-container">
      <a href="index.php" class="nav-logo">
        <span>✈️</span>
        <span class="logo-text">DestinosGlobales</span>
      </a>
      <ul class="nav-links">
        <li><a href="index.php"   class="nav-link active">Inicio</a></li>
        <li><a href="vuelos.php"  class="nav-link">Vuelos</a></li>
        <li><a href="hoteles.php" class="nav-link">Hoteles</a></li>
        <li><a href="reservas.php" class="nav-link">Reservas</a></li>
      </ul>
    </div>
  </nav>

  <!-- Encabezado -->
  <header class="hero-header">
    <h1>✈️ Sistema de Gestión AGENCIA</h1>
    <p>Base de datos conectada mediante PDO + PostgreSQL</p>
  </header>

  <main class="main-content">

    <!-- Resumen de la base de datos -->
    <div class="card">
      <h2>📊 Estado de la base de datos</h2>
      <div class="dashboard-grid">

        <a href="vuelos.php" class="module-card">
          <span class="icon">✈️</span>
          <h3>Vuelos registrados</h3>
          <p><strong style="font-size:1.8rem;color:var(--color-primary)">
            <?= $counts['vuelo'] ?>
          </strong> vuelos en la tabla VUELO</p>
        </a>

        <a href="hoteles.php" class="module-card">
          <span class="icon">🏨</span>
          <h3>Hoteles registrados</h3>
          <p><strong style="font-size:1.8rem;color:var(--color-primary)">
            <?= $counts['hotel'] ?>
          </strong> hoteles en la tabla HOTEL</p>
        </a>

        <a href="reservas.php" class="module-card">
          <span class="icon">📋</span>
          <h3>Reservas registradas</h3>
          <p><strong style="font-size:1.8rem;color:var(--color-primary)">
            <?= $counts['reserva'] ?>
          </strong> reservas en la tabla RESERVA</p>
        </a>

      </div>
    </div>

    <!-- Información de conexión -->
    <div class="card">
      <h2>🔌 Información de conexión</h2>
      <table>
        <thead>
          <tr>
            <th>Parámetro</th>
            <th>Valor</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Motor</td>        <td>PostgreSQL</td></tr>
          <tr><td>Extensión PHP</td><td>PDO (PHP Data Objects)</td></tr>
          <tr><td>Host</td>         <td><?= DB_HOST ?></td></tr>
          <tr><td>Puerto</td>       <td><?= DB_PORT ?></td></tr>
          <tr><td>Base de datos</td><td><?= DB_NAME ?></td></tr>
          <tr><td>Estado</td>       <td>✅ Conexión exitosa</td></tr>
        </tbody>
      </table>
    </div>

  </main>

  <footer class="main-footer">
    <p>© 2026 DestinosGlobales · Programación Web II — Tarea Semana 6 · Francisco Rodríguez</p>
  </footer>

</body>
</html>
