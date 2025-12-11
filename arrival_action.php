<?php
require_once __DIR__ . '/../config.php';

$usuario = $_SESSION["usuario"];
$hora = $_POST["hora_llegada"];

$sql = "UPDATE asistencia SET hora_llegada='$hora' 
        WHERE usuario='$usuario' ORDER BY id DESC LIMIT 1";

$conn->query($sql);
header("Location: /parking-app/pages/activity.php");
exit;
?>
