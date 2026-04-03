<?php
include 'db.php';

// --- CONFIGURACIÓN DE SEGURIDAD ---
$PALABRA_SECRETA_AUTORIZADA = "MESOA2026"; 

$nombre   = $_POST['nombre'];
$correo   = $_POST['correo'];
$pass     = $_POST['password'];
$palabra_ingresada = $_POST['palabra_maestra'];

// 1. Validar Palabra Clave
if ($palabra_ingresada !== $PALABRA_SECRETA_AUTORIZADA) {
    echo "<script>
        alert('ERROR: La Palabra Clave es incorrecta.');
        window.location.href='registro_usuario.php';
    </script>";
    exit();
}

// 2. Encriptar la contraseña
$pass_encriptada = password_hash($pass, PASSWORD_BCRYPT);

// 3. Insertar en la Base de Datos
$sql = "INSERT INTO usuarios (nombre_completo, correo, password, rol) 
        VALUES ('$nombre', '$correo', '$pass_encriptada', 'usuario')";

if ($conn->query($sql) === TRUE) {
    // MENSAJE PERSONALIZADO DE BIENVENIDA
    echo "<script>
        alert('¡Excelente! Bienvenido(a) " . $nombre . " a STF - Sistema de Transcripción de Folio.');
        window.location.href='login.php';
    </script>";
} else {
    echo "Error en la base de datos: " . $conn->error;
}

$conn->close();
?>