<?php
session_start(); // Detecta la sesión actual
session_unset(); // Borra las variables de sesión
session_destroy(); // Destruye la sesión por completo

// Redirige al login inmediatamente
header("Location: login.php");
exit();
?>