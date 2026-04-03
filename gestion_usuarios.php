<?php
include 'db.php';
session_start();

// 1. SEGURIDAD: Solo admin o superadmin pueden entrar
if (!isset($_SESSION['usuario_rol']) || ($_SESSION['usuario_rol'] !== 'admin' && $_SESSION['usuario_rol'] !== 'superadmin')) {
    header("Location: index.php?error=acceso_denegado");
    exit();
}

$rol_actual = $_SESSION['usuario_rol'];
$es_super = ($rol_actual === 'superadmin'); // Booleano para control de permisos
$nombre_sesion = $_SESSION['usuario_nombre'] ?? 'Administrador';

// 2. OBTENER LA MASTER KEY ACTUAL
$res_ajustes = $conn->query("SELECT clave_maestra FROM stf_ajustes WHERE id = 1");
$master_key_actual = "NO DEFINIDA";
if ($res_ajustes && $res_ajustes->num_rows > 0) {
    $ajuste = $res_ajustes->fetch_assoc();
    $master_key_actual = $ajuste['clave_maestra'];
}

// 3. PROCESAR CAMBIOS DE USUARIO (Solo si es SuperAdmin)
if (isset($_POST['actualizar_usuario']) && $es_super) {
    $id_u = $_POST['id_usuario'];
    $nuevo_rol = $_POST['nuevo_rol'];
    $nueva_palabra = $_POST['nueva_palabra'];
    
    $sql_upd = "UPDATE usuarios SET rol = '$nuevo_rol', palabra_clave = '$nueva_palabra' WHERE id_usuario = '$id_u'";
    if($conn->query($sql_upd)) {
        echo "<script>alert('Usuario actualizado correctamente'); window.location='gestion_usuarios.php';</script>";
    }
}

