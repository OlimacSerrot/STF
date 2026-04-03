<?php
include 'db.php';
session_start();

$step = $_GET['step'] ?? 1;
$error = "";
$success = "";

// PROCESAMIENTO DE PASOS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btn_verificar_correo'])) {
        $correo = $_POST['correo'];
        $res = $conn->query("SELECT * FROM usuarios WHERE correo = '$correo'");
        if ($res->num_rows > 0) {
            $_SESSION['correo_recuperar'] = $correo;
            header("Location: recuperar.php?step=2");
        } else {
            $error = "El correo no está registrado en el STF.";
        }
    }

    if (isset($_POST['btn_verificar_palabra'])) {
        $palabra = $_POST['palabra_clave'];
        $correo = $_SESSION['correo_recuperar'];
        $res = $conn->query("SELECT * FROM usuarios WHERE correo = '$correo' AND palabra_clave = '$palabra'");
        if ($res->num_rows > 0) {
            header("Location: recuperar.php?step=3");
        } else {
            $error = "La palabra clave es incorrecta.";
        }
    }

    if (isset($_POST['btn_cambiar_pass'])) {
        $pass1 = $_POST['pass1'];
        $pass2 = $_POST['pass2'];
        $correo = $_SESSION['correo_recuperar'];

        if ($pass1 === $pass2) {
            // Aquí puedes usar password_hash si usas cifrado, o texto plano si así lo manejas
            $conn->query("UPDATE usuarios SET password = '$pass1' WHERE correo = '$correo'");
            $success = "Contraseña actualizada. Ya puedes iniciar sesión.";
            session_destroy();
            header("refresh:3;url=index.php");
        } else {
            $error = "Las contraseñas no coinciden.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>STF - Recuperar Acceso</title>
    <link rel="stylesheet" href="style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .recuperar-box {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: rgba(0,0,0,0.9);
            border: 1px solid var(--primary);
            box-shadow: 0 0 20px rgba(0,255,0,0.2);
            text-align: center;
        }
        input { width: 100%; padding: 10px; margin: 10px 0; background: #111; border: 1px solid #333; color: white; }
        .btn-stf { width: 100%; background: var(--primary); color: black; border: none; padding: 10px; cursor: pointer; font-weight: bold; }
        .error-stf { color: #ff4444; font-size: 0.8rem; margin-bottom: 10px; }
        .success-stf { color: var(--primary); font-size: 0.9rem; }
    </style>
</head>
<body class="cyber-theme">

<div class="recuperar-box">
    <h2 style="color:var(--primary);"><i class="fas fa-unlock-alt"></i> STF RECOVERY</h2>
    <hr style="border: 0.5px solid #222;">

    <?php if($error): ?> <div class="error-stf"><?php echo $error; ?></div> <?php endif; ?>
    <?php if($success): ?> <div class="success-stf"><?php echo $success; ?></div> <?php endif; ?>

    <?php if($step == 1): ?>
        <p>Ingrese su correo institucional registrado:</p>
        <form method="POST">
            <input type="email" name="correo" placeholder="ejemplo@policia.gov.co" required>
            <button type="submit" name="btn_verificar_correo" class="btn-stf">VERIFICAR CORREO</button>
        </form>
    <?php endif; ?>

    <?php if($step == 2): ?>
        <p>Correo validado. Ingrese su <b>Palabra Clave Personal</b>:</p>
        <form method="POST">
            <input type="password" name="palabra_clave" placeholder="Frase de seguridad..." required>
            <button type="submit" name="btn_verificar_palabra" class="btn-stf">VALIDAR IDENTIDAD</button>
        </form>
    <?php endif; ?>

    <?php if($step == 3): ?>
        <p>Identidad confirmada. Defina su nueva contraseña:</p>
        <form method="POST">
            <input type="password" name="pass1" placeholder="Nueva Contraseña" required>
            <input type="password" name="pass2" placeholder="Confirmar Contraseña" required>
            <button type="submit" name="btn_cambiar_pass" class="btn-stf">ACTUALIZAR ACCESO</button>
        </form>
    <?php endif; ?>

    <br>
    <a href="index.php" style="color:gray; font-size:0.7rem; text-decoration:none;">CANCELAR Y VOLVER</a>
</div>

</body>
</html>