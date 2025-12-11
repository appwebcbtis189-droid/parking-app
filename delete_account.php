<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION["usuario"])) {
    header("Location: /parking-app/pages/login.php");
    exit;
}

$usuario = $_SESSION["usuario"];

$sql = "DELETE FROM usuarios WHERE nombre_usuario='$usuario'";
$conn->query($sql);

session_destroy();
header("Location: /parking-app/pages/login.php");
exit;
?>
