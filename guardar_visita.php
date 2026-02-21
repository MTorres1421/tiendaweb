<?php
include("conexion.php");

$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];

function detectarNavegador($ua) {
    if (strpos($ua, 'Edg') !== false) {
        return 'Microsoft Edge';
    } elseif (strpos($ua, 'OPR') !== false) {
        return 'Opera';
    } elseif (strpos($ua, 'Chrome') !== false) {
        return 'Google Chrome';
    } elseif (strpos($ua, 'Firefox') !== false) {
        return 'Mozilla Firefox';
    } elseif (strpos($ua, 'Safari') !== false) {
        return 'Safari';
    } else {
        return 'Desconocido';
    }
}

$navegador = detectarNavegador($userAgent);

$sql = "INSERT INTO visitas (ip_usuario, navegador)
        VALUES ('$ip', '$navegador')";

$conn->query($sql);
?>
