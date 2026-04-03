<?php
session_start();
include 'db.php';

// Solo el Superadmin puede "borrar"
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'superadmin') {
    header("Location: index.php?error=sin_permiso");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $quien_borro = $_SESSION['nombre_completo'];

    // 1. Marcamos como eliminado en la tabla principal
    $sql = "UPDATE anotaciones SET eliminado = 1 WHERE id_anotacion = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // 2. Registramos la acción en tu tabla de auditoría (stf_notificaciones)
        $accion = "MOVIMIENTO A PAPELERA";
        $estado = "ELIMINADO";
        
        $sql_notif = "INSERT INTO stf_notificaciones (usuario_nombre, accion, folio_afectado, fecha_hora, estado) 
                      VALUES (?, ?, ?, NOW(), ?)";
        $stmt_n = $conn->prepare($sql_notif);
        $stmt_n->bind_param("ssis", $quien_borro, $accion, $id, $estado);
        $stmt_n->execute();

        echo "<script>
                alert('El registro ha sido movido a la papelera de reciclaje.');
                window.location.href = 'historial.php';
              </script>";
    }
}
?>