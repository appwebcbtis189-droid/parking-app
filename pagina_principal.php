<?php
require_once __DIR__.'/../config.php';
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /parking-app/pages/login.php");
    exit;
}

// Datos del usuario
$u = [
    'nombre_usuario' => $_SESSION['nombre_usuario']
];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página principal</title>
  <link rel="stylesheet" href="/parking-app/assets/styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #dbeafe, #eff6ff);
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 500px;
      margin: 40px auto;
      background: #ffffff;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
      border-top: 6px solid #2563eb;
      text-align: center;
    }
    h1 { margin-bottom: 10px; font-size: 1.9rem; }
    h2 { color: #2563eb; margin-top: -5px; font-weight: 600; }
    .small { margin-bottom: 20px; color: #555; }
    .nav { display: flex; flex-direction: column; gap: 12px; }

    button {
      width: 100%;
      padding: 12px;
      background: #2563eb;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 3px 10px rgba(30,64,175,0.3);
    }
    button:hover { background: #1e3a8a; transform: translateY(-2px); }
    .btn-danger { background: #dc2626; box-shadow: 0 3px 10px rgba(220,38,38,0.3); }
    .btn-danger:hover { background: #b91c1c; }

    a { text-decoration: none; }

    @media(max-width: 480px) {
      .container { margin: 15px; padding: 20px; }
      h1 { font-size: 1.6rem; }
      button { font-size: 15px; padding: 10px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>👋 Hola, <?= htmlspecialchars($u['nombre_usuario']) ?></h1>
    <h2>CBTis 189</h2>
    <p class="small">Selecciona una opción:</p>

    <div class="nav">
      <!-- Cerrar sesión -->
      <form action="/parking-app/actions/logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
      </form>

      <!-- Eliminar cuenta -->
      <form action="/parking-app/actions/delete_account.php" method="post" onsubmit="return confirm('¿Estás seguro de eliminar tu cuenta?');">
        <button type="submit" class="btn-danger">Eliminar la cuenta</button>
      </form>

      <!-- Actividad -->
      <a href="/parking-app/pages/actividad.php"><button type="button">Actividad</button></a>

      <!-- Estado de la cuenta -->
      <a href="/parking-app/pages/estado_cuenta.php"><button type="button">Estado de la cuenta</button></a>
    </div>
  </div>
</body>
</html>
