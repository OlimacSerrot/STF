<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'] ?? '';
    $password = $_POST['password'] ?? '';

    // BUSCAMOS AL USUARIO: Debe coincidir el correo Y estar ACTIVO (estado 1)
    $query = "SELECT * FROM usuarios WHERE correo = ? AND estado = 1 LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($row = $resultado->fetch_assoc()) {
        // Verificamos la contraseña (asumiendo que usas password_hash)
        // Si usas texto plano (no recomendado), cambia a: if($password === $row['password'])
        if (password_verify($password, $row['password'])) {
            
            // CREAMOS LA SESIÓN
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['nombre_completo'] = $row['nombre_completo'];
            $_SESSION['rol'] = $row['rol'];

            header("Location: index.php");
            exit();
        } else {
            // Contraseña incorrecta
            header("Location: login.php?error=1");
            exit();
        }
    } else {
        // El correo no existe O el usuario está en la PAPELERA (estado = 0)
        header("Location: login.php?error=1");
        exit();
    }
}