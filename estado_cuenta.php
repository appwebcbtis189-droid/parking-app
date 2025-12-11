<?php
require_once __DIR__.'/../config.php';
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>📄 Estado de cuenta</title>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(180deg, #1e3c72, #2a5298);
      margin: 0;
      padding: 0;
      color: #fff;
    }

    .container {
      max-width: 700px;
      margin: 30px auto;
      background: #ffffffdd;
      padding: 25px;
      border-radius: 15px;
      color: #000;
      box-shadow: 0px 4px 15px #00000033;
    }

    h1 {
      text-align: center;
      font-size: 28px;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 6px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 2px solid #1e3c72;
      border-radius: 10px;
      outline: none;
    }

    input[disabled] {
      background: #e3e3e3;
      color: #555;
    }

    .row {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .row .form-group {
      flex: 1;
      min-width: 150px;
    }

    button {
      width: 100%;
      background: #1e3c72;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 12px;
      font-size: 18px;
      cursor: pointer;
      transition: 0.2s;
      margin-top: 5px;
    }

    button:disabled {
      background: #9aa3b1;
      cursor: not-allowed;
    }

    button:hover:not(:disabled) {
      background: #163463;
    }

    .nav {
      margin-top: 20px;
      text-align: center;
    }

    .nav button {
      background: #2a5298;
    }

    /* Mobile */
    @media (max-width: 600px) {
      .container {
        margin: 15px;
        padding: 20px;
      }
      h1 { font-size: 24px; }
    }
  </style>

  <script src="/parking-app/assets/app.js" defer></script>
</head>

<body>
  <div class="container">

    <h1>📄 Estado de cuenta</h1>

    <form id="accountForm" method="post" action="/parking-app/actions/update_account_action.php">

      <div class="form-group">
        <label>Nombre de usuario (no editable)</label>
        <input value="<?= htmlspecialchars($u['nombre_usuario']) ?>" disabled>
      </div>

      <div class="form-group">
        <label>Contraseña (número de control, no editable)</label>
        <input value="<?= htmlspecialchars($u['num_control']) ?>" disabled>
      </div>

      <div class="row">
        <div class="form-group">
          <label>Semestre</label>
          <select name="semestre" required>
            <?php for ($i=1; $i<=6; $i++): ?>
              <option value="<?= $i ?>" <?= $u['semestre']==$i?'selected':'' ?>>
                <?= $i ?>
              </option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Turno</label>
          <select name="turno" required>
            <option <?= $u['turno']=='Matutino'?'selected':'' ?>>Matutino</option>
            <option <?= $u['turno']=='Vespertino'?'selected':'' ?>>Vespertino</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Especialidad</label>
        <select name="especialidad" <?= $especialidadBloqueada?'disabled':'' ?>>
          <?php
            $opts = ['Programación','Ciberseguridad','Laboratorista','Construcción','Electrónica','Contabilidad'];
            foreach ($opts as $opt) {
              $sel = $u['especialidad']==$opt?'selected':'';
              echo "<option $sel>$opt</option>";
            }
          ?>
        </select>
      </div>

      <div class="row">
        <div class="form-group">
          <label>Tipo de vehículo</label>
          <select name="tipo_vehiculo" required>
            <?php
              $veh = ['camioneta','motocicleta','automóvil'];
              foreach ($veh as $v) {
                $sel = $u['tipo_vehiculo']==$v?'selected':'';
                echo "<option $sel>$v</option>";
              }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Matrícula</label>
          <input name="matricula" value="<?= htmlspecialchars($u['matricula']) ?>" required maxlength="20">
        </div>
      </div>

      <div class="form-group">
        <label>Estado de la matrícula</label>
        <input name="estado_matricula" value="<?= htmlspecialchars($u['estado_matricula']) ?>" required maxlength="100">
      </div>

      <button id="btnUpdate" type="submit" disabled>Actualizar</button>
    </form>

    <script>
      enableOnChange('accountForm', 'btnUpdate');
    </script>

    <div class="nav">
      <a href="/parking-app/pages/pagina_principal.php">
        <button>🏠 Volver a principal</button>
      </a>
    </div>
  </div>
</body>
</html>
