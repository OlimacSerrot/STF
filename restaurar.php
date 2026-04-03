<?php
session_start();
if ($_SESSION['rol'] !== 'superadmin') exit();
include 'db.php';

$id = $_GET['id'];
$query = "UPDATE anotaciones SET eliminado = 0 WHERE id_anotacion = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: papelera.php?msj=restaurado");
}
?>