<?php 
require_once __DIR__.'/../config.php';
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}


// Si el usuario ya está logueado, redirigir a la página principal
if (isset($_SESSION['usuario_id'])) {
    header("Location: /parking-app/pages/pagina_principal.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <link rel="stylesheet" href="/parking-app/assets/styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #dbeafe, #eff6ff);
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 450px;
      margin: 40px auto;
      background: #ffffff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 18px rgba(0,0,0,0.18);
      border-top: 6px solid #2563eb;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    .form-group {
      display: flex;
      flex-direction: column;
      margin-bottom: 15px;
    }
    label {
      font-weight: bold;
      margin-bottom: 5px;
    }
    input:focus, select:focus {
      border-color: #2563eb;
      outline: none;
      background: #ffffff;
    }
    input, select {
      padding: 10px;
      border-radius: 8px;
      border: 2px solid #93c5fd;
      background: #f0f9ff;
      font-size: 15px;
      transition: 0.2s;
    }
    .row {
      display: flex;
      gap: 10px;
    }
    .row .form-group {
      flex: 1;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #1e40af;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
      box-shadow: 0 3px 10px rgba(30,64,175,0.4);
    }
    button:hover {
      background: #1e3a8a;
      transform: translateY(-2px);
    }
    .link-row {
      text-align: center;
      margin-top: 15px;
    }
    .link-row a {
      color: #2563eb;
      text-decoration: none;
      font-weight: bold;
    }
    @media(max-width: 480px) {
      .container {
        margin: 15px;
        padding: 20px;
      }
      h1 {
        font-size: 1.6rem;
      }
      h2 {
        font-size: 1.1rem !important;
      }
      .row {
        flex-direction: column;
        gap: 0;
      }
      input, select {
        font-size: 14px;
      }
      button {
        font-size: 15px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>🚗 Registro de Estacionamiento</h1>
    <h2 style="text-align:center; margin-top:-10px; color:#2563eb; font-weight:600;">CBTis 189</h2>
    <form id="registerForm" method="post" action="/parking-app/actions/register_action.php">
      <div class="form-group">
        <label>Nombre de usuario (nombre completo)</label>
        <input name="nombre_usuario" required maxlength="150">
      </div>
      <div class="form-group">
        <label>Contraseña (número de control)</label>
        <input name="num_control" required maxlength="30" type="password">
      </div>
      <div class="row">
        <div class="form-group">
          <label>Semestre</label>
          <select name="semestre" required>
            <option value="">Selecciona</option>
            <option>1</option><option>2</option><option>3</option>
            <option>4</option><option>5</option><option>6</option>
          </select>
        </div>
        <div class="form-group">
          <label>Turno</label>
          <select name="turno" required>
            <option value="">Selecciona</option>
            <option>Matutino</option>
            <option>Vespertino</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Especialidad</label>
        <select name="especialidad" required>
          <option value="">Selecciona</option>
          <option>Programación</option>
          <option>Ciberseguridad</option>
          <option>Laboratorista</option>
          <option>Construcción</option>
          <option>Electrónica</option>
          <option>Contabilidad</option>
        </select>
      </div>
      <div class="row">
        <div class="form-group">
          <label>Tipo de vehículo</label>
          <select name="tipo_vehiculo" required>
            <option value="">Selecciona</option>
            <option>Camioneta</option>
            <option>Motocicleta</option>
            <option>Automóvil</option>
          </select>
        </div>
        <div class="form-group">
          <label>Matrícula</label>
          <input name="matricula" required maxlength="20">
        </div>
      </div>
      <div class="form-group">
        <label>Estado de la matrícula</label>
        <input name="estado_matricula" required maxlength="100" placeholder="Texas, Tamaulipas, CDMX...">
      </div>
      <button type="submit">Registrarse</button>
    </form>

    <div class="link-row">
      <span>¿Ya tienes una cuenta?</span>
      <br>
      <a href="/parking-app/pages/login.php">Iniciar sesión</a>
    </div>
  </div>
</body>
</html>