// 4. PROCESAR CAMBIO DE MASTER KEY (Solo si es SuperAdmin)
if (isset($_POST['cambiar_master_key']) && $es_super) {
    $nueva_master = $_POST['nueva_master'];
    $conn->query("UPDATE stf_ajustes SET clave_maestra = '$nueva_master', ultima_actualizacion = NOW() WHERE id = 1");
    echo "<script>alert('¡CLAVE MAESTRA ACTUALIZADA!'); window.location='gestion_usuarios.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STF - Gestión de Identidades</title>
    <link rel="stylesheet" href="style.css?v=1.8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #00ff00; --bg: #000; }
        body { background: var(--bg); color: #fff; font-family: sans-serif; margin: 0; }
        
        /* Layout Grid Responsivo */
        .admin-grid { 
            display: grid; 
            grid-template-columns: 1.6fr 1fr; 
            gap: 20px; 
            padding: 20px; 
            max-width: 1300px; 
            margin: 0 auto;
        }

        .card-stf { background: #0a0a0a; border: 1px solid #333; padding: 20px; border-radius: 4px; height: fit-content; }
        .master-key-section { border: 1px solid #ff4444; background: rgba(255,0,0,0.05); }
        
        /* Tabla Responsiva */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; min-width: 500px; }
        th { text-align: left; color: var(--primary); border-bottom: 2px solid #222; padding: 10px; font-size: 0.75rem; text-transform: uppercase; }
        td { padding: 12px 10px; border-bottom: 1px solid #222; font-size: 0.85rem; }
        
        .input-inline { background: #000; border: 1px solid #444; color: var(--primary); padding: 8px; border-radius: 3px; font-family: monospace; width: 100%; box-sizing: border-box; }
        .input-inline:disabled { color: #666; border-color: #222; cursor: not-allowed; }

        select { background: #000; color: #fff; border: 1px solid #444; padding: 7px; border-radius: 3px; width: 100%; }
        select:disabled { color: #666; border-color: #222; }
        
        .btn-save { background: transparent; border: 1px solid var(--primary); color: var(--primary); cursor: pointer; padding: 8px 12px; border-radius: 3px; }
        .btn-save:hover:not(:disabled) { background: var(--primary); color: #000; }
        .btn-save:disabled { border-color: #333; color: #333; cursor: not-allowed; }
        
        .navbar { background: #111; padding: 15px 25px; display: flex; justify-content: space-between; border-bottom: 1px solid #333; align-items: center; flex-wrap: wrap; gap: 10px; }
        .nav-logo { font-weight: bold; color: var(--primary); }

        /* Media Queries */
        @media (max-width: 992px) {
            .admin-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            .navbar { justify-content: center; text-align: center; }
            .nav-links { width: 100%; display: flex; justify-content: space-around; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-logo"><i class="fas fa-user-gear"></i> STF // SEGURIDAD CRÍTICA</div>
    <div class="nav-links">
        <a href="admin_panel.php" style="color:#888; text-decoration:none; font-size:0.8rem; margin-right:15px;">
            <i class="fas fa-chevron-left"></i> VOLVER
        </a>
        <span style="color:<?php echo $es_super ? '#fbbf24':'#3b82f6'; ?>; font-size:0.7rem; text-transform:uppercase; border:1px solid; padding:2px 5px;">
            <?php echo $rol_actual; ?>
        </span>
    </div>
</nav>

<div class="admin-grid">
    
    <div class="card-stf">
        <h2 style="color:var(--primary); font-size: 1.2rem; margin-top:0;"><i class="fas fa-users-cog"></i> Control de Usuarios</h2>
        <?php if(!$es_super): ?>
            <p style="color:#fbbf24; font-size:0.7rem;"><i class="fas fa-info-circle"></i> Modo Lectura: Solo el SuperAdmin puede realizar cambios.</p>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Funcionario</th>
                        <th>Rol</th>
                        <th>Palabra Clave</th>
                        <th style="text-align:center;">Guardar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $usuarios = $conn->query("SELECT * FROM usuarios ORDER BY nombre_completo ASC");
                    while($u = $usuarios->fetch_assoc()):
                    ?>
                    <form method="POST">
                        <tr>
                            <td>
                                <b style="color:#eee;"><?php echo strtoupper($u['nombre_completo']); ?></b><br>
                                <span style="font-size:0.7rem; color:#555;"><?php echo $u['correo']; ?></span>
                            </td>
                            <td>
                                <select name="nuevo_rol" <?php if(!$es_super) echo 'disabled'; ?>>
                                    <option value="usuario" <?php if($u['rol']=='usuario') echo 'selected'; ?>>Usuario</option>
                                    <option value="admin" <?php if($u['rol']=='admin') echo 'selected'; ?>>Administrador</option>
                                    <option value="superadmin" <?php if($u['rol']=='superadmin') echo 'selected'; ?>>SuperAdmin</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="nueva_palabra" value="<?php echo $u['palabra_clave']; ?>" 
                                       class="input-inline" <?php if(!$es_super) echo 'disabled'; ?>>
                            </td>
                            <td style="text-align:center;">
                                <input type="hidden" name="id_usuario" value="<?php echo $u['id_usuario']; ?>">
                                <button type="submit" name="actualizar_usuario" class="btn-save" <?php if(!$es_super) echo 'disabled'; ?>>
                                    <i class="fas fa-save"></i>
                                </button>
                            </td>
                        </tr>
                    </form>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-stf master-key-section">
        <h2 style="color:#ff4444; font-size: 1.2rem; margin-top:0;"><i class="fas fa-key"></i> Master Key Global</h2>
        
        <form method="POST" onsubmit="return confirm('¿CONFIRMA EL CAMBIO DE LA CLAVE MAESTRA?')">
            <div style="margin: 20px 0; background: #000; padding: 15px; border-radius: 4px; text-align: center; border: 1px solid #333;">
                <label style="display:block; font-size: 0.6rem; color: #ff4444; margin-bottom:5px;">CLAVE ACTUAL:</label>
                <code style="font-size: 1.3rem; color: #fff; letter-spacing: 2px;"><?php echo $master_key_actual; ?></code>
            </div>
            
            <label style="display:block; font-size: 0.7rem; margin-bottom: 5px;">NUEVA MASTER KEY:</label>
            <input type="text" name="nueva_master" class="input-inline" placeholder="Nueva clave..." 
                   required <?php if(!$es_super) echo 'disabled'; ?> style="margin-bottom: 20px;">
            
            <button type="submit" name="cambiar_master_key" 
                    style="background:<?php echo $es_super ? '#ff4444':'#333'; ?>; border:none; padding:12px; width:100%; color:white; font-weight:bold; cursor:<?php echo $es_super ? 'pointer':'not-allowed'; ?>; border-radius: 3px;"
                    <?php if(!$es_super) echo 'disabled'; ?>>
                <i class="fas fa-sync-alt"></i> ACTUALIZAR SISTEMA
            </button>
        </form>

        <div style="margin-top: 30px; border-top: 1px solid #333; padding-top: 15px;">
            <p style="font-size: 0.65rem; color: #666; line-height: 1.3;">
                <i class="fas fa-exclamation-triangle"></i> Solo el personal con nivel <b>SuperAdmin</b> puede regenerar la Master Key.
            </p>
        </div>
    </div>

</div>

</body>
</html>