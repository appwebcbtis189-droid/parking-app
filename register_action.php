<?php
require_once __DIR__ . '/../config.php';
session_start();

// Verificar que se recibieron los datos del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_usuario   = $_POST['nombre_usuario'] ?? '';
    $num_control      = $_POST['num_control'] ?? '';
    $semestre         = $_POST['semestre'] ?? '';
    $turno            = $_POST['turno'] ?? '';
    $especialidad     = $_POST['especialidad'] ?? '';
    $tipo_vehiculo    = $_POST['tipo_vehiculo'] ?? '';
    $matricula        = $_POST['matricula'] ?? '';
    $estado_matricula = $_POST['estado_matricula'] ?? '';

    // Validar campos obligatorios
    if (empty($nombre_usuario) || empty($num_control) || empty($semestre) || empty($turno) || empty($especialidad) || empty($tipo_vehiculo) || empty($matricula) || empty($estado_matricula)) {
        die("Todos los campos son obligatorios.");
    }

    // Hashear la contraseña antes de guardarla
    $password_hashed = password_hash($num_control, PASSWORD_DEFAULT);

    // Usar sentencia preparada para prevenir SQL Injection
    $stmt = $conn->prepare("INSERT INTO usuarios 
        (usuario, contrasena, semestre, turno, especialidad, tipo_vehiculo, matricula, estado_matricula)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $nombre_usuario, $password_hashed, $semestre, $turno, $especialidad, $tipo_vehiculo, $matricula, $estado_matricula);

    if ($stmt->execute()) {
        // Guardar datos en sesión
        $_SESSION['usuario_id'] = $stmt->insert_id;
        $_SESSION['nombre_usuario'] = $nombre_usuario;

        // Redirigir a la página principal
        header("Location: /parking-app/pages/pagina_principal.php");
        exit;
    } else {
        echo "Error al registrar: " . $stmt->error;
    }

    $stmt->close();
} else {
    // Si no vienen datos POST, redirigir a registro
    header("Location: /parking-app/pages/registro.php");
    exit;
}
?>

