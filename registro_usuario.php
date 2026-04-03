<?php
include('db.php'); 

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['reg_full_name']);
    $rango = mysqli_real_escape_string($conn, $_POST['reg_rank']); 
    $correo = mysqli_real_escape_string($conn, $_POST['reg_email']);
    $pass = $_POST['reg_pass'];
    $palabra_ingresada = mysqli_real_escape_string($conn, $_POST['reg_master_key']);

    $res_ajustes = mysqli_query($conn, "SELECT clave_maestra FROM stf_ajustes WHERE id = 1 LIMIT 1");
    $ajustes = mysqli_fetch_assoc($res_ajustes);
    $palabra_correcta = $ajustes['clave_maestra'];

    if ($palabra_ingresada !== $palabra_correcta) {
        $mensaje = "<div style='color: #ef4444; background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #ef4444; font-size: 0.8rem; text-align: center;'>Código de autorización incorrecto.</div>";
    } else {
        $pass_encriptada = password_hash($pass, PASSWORD_BCRYPT);
        $query = "INSERT INTO usuarios (nombre_completo, correo, palabra_clave, password, rango_cargo, rol) 
                  VALUES ('$nombre', '$correo', '$palabra_ingresada', '$pass_encriptada', '$rango', 'usuario')";

        if (mysqli_query($conn, $query)) {
            $mensaje = "<div style='color: #38bdf8; background: rgba(56, 189, 248, 0.1); padding: 10px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #38bdf8; font-size: 0.8rem; text-align: center;'>¡Cuenta creada! <a href='index.php' style='color: white;'>Inicia sesión</a></div>";
        } else {
            $mensaje = "<div style='color: #ef4444;'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STF - Registro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #38bdf8;
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
            --text: #f8fafc;
        }

        body {
            margin: 0;
            background-color: var(--bg-dark);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px 0;
        }

        .login-card {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .stf-brand { font-size: 3.5rem; color: var(--primary); margin: 0; font-weight: 900; }
        .stf-desc { color: #94a3b8; font-size: 0.7rem; letter-spacing: 3px; margin-bottom: 30px; text-transform: uppercase; }

        .input-box { margin-bottom: 20px; text-align: left; }
        .input-box label { display: block; margin-bottom: 8px; font-size: 0.85rem; color: var(--text); }
        .input-box label i { color: var(--primary); margin-right: 5px; }

        /* Contenedor relativo para posicionar el ojo */
        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        input {
            width: 100%;
            padding: 12px 45px 12px 15px; /* Más padding a la derecha para el ojo */
            border-radius: 10px;
            border: 1px solid #334155;
            background-color: #0f172a !important;
            color: white !important;
            box-sizing: border-box;
            outline: none;
            font-size: 1rem;
        }

        /* Estilo del ícono del ojo */
        .toggle-password {
            position: absolute;
            right: 15px;
            color: #64748b;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
        }

        .toggle-password:hover {
            color: var(--primary);
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0px 1000px #0f172a inset !important;
            -webkit-text-fill-color: white !important;
        }

        .btn-entrar {
            width: 100%;
            padding: 15px;
            background-color: var(--primary);
            border: none;
            border-radius: 10px;
            color: #0f172a;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-entrar:hover { background-color: #7dd3fc; transform: translateY(-2px); }

        .login-link { color: #94a3b8; text-decoration: none; font-size: 0.8rem; display: block; margin-top: 20px; }
        .login-link:hover { color: var(--primary); }
    </style>
</head>

<body>
    <div class="login-card">
        <h1 class="stf-brand">STF</h1>
        <div class="stf-desc">Crear Cuenta de Oficial</div>

        <?php echo $mensaje; ?>

        <form method="POST" autocomplete="off">
            <div class="input-box">
                <label><i class="fas fa-user"></i> Nombre Completo</label>
                <input type="text" name="reg_full_name" placeholder="Nombre y Apellido" required>
            </div>

            <div class="input-box">
                <label><i class="fas fa-id-badge"></i> Grado / Unidad</label>
                <input type="text" name="reg_rank" placeholder="Ej: AUXILIAR DE POLICÍA" required>
            </div>

            <div class="input-box">
                <label><i class="fas fa-envelope"></i> Correo Institucional</label>
                <input type="email" name="reg_email" placeholder="usuario@correo.com" required>
            </div>

            <div class="input-box">
                <label><i class="fas fa-lock"></i> Contraseña</label>
                <div class="password-container">
                    <input type="password" name="reg_pass" id="pass" placeholder="••••••••" required>
                    <i class="fas fa-eye toggle-password" onclick="toggleVisibility('pass', this)"></i>
                </div>
            </div>

            <div class="input-box">
                <label style="color: #fbbf24;"><i class="fas fa-shield-alt"></i> Palabra Clave del Sistema</label>
                <div class="password-container">
                    <input type="password" name="reg_master_key" id="master_key" placeholder="Código Maestro" required style="border-color: #fbbf24 !important;">
                    <i class="fas fa-eye toggle-password" onclick="toggleVisibility('master_key', this)"></i>
                </div>
            </div>

            <button type="submit" class="btn-entrar">REGISTRARME</button>
        </form>

        <a href="index.php" class="login-link"><i class="fas fa-arrow-left"></i> Volver al Login</a>
    </div>

    <script>
        function toggleVisibility(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>