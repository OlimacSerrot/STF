<?php
session_start();
include 'db.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'superadmin') exit();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // AQUÍ SÍ USAMOS DELETE porque es la purga definitiva
    $conn->query("DELETE FROM usuarios WHERE id_usuario = $id");
    header("Location: papelera.php?res=purgado");
}
?>