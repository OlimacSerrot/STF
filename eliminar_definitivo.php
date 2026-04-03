<?php
session_start();
include 'db.php';

// 1. SEGURIDAD: Solo el Superadmin puede purgar la base de datos
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'superadmin') {
    header("Location: index.php");
    exit();
}

// 2. VERIFICACIÓN DE ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_anotacion = $_GET['id'];

    // Opcional: Podrías registrar quién hizo la eliminación definitiva en tu tabla de notificaciones antes de borrar
    $usuario_nombre = $_SESSION['nombre_completo'] ?? 'Superadmin';
    $accion_log = "ELIMINACIÓN PERMANENTE DE REGISTRO";
    
    $query_log = "INSERT INTO stf_notificaciones (usuario_nombre, accion, folio_afectado) VALUES (?, ?, ?)";
    $stmt_log = $conn->prepare($query_log);
    $stmt_log->bind_param("sss", $usuario_nombre, $accion_log, $id_anotacion);
    $stmt_log->execute();

    // 3. EJECUCIÓN DEL BORRADO FÍSICO (DELETE)
    $query = "DELETE FROM anotaciones WHERE id_anotacion = ? AND eliminado = 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_anotacion);

    if ($stmt->execute()) {
        // Redirigir con mensaje de éxito
        header("Location: papelera.php?status=purgado");
    } else {
        // Redirigir con mensaje de error
        header("Location: papelera.php?status=error");
    }
} else {
    header("Location: papelera.php");
}
exit();
?>