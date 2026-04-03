<?php
session_start();

// 1. PROTECCIÓN DE RUTA
if (!isset($_SESSION['id_usuario'])) { 
    header("Location: login.php");
    exit();
}

include 'db.php';

// 2. CAPTURA DE DATOS DE SESIÓN
$id_oficial     = $_SESSION['id_usuario'];
$nombre_usuario = $_SESSION['nombre_completo'] ?? 'Oficial';
$rol_usuario    = $_SESSION['rol'] ?? 'usuario';

// Variable para verificar si tiene permisos de creación de folio
$es_admin = ($rol_usuario === 'admin' || $rol_usuario === 'superadmin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro AXP - STF MESOA</title>
    <link rel="stylesheet" href="style.css?v=1.5">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .input-box textarea {
            width: 100%; background: #0f172a; border: 1px solid #334155;
            color: white; border-radius: 10px; padding: 15px;
            font-family: inherit; outline: none; resize: vertical;
        }
        .section-admin {
            background: rgba(56, 189, 248, 0.05);
            border: 1px solid #38bdf8;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.1);
        }
        .grid-admin {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .opcional-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed #334155; padding: 15px;
            border-radius: 10px; margin-top: 20px;
        }
        .input-box input { background: #0f172a; color: white; border: 1px solid #334155; border-radius: 5px; padding: 10px; width: 100%; box-sizing: border-box; }
        .input-box label { display: block; margin-bottom: 8px; font-size: 0.85rem; color: #94a3b8; }
    </style>
</head>
<body class="index-body">
    <nav class="navbar">
        <div class="nav-logo">
            <i class="fas fa-shield-halved"></i> STF // REGISTRO
        </div>
        
        <div class="nav-user-area">
            <div class="user-tag">
                <span>Sesión:</span> <b><?php echo htmlspecialchars($nombre_usuario); ?></b>
                <small style="display:block; color:#38bdf8; font-size:0.6rem; text-transform:uppercase;">Rol: <?php echo $rol_usuario; ?></small>
            </div>
            <a href="index.php" class="btn-logout"><i class="fas fa-arrow-left"></i> VOLVER</a>
        </div>
    </nav>

    <div class="container-main">
        <div class="login-card" style="max-width: 850px; text-align: left; margin: 20px auto;">
            <h2 class="stf-brand" style="text-align: center;">SISTEMA DE FOLIO AXP</h2>
            
            <form action="guardar_unificado.php" method="POST">
                <input type="hidden" name="id_usuario" value="<?php echo $id_oficial; ?>">

                <?php if ($es_admin): ?>
                <div class="section-admin">
                    <label style="color: #38bdf8; font-weight: bold; display: block; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">
                        <i class="fas fa-user-plus"></i> Datos Iniciales de Creación (Formato Word)
                    </label>
                    <div class="grid-admin">
                        <div class="input-box">
                            <label>Lugar de Expedición Cédula</label>
                            <input type="text" name="lugar_expedicion" placeholder="Ej: SOACHA">
                        </div>
                        <div class="input-box">
                            <label>Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento">
                        </div>
                        <div class="input-box">
                            <label>Lugar de Nacimiento</label>
                            <input type="text" name="lugar_nacimiento">
                        </div>
                        <div class="input-box">
                            <label>Grupo Sanguíneo (RH)</label>
                            <input type="text" name="rh" placeholder="Ej: O+">
                        </div>
                        <div class="input-box">
                            <label>Edad Actual</label>
                            <input type="number" name="edad">
                        </div>
                        <div class="input-box">
                            <label>Teléfono de Contacto</label>
                            <input type="text" name="telefono">
                        </div>
                        <div class="input-box" style="grid-column: span 2;">
                            <label>Dirección de Residencia</label>
                            <input type="text" name="direccion">
                        </div>
                        <div class="input-box" style="grid-column: span 2;">
                            <label>Correo Electrónico</label>
                            <input type="email" name="correo_electronico">
                        </div>
                    </div>
                    <small style="color: #38bdf8; display: block; margin-top: 10px; font-style: italic;">
                        * Estos datos solo se guardan la primera vez que se crea el folio.
                    </small>
                </div>
                <?php endif; ?>

                <div class="input-group-section">
                    <label style="color: #38bdf8; font-weight: bold; display: block; margin-bottom: 15px;">
                        <i class="fas fa-id-card"></i> IDENTIFICACIÓN DEL AUXILIAR
                    </label>
                    <div class="input-box">
                        <label>Nombres Completos</label>
                        <input type="text" name="nombres_visual" placeholder="Ej: Yūta Okkotsu" required>
                    </div>
                    <div class="input-box">
                        <label>Número de Cédula (Sin puntos)</label>
                        <input type="text" name="cedula_auxiliar" placeholder="Ej: 1107150834" required>
                    </div>
                    <div class="input-box">
                        <label>Unidad / Dependencia</label>
                        <input type="text" name="unidad_instruye" value=" MESOA" required>
                    </div>
                </div>

                <div style="margin-top:25px; border-top: 1px solid #334155; padding-top: 20px;">
                    <div class="input-box">
                        <label><i class="fas fa-calendar-day"></i> FECHA DE LA ANOTACIÓN</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="number" name="dia" value="<?php echo date('d'); ?>" required style="width: 70px;">
                            <input type="number" name="mes" value="<?php echo date('m'); ?>" required style="width: 70px;">
                            <input type="number" name="anio" value="<?php echo date('Y'); ?>" required style="width: 100px;">
                        </div>
                    </div>

                    <div class="input-box">
                        <label>TIPO DE REGISTRO</label>
                        <input type="text" name="tipo_registro" placeholder="Ej: SEGUIMIENTO" required>
                    </div>

                    <div class="input-box">
                        <label>ASUNTO</label>
                        <input type="text" name="asunto" required>
                    </div>

                    <div class="input-box">
                        <label>DETALLE (Descripción)</label>
                        <textarea name="descripcion" rows="4" required></textarea>
                    </div>

                    <div class="input-box">
                        <label>NORMATIVA APLICADA</label>
                        <input type="text" name="normativa" placeholder="Ley 2179 de 2021" required>
                    </div>

                    <div class="grid-admin">
                        <div class="input-box">
                            <label>Autoridad que Evalúa</label>
                            <input type="text" name="autoridad_nombre" required>
                        </div>
                        <div class="input-box">
                            <label>Cargo de la Autoridad</label>
                            <input type="text" name="autoridad_cargo" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-entrar" style="margin-top: 30px; width: 100%; padding: 18px; background: #38bdf8; color: #0f172a; font-weight: bold; border: none; border-radius: 10px; cursor: pointer; font-size: 1.1rem;">
                    <i class="fas fa-save"></i> PROCESAR REGISTRO Y ACTUALIZAR FOLIO
                </button>
            </form>
        </div>
    </div>
</body>
</html>