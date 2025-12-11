<?php
require_once __DIR__ . '/../config.php';
session_start();   // Necesario para usar $_SESSION

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST["nombre_usuario"];
    $pass   = $_POST["num_control"];

    // Consulta segura usando prepare
    $sql = $conn->prepare("SELECT id, nombre_usuario 
                           FROM usuarios 
                           WHERE nombre_usuario = ? 
                           AND contrasena = ?");
    $sql->bind_param("ss", $nombre, $pass);
    $sql->execute();
    $res = $sql->get_result();

    if ($res->num_rows === 1) {

        $fila = $res->fetch_assoc();

        // Guardar datos necesarios en sesión
        $_SESSION["usuario_id"]     = $fila["id"];
        $_SESSION["nombre_usuario"] = $fila["nombre_usuario"];

        header("Location: /parking-app/pages/pagina_principal.php");
        exit;

    } else {
        echo "Datos incorrectos";
    }
}
?>
