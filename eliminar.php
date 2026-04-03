<?php
session_start();
include 'db.php';

if ($_SESSION['rol'] !== 'superadmin') exit;

$id_user = $_GET['id'];

// En lugar de borrar, lo desactivamos
$query = "UPDATE usuarios SET estado = 0 WHERE id_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);

if ($stmt->execute()) {
    header("Location: gestion_usuarios.php?msj=desactivado");
}
?>