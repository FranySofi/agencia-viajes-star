<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hoteles — DestinosGlobales</title>
  <link rel="stylesheet" href="styles.css">

  <script>
    function validarFormularioHotel() {
      let valido = true;
      document.querySelectorAll('.form-error').forEach(el => el.style.display = 'none');

      // 1. Nombre del hotel
      const nombre = document.getElementById('nombre').value.trim();
      if (nombre === '') {
        mostrarError('error-nombre', 'El nombre del hotel es obligatorio.');
        valido = false;
      }

      // 2. Ubicación
      const ubicacion = document.getElementById('ubicacion').value.trim();
      if (ubicacion === '') {
        mostrarError('error-ubicacion', 'La ubicación es obligatoria.');
        valido = false;
      }

      // 3. Habitaciones disponibles: entero positivo
      const habitaciones = parseInt(
        document.getElementById('habitaciones_disponibles').value, 10
      );
      if (isNaN(habitaciones) || habitaciones <= 0) {
        mostrarError('error-habitaciones',
          'Las habitaciones disponibles deben ser un entero mayor que cero.');
        valido = false;
      }

      // 4. Tarifa por noche: positivo
      const tarifa = parseFloat(
        document.getElementById('tarifa_noche').value
      );
      if (isNaN(tarifa) || tarifa <= 0) {
        mostrarError('error-tarifa',
          'La tarifa por noche debe ser un valor mayor que cero.');
        valido = false;
      }

      return valido;
    }

    function mostrarError(id, mensaje) {
      const el = document.getElementById(id);
      if (el) { el.textContent = mensaje; el.style.display = 'block'; }
    }
  </script>
</head>
<body>

  <nav class="navbar">
    <div class="nav-container">
      <a href="index.php" class="nav-logo">
        <span>✈️</span>
        <span class="logo-text">DestinosGlobales</span>
      </a>
      <ul class="nav-links">
        <li><a href="index.php"    class="nav-link">Inicio</a></li>
        <li><a href="vuelos.php"   class="nav-link">Vuelos</a></li>
        <li><a href="hoteles.php"  class="nav-link active">Hoteles</a></li>
        <li><a href="reservas.php" class="nav-link">Reservas</a></li>
      </ul>
    </div>
  </nav>

  <header class="hero-header">
    <h1>🏨 Gestión de Hoteles</h1>
    <p>Registra nuevos hoteles en la base de datos AGENCIA</p>
  </header>

  <main class="main-content">

    <?php
    if (isset($_GET['ok'])) {
        echo '<div class="alert alert-success">✅ Hotel registrado correctamente en la base de datos.</div>';
    } elseif (isset($_GET['error'])) {
        $msg = htmlspecialchars(urldecode($_GET['error']));
        echo "<div class=\"alert alert-error\">❌ Error al registrar el hotel: $msg</div>";
    }
    ?>

    <!-- ── Formulario HTML para registrar un hotel ───────────── -->
    <div class="card">
      <h2>➕ Registrar nuevo hotel</h2>

      <form action="procesar_hotel.php"
            method="post"
            onsubmit="return validarFormularioHotel()">

        <div class="form-row">
          <div class="form-group">
            <label for="nombre">Nombre del hotel</label>
            <input type="text" id="nombre" name="nombre"
                   placeholder="Ej: Hotel Gran Pacífico" maxlength="100">
            <span id="error-nombre" class="form-error"></span>
          </div>
          <div class="form-group">
            <label for="ubicacion">Ubicación (ciudad, país)</label>
            <input type="text" id="ubicacion" name="ubicacion"
                   placeholder="Ej: Buenos Aires, Argentina" maxlength="200">
            <span id="error-ubicacion" class="form-error"></span>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="habitaciones_disponibles">Habitaciones disponibles</label>
            <input type="number" id="habitaciones_disponibles"
                   name="habitaciones_disponibles"
                   placeholder="Ej: 45" min="1" step="1">
            <span id="error-habitaciones" class="form-error"></span>
          </div>
          <div class="form-group">
            <label for="tarifa_noche">Tarifa por noche (USD)</label>
            <input type="number" id="tarifa_noche" name="tarifa_noche"
                   placeholder="Ej: 120.00" min="0.01" step="0.01">
            <span id="error-tarifa" class="form-error"></span>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">
          🏨 Guardar hotel
        </button>
      </form>
    </div>

    <!-- ── Tabla con todos los hoteles registrados (SELECT simple) -->
    <div class="card">
      <h2>📋 Hoteles registrados en la tabla HOTEL</h2>
      <?php
      require_once 'conexion.php';
      $stmt = $pdo->query(
          "SELECT id_hotel, nombre, ubicacion,
                  habitaciones_disponibles, tarifa_noche
             FROM hotel
            ORDER BY nombre ASC"
      );
      $hoteles = $stmt->fetchAll();
      if (count($hoteles) === 0):
      ?>
        <div class="alert alert-info">No hay hoteles registrados. Usa el formulario para agregar el primero.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>Ubicación</th>
              <th>Habitaciones</th>
              <th>Tarifa/noche (USD)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hoteles as $h): ?>
            <tr>
              <td><?= $h['id_hotel'] ?></td>
              <td><?= htmlspecialchars($h['nombre'])   ?></td>
              <td><?= htmlspecialchars($h['ubicacion']) ?></td>
              <td><?= $h['habitaciones_disponibles'] ?></td>
              <td>$<?= number_format($h['tarifa_noche'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

  </main>

  <footer class="main-footer">
    <p>© 2026 DestinosGlobales · Programación Web II — Tarea Semana 6</p>
  </footer>

</body>
</html>
