<?php
require_once __DIR__.'/../config.php';
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Traer las últimas 10 actividades
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Actividad</title>

  <!-- Hacer compatible con móviles -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Estilos personalizados -->
  <style>
    body {
      background: #f4f6f9;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background: white;
      padding: 20px;
      margin-top: 20px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.15);
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      font-size: 30px;
      margin-bottom: 15px;
    }

    h2 {
      color: #34495e;
      border-left: 6px solid #3498db;
      padding-left: 10px;
      margin-top: 25px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      font-weight: bold;
      color: #333;
    }

    input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-top: 5px;
      font-size: 15px;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #3498db;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.2s;
    }

    button:hover {
      background: #2980b9;
    }

    .btn-red {
      background: #e74c3c;
    }
    .btn-red:hover {
      background: #c0392b;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 12px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background: #3498db;
      color: white;
      font-size: 15px;
    }

    tr:nth-child(even) {
      background: #f2f2f2;
    }

    .nav {
      margin-top: 25px;
      text-align: center;
    }

    .nav a button {
      width: auto;
      padding: 12px 20px;
      margin-top: 10px;
      background: #2ecc71;
    }
    .nav a button:hover {
      background: #27ae60;
    }

    /* RESPONSIVE */
    @media (max-width: 600px) {
      .container {
        padding: 15px;
      }
      table {
        font-size: 13px;
      }
      h1 {
        font-size: 24px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>📅 Actividad del Usuario</h1>

    <!-- REGISTRAR ASISTENCIA -->
    <h2>✔ Registrar asistencia</h2>
    <form method="post" action="/parking-app/actions/attendance_action.php" class="actions">
      <div class="form-group">
        <label>Fecha</label>
        <input type="date" name="fecha" required>
      </div>
      <button type="submit">Registrar asistencia</button>
    </form>

    <!-- REGISTRAR LLEGADA -->
    <h2>🚗 Registrar llegada</h2>
    <form method="post" action="/parking-app/actions/arrival_action.php" class="actions">
      <div class="form-group">
        <label>Fecha</label>
        <input type="date" name="fecha" required>
      </div>
      <div class="form-group">
        <label>Hora de llegada</label>
        <input type="time" name="hora_llegada" required>
      </div>
      <button type="submit">Registrar llegada</button>
    </form>

    <!-- REGISTRAR SALIDA -->
    <h2>🚘 Registrar salida</h2>
    <form method="post" action="/parking-app/actions/departure_action.php" class="actions">
      <div class="form-group">
        <label>Fecha</label>
        <input type="date" name="fecha" required>
      </div>
      <div class="form-group">
        <label>Hora de salida</label>
        <input type="time" name="hora_salida" required>
      </div>
      <button type="submit">Registrar salida</button>
    </form>

    <!-- TABLA DE REGISTROS -->
    <h2>📊 Últimos registros</h2>
    <table>
      <thead>
        <tr>
          <th>Fecha</th>
          <th>Asistencia</th>
          <th>Llegada</th>
          <th>Salida</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['fecha']) ?></td>
          <td><?= $r['asistio'] ? '✔ Sí' : '❌ No' ?></td>
          <td><?= htmlspecialchars($r['hora_llegada'] ?? '-') ?></td>
          <td><?= htmlspecialchars($r['hora_salida'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="nav">
      <a href="/parking-app/pages/pagina_principal.php"><button>🏠 Volver a principal</button></a>
    </div>
  </div>
</body>
</html>
