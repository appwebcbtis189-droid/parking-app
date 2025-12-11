<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION["usuario"])) exit;

$usuario = $_SESSION["usuario"];

$sem = $_POST["semestre"];
$turno = $_POST["turno"];
$esp = $_POST["especialidad"];

$sql = "UPDATE usuarios SET 
        semestre='$sem', turno='$turno', especialidad='$esp'
        WHERE nombre_usuario='$usuario'";

$conn->query($sql);

header("Location: /parking-app/pages/account.php");
exit;
?>
