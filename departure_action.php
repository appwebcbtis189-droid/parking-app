<?php
require_once __DIR__ . '/../config.php';

$usuario = $_SESSION["usuario"];
$hora = $_POST["hora_salida"];

$sql = "UPDATE asistencia SET hora_salida='$hora' 
        WHERE usuario='$usuario' ORDER BY id DESC LIMIT 1";

$conn->query($sql);
header("Location: /parking-app/pages/activity.php");
exit;
?>
