<?php
session_start();

if (isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Personalizamos el mensaje según el código de error
$error_msg = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == "desactivado") {
        $error_msg = "Su cuenta ha sido desactivada por el administrador.";
    } else {
        $error_msg = "Correo o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STF - Inicio de Sesión</title>
    <link rel="stylesheet" href="style.css?v=1.2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="login-page">

    <div class="login-card">
        <h1 class="stf-brand">STF</h1>
        <div class="stf-desc">Sistema de Transcripción de Folio</div>

        <?php if ($error_msg): ?>
            <div style="background: rgba(239, 68, 68, 0.15); color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; border: 1px solid rgba(239, 68, 68, 0.3);">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="validar_auth.php" method="POST">
            <div class="input-box">
                <label><i class="fas fa-user-shield"></i> Correo Institucional</label>
                <input type="email" name="correo" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="input-box">
                <label><i class="fas fa-key"></i> Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-entrar">
                <i class="fas fa-sign-in-alt"></i> INICIAR SESIÓN
            </button>
        </form>

        <div class="login-footer-links">
            <a href="registro_usuario.php" class="login-link">
                <i class="fas fa-user-plus"></i> Crear Usuario
            </a>
            <a href="recuperar.php" class="login-link">
                <i class="fas fa-unlock-alt"></i> ¿Olvidó su clave?
            </a>
        </div>

        <div style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
            <p style="color: #64748b; font-size: 0.7rem; margin: 0; letter-spacing: 1px;">
                SISTEMA DE APOYO AL GRUPO - MESOA
            </p>
            <p style="color: #475569; font-size: 0.65rem; margin-top: 5px;">
                © 2026 PROYECTO STF
            </p>
        </div>
    </div>

</body>
</html>