<?php require_once __DIR__.'/../config.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio de sesión</title>
  <link rel="stylesheet" href="/parking-app/assets/styles.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #dbeafe, #eff6ff);
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 430px;
      margin: 40px auto;
      background: #ffffff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 18px rgba(0,0,0,0.18);
      border-top: 6px solid #2563eb;
    }
    h1 {
      text-align: center;
      font-size: 1.9rem;
      margin-bottom: 10px;
    }
    h2 {
      text-align: center;
      margin-top: -5px;
      color: #2563eb;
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
    input {
      padding: 10px;
      border-radius: 8px;
      border: 2px solid #93c5fd;
      background: #f0f9ff;
      font-size: 15px;
      transition: 0.2s;
    }
    input:focus {
      border-color: #2563eb;
      outline: none;
      background: #ffffff;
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

    /* Responsive */
    @media(max-width: 480px) {
      .container {
        margin: 15px;
        padding: 20px;
      }
      h1 {
        font-size: 1.6rem;
      }
      input {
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
    <h1>🔐 Inicio de sesión</h1>
    <h2>CBTis 189</h2>

    <form method="post" action="/parking-app/actions/login_action.php">
      <div class="form-group">
        <label>Usuario (nombre completo)</label>
        <input name="nombre_usuario" required>
      </div>
      <div class="form-group">
        <label>Contraseña (número de control)</label>
        <input name="num_control" required type="password">
      </div>
      <button type="submit">Iniciar sesión</button>
    </form>

    <div class="link-row">
      <span>¿No tienes una cuenta?</span>
      <br>
      <a href="/parking-app/pages/registro.php">Registrarse</a>
    </div>
  </div>
</body>
</html>
