<?php
session_start();
include 'db.php';

// 1. SEGURIDAD: Solo el superadmin puede restaurar usuarios
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'superadmin') {
    header("Location: index.php?error=acceso_denegado");
    exit();
}

// 2. VERIFICACIÓN DEL ID
if (isset($_GET['id'])) {
    $id_usuario = intval($_GET['id']);

    // 3. LOGICA DE RESTAURACIÓN: Cambiamos el estado de 0 a 1
    $query = "UPDATE usuarios SET estado = 1 WHERE id_usuario = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_usuario);

    if ($stmt->execute()) {
        // Redirigir a la papelera con un mensaje de éxito
        header("Location: papelera.php?res=restaurado");
        exit();
    } else {
        echo "Error al intentar restaurar el usuario: " . $conn->error;
    }
} else {
    header("Location: papelera.php");
    exit();
}
?>