<?php
$host = "localhost";
$user = "root";
$pass = ""; 
$db   = "stf_db"; // Nombre exacto solicitado

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error crítico: No se pudo conectar a stf_db -> " . $conn->connect_error);
}

// Configuración de caracteres para aceptar tildes y Ñ
$conn->set_charset("utf8mb4");
?>