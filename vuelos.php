<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vuelos — DestinosGlobales</title>
  <link rel="stylesheet" href="styles.css">

  <script>
    function validarFormularioVuelo() {
      let valido = true;

      // Limpiar mensajes de error previos
      document.querySelectorAll('.form-error').forEach(el => el.style.display = 'none');

      // 1. Origen: no vacío
      const origen = document.getElementById('origen').value.trim();
      if (origen === '') {
        mostrarError('error-origen', 'El campo Origen es obligatorio.');
        valido = false;
      }

      // 2. Destino: no vacío y diferente de origen
      const destino = document.getElementById('destino').value.trim();
      if (destino === '') {
        mostrarError('error-destino', 'El campo Destino es obligatorio.');
        valido = false;
      } else if (destino.toLowerCase() === origen.toLowerCase()) {
        mostrarError('error-destino', 'El destino debe ser diferente al origen.');
        valido = false;
      }

      // 3. Fecha: no vacía y no anterior a hoy
      const fecha = document.getElementById('fecha').value;
      if (fecha === '') {
        mostrarError('error-fecha', 'Debe seleccionar una fecha de vuelo.');
        valido = false;
      } else {
        const hoy  = new Date();
        hoy.setHours(0, 0, 0, 0);
        const fVuelo = new Date(fecha + 'T00:00:00');
        if (fVuelo < hoy) {
          mostrarError('error-fecha', 'La fecha del vuelo no puede ser anterior a hoy.');
          valido = false;
        }
      }

      // 4. Plazas disponibles: entero positivo
      const plazas = parseInt(document.getElementById('plazas_disponibles').value, 10);
      if (isNaN(plazas) || plazas <= 0) {
        mostrarError('error-plazas', 'Las plazas disponibles deben ser un número entero mayor que cero.');
        valido = false;
      }

      // 5. Precio: número positivo
      const precio = parseFloat(document.getElementById('precio').value);
      if (isNaN(precio) || precio <= 0) {
        mostrarError('error-precio', 'El precio debe ser un valor mayor que cero.');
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

  <!-- Barra de Navegación -->
  <nav class="navbar">
    <div class="nav-container">
      <a href="index.php" class="nav-logo">
        <span>✈️</span>
        <span class="logo-text">DestinosGlobales</span>
      </a>
      <ul class="nav-links">
        <li><a href="index.php"    class="nav-link">Inicio</a></li>
        <li><a href="vuelos.php"   class="nav-link active">Vuelos</a></li>
        <li><a href="hoteles.php"  class="nav-link">Hoteles</a></li>
        <li><a href="reservas.php" class="nav-link">Reservas</a></li>
      </ul>
    </div>
  </nav>

  <header class="hero-header">
    <h1>✈️ Gestión de Vuelos</h1>
    <p>Registra nuevos vuelos en la base de datos AGENCIA</p>
  </header>

  <main class="main-content">

    <?php
    if (isset($_GET['ok'])) {
        echo '<div class="alert alert-success">✅ Vuelo registrado correctamente en la base de datos.</div>';
    } elseif (isset($_GET['error'])) {
        $msg = htmlspecialchars(urldecode($_GET['error']));
        echo "<div class=\"alert alert-error\">❌ Error al registrar el vuelo: $msg</div>";
    }
    ?>

    <!-- ── Formulario HTML para registrar un vuelo ───────────── -->
    <div class="card">
      <h2>➕ Registrar nuevo vuelo</h2>

      <form action="procesar_vuelo.php"
            method="post"
            onsubmit="return validarFormularioVuelo()">

        <div class="form-row">
          <div class="form-group">
            <label for="origen">Ciudad de origen</label>
            <input type="text" id="origen" name="origen"
                   placeholder="Ej: Santiago" maxlength="100">
            <span id="error-origen" class="form-error"></span>
          </div>
          <div class="form-group">
            <label for="destino">Ciudad de destino</label>
            <input type="text" id="destino" name="destino"
                   placeholder="Ej: Buenos Aires" maxlength="100">
            <span id="error-destino" class="form-error"></span>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="fecha">Fecha de vuelo</label>
            <input type="date" id="fecha" name="fecha"
                   min="<?= date('Y-m-d') ?>">
            <span id="error-fecha" class="form-error"></span>
          </div>
          <div class="form-group">
            <label for="plazas_disponibles">Plazas disponibles</label>
            <input type="number" id="plazas_disponibles" name="plazas_disponibles"
                   placeholder="Ej: 180" min="1" step="1">
            <span id="error-plazas" class="form-error"></span>
          </div>
        </div>

        <div class="form-group" style="max-width:300px">
          <label for="precio">Precio por persona (USD)</label>
          <input type="number" id="precio" name="precio"
                 placeholder="Ej: 150.00" min="0.01" step="0.01">
          <span id="error-precio" class="form-error"></span>
        </div>

        <button type="submit" class="btn btn-primary">
          ✈️ Guardar vuelo
        </button>
      </form>
    </div>

    <!-- ── Tabla con todos los vuelos registrados (SELECT simple) -->
    <div class="card">
      <h2>📋 Vuelos registrados en la tabla VUELO</h2>
      <?php
      require_once 'conexion.php';
      $stmt = $pdo->query(
          "SELECT id_vuelo, origen, destino, fecha,
                  plazas_disponibles, precio
             FROM vuelo
            ORDER BY fecha ASC, id_vuelo ASC"
      );
      $vuelos = $stmt->fetchAll();
      if (count($vuelos) === 0):
      ?>
        <div class="alert alert-info">No hay vuelos registrados. Usa el formulario para agregar el primero.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Origen</th>
              <th>Destino</th>
              <th>Fecha</th>
              <th>Plazas</th>
              <th>Precio (USD)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($vuelos as $v): ?>
            <tr>
              <td><?= $v['id_vuelo'] ?></td>
              <td><?= htmlspecialchars($v['origen'])  ?></td>
              <td><?= htmlspecialchars($v['destino']) ?></td>
              <td><?= htmlspecialchars($v['fecha'])   ?></td>
              <td><?= $v['plazas_disponibles'] ?></td>
              <td>$<?= number_format($v['precio'], 2) ?></td>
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
