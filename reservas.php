<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservas — DestinosGlobales</title>
  <link rel="stylesheet" href="styles.css">

  <script>
    function validarFormularioReserva() {
      let valido = true;
      document.querySelectorAll('.form-error').forEach(el => el.style.display = 'none');

      // 1. ID cliente: entero positivo
      const cliente = parseInt(
        document.getElementById('id_cliente').value, 10
      );
      if (isNaN(cliente) || cliente <= 0) {
        mostrarError('error-cliente',
          'El número de cliente debe ser un entero mayor que cero.');
        valido = false;
      }

      // 2. Fecha de reserva: no vacía
      const fecha = document.getElementById('fecha_reserva').value;
      if (fecha === '') {
        mostrarError('error-fecha', 'La fecha de reserva es obligatoria.');
        valido = false;
      }

      // 3. Debe seleccionar al menos vuelo o hotel (o ambos)
      const vuelo = document.getElementById('id_vuelo').value;
      const hotel = document.getElementById('id_hotel').value;
      if (vuelo === '' && hotel === '') {
        mostrarError('error-vuelo',
          'Debe seleccionar al menos un vuelo o un hotel para la reserva.');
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
        <li><a href="hoteles.php"  class="nav-link">Hoteles</a></li>
        <li><a href="reservas.php" class="nav-link active">Reservas</a></li>
      </ul>
    </div>
  </nav>

  <header class="hero-header">
    <h1>📋 Gestión de Reservas</h1>
    <p>Reservas turísticas combinadas de vuelo y alojamiento</p>
  </header>

  <main class="main-content">

    <?php
    require_once 'conexion.php';

    if (isset($_GET['ok'])) {
        echo '<div class="alert alert-success">✅ Reserva registrada correctamente en la base de datos.</div>';
    } elseif (isset($_GET['error'])) {
        $msg = htmlspecialchars(urldecode($_GET['error']));
        echo "<div class=\"alert alert-error\">❌ Error al registrar la reserva: $msg</div>";
    }

    // SELECT dinámicos para vuelos y hoteles
    $vuelos  = $pdo->query(
        "SELECT id_vuelo, origen, destino, fecha FROM vuelo ORDER BY fecha ASC"
    )->fetchAll();

    $hoteles = $pdo->query(
        "SELECT id_hotel, nombre, ubicacion FROM hotel ORDER BY nombre ASC"
    )->fetchAll();
    ?>

    <!-- ── Formulario para registrar una reserva ─────────────────────── -->
    <div class="card">
      <h2>➕ Registrar nueva reserva</h2>

      <form action="procesar_reserva.php"
            method="post"
            onsubmit="return validarFormularioReserva()">

        <div class="form-row">
          <div class="form-group">
            <label for="id_cliente">N° de cliente</label>
            <input type="number" id="id_cliente" name="id_cliente"
                   placeholder="Ej: 1001" min="1" step="1">
            <span id="error-cliente" class="form-error"></span>
          </div>
          <div class="form-group">
            <label for="fecha_reserva">Fecha de reserva</label>
            <input type="date" id="fecha_reserva" name="fecha_reserva"
                   value="<?= date('Y-m-d') ?>">
            <span id="error-fecha" class="form-error"></span>
          </div>
        </div>

        <div class="form-row">
          <!-- SELECT dinámico: vuelos disponibles (poblado desde la BD) -->
          <div class="form-group">
            <label for="id_vuelo">Vuelo (opcional)</label>
            <select id="id_vuelo" name="id_vuelo">
              <option value="">— Sin vuelo —</option>
              <?php foreach ($vuelos as $v): ?>
              <option value="<?= $v['id_vuelo'] ?>">
                #<?= $v['id_vuelo'] ?> · <?= htmlspecialchars($v['origen']) ?>
                → <?= htmlspecialchars($v['destino']) ?>
                (<?= $v['fecha'] ?>)
              </option>
              <?php endforeach; ?>
            </select>
            <span id="error-vuelo" class="form-error"></span>
          </div>

          <!-- SELECT dinámico: hoteles disponibles (poblado desde la BD) -->
          <div class="form-group">
            <label for="id_hotel">Hotel (opcional)</label>
            <select id="id_hotel" name="id_hotel">
              <option value="">— Sin hotel —</option>
              <?php foreach ($hoteles as $h): ?>
              <option value="<?= $h['id_hotel'] ?>">
                #<?= $h['id_hotel'] ?> · <?= htmlspecialchars($h['nombre']) ?>
                — <?= htmlspecialchars($h['ubicacion']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">
          📋 Registrar reserva
        </button>
      </form>
    </div>

    <!-- ── Tabla con todas las reservas registradas (JOIN) ─────────────── -->
    <div class="card">
      <h2>📋 Reservas registradas</h2>
      <?php
      // LEFT JOIN: id_vuelo e id_hotel pueden ser NULL
      $stmt = $pdo->query(
          "SELECT r.id_reserva,
                  r.id_cliente,
                  r.fecha_reserva,
                  v.origen, v.destino, v.fecha AS fecha_vuelo,
                  h.nombre AS hotel, h.ubicacion
             FROM reserva r
             LEFT JOIN vuelo  v ON r.id_vuelo = v.id_vuelo
             LEFT JOIN hotel  h ON r.id_hotel = h.id_hotel
            ORDER BY r.id_reserva ASC"
      );
      $reservas = $stmt->fetchAll();
      ?>

      <?php if (count($reservas) === 0): ?>
        <div class="alert alert-info">No hay reservas registradas. Usa el formulario para agregar la primera.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Cliente</th>
              <th>Fecha reserva</th>
              <th>Vuelo</th>
              <th>Fecha vuelo</th>
              <th>Hotel</th>
              <th>Ubicación</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reservas as $r): ?>
            <tr>
              <td><?= $r['id_reserva']   ?></td>
              <td><?= $r['id_cliente']   ?></td>
              <td><?= $r['fecha_reserva'] ?></td>
              <td>
                <?php if ($r['origen']): ?>
                  <?= htmlspecialchars($r['origen']) ?> → <?= htmlspecialchars($r['destino']) ?>
                <?php else: ?>
                  <span style="color:var(--color-muted)">—</span>
                <?php endif; ?>
              </td>
              <td><?= $r['fecha_vuelo'] ?? '<span style="color:var(--color-muted)">—</span>' ?></td>
              <td><?= $r['hotel']     ? htmlspecialchars($r['hotel'])     : '<span style="color:var(--color-muted)">—</span>' ?></td>
              <td><?= $r['ubicacion'] ? htmlspecialchars($r['ubicacion']) : '<span style="color:var(--color-muted)">—</span>' ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>

    <!-- ── Consulta SQL avanzada: hoteles con más de 2 reservas ─────────── -->
    <div class="card">
      <h2>🔍 Hoteles con más de 2 reservas (JOIN + GROUP BY + HAVING)</h2>

      <p style="margin-bottom:1rem;font-size:.92rem;color:var(--color-muted)">
        Consulta que combina las tablas <strong>HOTEL</strong> y <strong>RESERVA</strong>
        usando <code>JOIN</code>, agrupa por hotel con <code>GROUP BY</code> y filtra
        únicamente aquellos con más de 2 reservas registradas usando <code>HAVING COUNT</code>.
      </p>

      <!-- Bloque de código SQL para referencia visual -->
      <div class="sql-block">
SELECT h.nombre, h.ubicacion, COUNT(r.id_reserva) AS total_reservas<br>
FROM hotel h<br>
JOIN reserva r ON h.id_hotel = r.id_hotel<br>
GROUP BY h.id_hotel, h.nombre, h.ubicacion<br>
HAVING COUNT(r.id_reserva) &gt; 2<br>
ORDER BY total_reservas DESC;
      </div>

      <?php
      // JOIN + GROUP BY + HAVING COUNT > 2
      $stmt = $pdo->query(
          "SELECT h.nombre,
                  h.ubicacion,
                  COUNT(r.id_reserva) AS total_reservas
             FROM hotel  h
             JOIN reserva r ON h.id_hotel = r.id_hotel
            GROUP BY h.id_hotel, h.nombre, h.ubicacion
           HAVING COUNT(r.id_reserva) > 2
            ORDER BY total_reservas DESC"
      );
      $resultado = $stmt->fetchAll();
      ?>

      <?php if (count($resultado) === 0): ?>
        <div class="alert alert-info">
          Ningún hotel tiene más de 2 reservas todavía. Agrega más reservas para ver resultados aquí.
        </div>
      <?php else: ?>
        <div class="query-result">
          Hoteles encontrados: <span class="query-highlight"><?= count($resultado) ?></span>
          — son los alojamientos con mayor demanda en el sistema.
        </div>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>Hotel</th>
                <th>Ubicación</th>
                <th>Total de reservas</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($resultado as $fila): ?>
              <tr>
                <td><strong><?= htmlspecialchars($fila['nombre']) ?></strong></td>
                <td><?= htmlspecialchars($fila['ubicacion']) ?></td>
                <td style="text-align:center">
                  <span class="query-highlight"><?= $fila['total_reservas'] ?></span>
                </td>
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
