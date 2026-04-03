<?php
session_start();
include('db.php'); 

/**
 * 1. SEGURIDAD Y PERMISOS SINCRONIZADOS
 */
$mi_rol = $_SESSION['rol'] ?? 'usuario';
$mi_id  = $_SESSION['id_usuario'] ?? 0;

if ($mi_rol !== 'superadmin' && $mi_rol !== 'admin') {
    header("Location: index.php?error=no_autorizado");
    exit();
}

$nombre_display = $_SESSION['nombre_completo'] ?? 'Administrador';
$es_super = ($mi_rol === 'superadmin');

/**
 * 2. LÓGICA DE GESTIÓN (SOLO SUPERADMIN)
 */
if ($es_super) {
    // ENVIAR USUARIO A PAPELERA (Cambio de DELETE a UPDATE)
    if (isset($_GET['eliminar'])) {
        $id_borrar = mysqli_real_escape_string($conn, $_GET['eliminar']);
        if ($id_borrar != $mi_id) {
            // Ponemos estado = 0 para que aparezca en la papelera y desaparezca de aquí
            mysqli_query($conn, "UPDATE usuarios SET estado = 0 WHERE id_usuario = '$id_borrar'");
            header("Location: admin_panel.php?msg=enviado_a_papelera");
            exit();
        }
    }

    // ACTUALIZAR USUARIO
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
        $id_u    = mysqli_real_escape_string($conn, $_POST['id_u']);
        $n_rol   = mysqli_real_escape_string($conn, $_POST['n_rol']);
        $n_clave = mysqli_real_escape_string($conn, $_POST['n_clave']);
        
        mysqli_query($conn, "UPDATE usuarios SET rol = '$n_rol', palabra_clave = '$n_clave' WHERE id_usuario = '$id_u'");
        header("Location: admin_panel.php?msg=updated");
        exit();
    }

    // ACTUALIZAR CLAVE MAESTRA
    if (isset($_POST['update_master_key'])) {
        $nueva_maestra = mysqli_real_escape_string($conn, $_POST['master_key']);
        mysqli_query($conn, "UPDATE stf_ajustes SET clave_maestra = '$nueva_maestra' WHERE id = 1");
        header("Location: admin_panel.php?msg=key_ok");
        exit();
    }
}

/**
 * 3. CONSULTA DE ACTIVIDAD (Filtrado por estado = 1)
 */
$res_llave = mysqli_query($conn, "SELECT clave_maestra FROM stf_ajustes WHERE id = 1");
$llave_actual = ($res_llave && mysqli_num_rows($res_llave) > 0) ? mysqli_fetch_assoc($res_llave)['clave_maestra'] : 'STF-2026';

// Agregamos WHERE u.estado = 1 para que solo veas a los activos
$query_users = "SELECT u.id_usuario, u.nombre_completo, u.palabra_clave, u.rol, u.correo,
          (SELECT COUNT(*) FROM anotaciones WHERE id_usuario = u.id_usuario) as total_anotaciones
          FROM usuarios u 
          WHERE u.estado = 1 
          ORDER BY FIELD(u.rol, 'superadmin', 'admin', 'usuario'), u.nombre_completo ASC";
