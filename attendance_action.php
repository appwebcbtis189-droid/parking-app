<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION["usuario"])) exit;

$usuario = $_SESSION["usuario"];
$dia = $_POST["dia_asistencia"];

$sql = "INSERT INTO asistencia (usuario, dia) VALUES ('$usuario', '$dia')";
$conn->query($sql);

header("Location: /parking-app/pages/activity.php");
exit;
?>