$resultado = mysqli_query($conn, $query_users);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>STF | Panel de Control</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --primary: #38bdf8; --danger: #ef4444; --bg: #0f172a; --card: #1e293b; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); color: #f1f5f9; margin: 0; }
        nav { background: #020617; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(56,189,248,0.2); }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: var(--card); padding: 25px; border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { text-align: left; color: var(--primary); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; padding: 12px; border-bottom: 2px solid #334155; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.9rem; }
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.65rem; font-weight: bold; border: 1px solid; }
        .rol-superadmin { color: #facc15; border-color: #facc15; background: rgba(250, 204, 21, 0.1); }
        .rol-admin { color: var(--primary); border-color: var(--primary); background: rgba(56, 189, 248, 0.1); }
        .rol-usuario { color: #94a3b8; border-color: #475569; }
        .input-stf { background: #0f172a; border: 1px solid #334155; color: #fff; padding: 8px 12px; border-radius: 6px; }
        .btn-edit { color: var(--primary); background: none; border: none; cursor: pointer; transition: 0.3s; }
        .btn-edit:hover { transform: scale(1.2); text-shadow: 0 0 10px var(--primary); }
    </style>
</head>
<body>

<nav>
    <div style="display:flex; align-items:center; gap:10px;">
        <i class="fas fa-microchip" style="color:var(--primary)"></i>
        <span style="font-weight: bold; letter-spacing: 2px;">STF // CENTRAL_UNIT</span>
    </div>
    <div style="display:flex; align-items:center; gap:20px;">
        <small style="color:#64748b"><?php echo htmlspecialchars($nombre_display); ?> [<?php echo strtoupper($mi_rol); ?>]</small>
        <a href="index.php" style="color: var(--danger); text-decoration: none; font-size: 0.8rem; font-weight: bold;">
            <i class="fas fa-power-off"></i> SALIR
        </a>
    </div>
</nav>

<div class="container">
    
    <div class="card" style="border-left: 4px solid var(--danger);">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:15px;">
            <i class="fas fa-key" style="color:var(--danger)"></i>
            <span style="font-size: 0.8rem; color: var(--danger); font-weight: bold; letter-spacing: 1px;">MODIFICAR ACCESO MAESTRO (SISTEMA)</span>
        </div>
        <form method="POST" style="display: flex; gap: 10px;">
            <input type="text" name="master_key" value="<?php echo htmlspecialchars($llave_actual); ?>" class="input-stf" style="flex: 1; font-family: monospace;" <?php if (!$es_super) echo 'readonly'; ?>>
            <?php if ($es_super): ?>
                <button type="submit" name="update_master_key" style="background: var(--danger); color: white; border: none; padding: 0 20px; border-radius: 6px; cursor: pointer; font-weight: bold;">ACTUALIZAR</button>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <span style="font-size: 0.8rem; color: var(--primary); font-weight: bold; letter-spacing: 1px;">USUARIOS REGISTRADOS EN EL SISTEMA</span>
            <input type="text" id="buscador" onkeyup="buscarUsuario()" placeholder="Filtrar funcionario..." class="input-stf" style="width: 250px;">
        </div>

        <div style="overflow-x: auto;">
            <table id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Funcionario / Cargo</th>
                        <th>Rango de Acceso</th>
                        <th>Palabra Clave</th>
                        <th style="text-align: center;">Registros Realizados</th>
                        <th style="text-align: center;">Gestión</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($resultado)): ?>
                    <tr class="user-row">
                        <td>
                            <strong style="color:#fff"><?php echo strtoupper($u['nombre_completo']); ?></strong><br>
                            <small style="color: #64748b;"><?php echo $u['correo']; ?></small>
                        </td>
                        <td><span class="badge rol-<?php echo $u['rol']; ?>"><?php echo $u['rol']; ?></span></td>
                        <td><code style="color: var(--primary); background: rgba(56,189,248,0.05); padding: 2px 5px; border-radius: 4px;"><?php echo htmlspecialchars($u['palabra_clave']); ?></code></td>
                        <td style="text-align: center;">
                            <span style="color: var(--primary); font-weight: bold;"><?php echo $u['total_anotaciones']; ?></span>
                            <small style="color:#475569"> Anotaciones</small>
                        </td>
                        <td style="text-align: center;">
                            <?php if ($es_super): ?>
                                <button onclick="toggleEdit('<?php echo $u['id_usuario']; ?>')" class="btn-edit" title="Editar"><i class="fas fa-user-gear"></i></button>
                                <?php if ($u['id_usuario'] != $mi_id): ?>
                                    <button onclick="confirmDelete('<?php echo $u['id_usuario']; ?>')" class="btn-edit" style="color: var(--danger); margin-left:10px;" title="Eliminar"><i class="fas fa-user-slash"></i></button>
                                <?php endif; ?>
                            <?php else: ?>
                                <i class="fas fa-shield" style="color: #334155;" title="Solo lectura"></i>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr id="row-edit-<?php echo $u['id_usuario']; ?>" style="display: none; background: rgba(0,0,0,0.3);">
                        <td colspan="5">
                            <form method="POST" style="display: flex; gap: 15px; padding: 15px; align-items: center; justify-content: center;">
                                <input type="hidden" name="id_u" value="<?php echo $u['id_usuario']; ?>">
                                <label style="font-size:0.7rem; color:var(--primary)">NUEVO ROL:</label>
                                <select name="n_rol" class="input-stf">
                                    <option value="usuario" <?php echo ($u['rol']=='usuario'?'selected':''); ?>>Usuario</option>
                                    <option value="admin" <?php echo ($u['rol']=='admin'?'selected':''); ?>>Administrador</option>
                                    <option value="superadmin" <?php echo ($u['rol']=='superadmin'?'selected':''); ?>>SuperAdmin</option>
                                </select>
                                <label style="font-size:0.7rem; color:var(--primary)">NUEVA CLAVE:</label>
                                <input type="text" name="n_clave" value="<?php echo htmlspecialchars($u['palabra_clave']); ?>" class="input-stf">
                                <button type="submit" name="update_user" style="background: var(--primary); color: #020617; border: none; font-weight: bold; padding: 8px 20px; border-radius: 6px; cursor: pointer;">GUARDAR CAMBIOS</button>
                                <button type="button" onclick="toggleEdit('<?php echo $u['id_usuario']; ?>')" style="background:none; border:none; color:#64748b; cursor:pointer;">Cancelar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function buscarUsuario() {
        let filter = document.getElementById("buscador").value.toLowerCase();
        let rows = document.getElementsByClassName("user-row");
        for (let row of rows) {
            row.style.display = (row.innerText.toLowerCase().includes(filter)) ? "" : "none";
        }
    }
    function toggleEdit(id) {
        const row = document.getElementById('row-edit-' + id);
        row.style.display = (row.style.display === 'none') ? 'table-row' : 'none';
    }
    function confirmDelete(id) {
        Swal.fire({
            title: '¿DESACTIVAR ACCESO?',
            text: "El funcionario será enviado a la papelera de reciclaje.",
            icon: 'warning',
            background: '#1e293b',
            color: '#fff',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#475569',
            confirmButtonText: 'SÍ, DESACTIVAR',
            cancelButtonText: 'CANCELAR'
        }).then((result) => { if (result.isConfirmed) window.location.href = "admin_panel.php?eliminar=" + id; });
    }
</script>
</body>
</html>