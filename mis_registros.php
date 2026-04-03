<?php
session_start();
include('db.php');

// 1. VERIFICACIÓN DE SESIÓN
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_usuario'];
$rol = $_SESSION['rol'] ?? 'usuario';

// 2. CONSULTA SQL CON FILTRO DE PAPELERA
// Se añade la condición a.eliminado para el control de visibilidad
$sql_base = "SELECT a.*, aux.nombres AS nombre_auxiliar, aux.grado AS grado_aux, u.nombre_completo as nombre_creador
             FROM anotaciones a 
             LEFT JOIN auxiliares aux ON a.id_auxiliar = aux.id_auxiliar 
             LEFT JOIN usuarios u ON a.id_usuario = u.id_usuario";

if ($rol === 'admin' || $rol === 'superadmin') {
    // Los administradores ven todos los registros para auditoría
    $sql = $sql_base . " ORDER BY a.eliminado ASC, a.anio DESC, a.mes DESC, a.dia DESC";
} else {
    // El usuario común SOLO ve lo que NO está en la papelera (eliminado = 0)
    $sql = $sql_base . " WHERE a.id_usuario = '$id_user' AND a.eliminado = 0 
             ORDER BY a.anio DESC, a.mes DESC, a.dia DESC";
}

$resultado = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>STF - Historial de Registros</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #38bdf8; --bg: #0f172a; --card: #1e293b; --danger: #ef4444; }
        body { background: var(--bg); color: white; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .container { max-width: 1100px; margin: auto; }
        .tabla-card { background: var(--card); border-radius: 12px; padding: 20px; border: 1px solid rgba(56, 189, 248, 0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { color: var(--primary); text-align: left; padding: 12px; border-bottom: 2px solid #334155; font-size: 0.8rem; }
        td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.85rem; }
        .badge-grado { font-size: 0.7rem; color: #94a3b8; display: block; }
        
        .btn-abrir { 
            text-decoration: none; 
            color: var(--primary); 
            border: 1px solid var(--primary); 
            padding: 6px 12px; 
            border-radius: 6px; 
            transition: 0.3s; 
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-abrir:hover { 
            background: var(--primary); 
            color: var(--bg); 
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.4);
        }

        /* Etiqueta de Papelera para el Admin */
        .badge-papelera {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger);
            border: 1px solid var(--danger);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.65rem;
            font-weight: bold;
            margin-left: 10px;
        }

        .tag-creador {
            font-size: 0.65rem;
            color: #475569;
            display: block;
            margin-top: 4px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="container">
    <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>HISTORIAL STF | <span style="color:var(--primary)">REGISTROS</span></h2>
        <div style="text-align: right;">
            <small style="color:#64748b; display: block;">Rol: <?php echo strtoupper($rol); ?></small>
            <small style="color:var(--primary); font-size: 0.7rem;">SISTEMA INTEGRAL DE PERITAJE VEHICULAR (SIPV)</small>
        </div>
    </div>

    <div class="tabla-card">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Auxiliar Evaluado</th>
                    <th>Asunto / Tipo</th>
                    <th style="text-align:center;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($resultado) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr <?php echo ($row['eliminado'] == 1) ? 'style="opacity: 0.6;"' : ''; ?>>
                        <td style="color:#94a3b8; font-weight: bold;">
                            <?php echo sprintf("%02d/%02d/%d", $row['dia'], $row['mes'], $row['anio']); ?>
                        </td>
                        <td>
                            <strong><?php echo $row['nombre_auxiliar'] ?? 'No encontrado'; ?></strong>
                            <?php if($row['eliminado'] == 1): ?>
                                <span class="badge-papelera"><i class="fas fa-trash"></i> EN PAPELERA</span>
                            <?php endif; ?>
                            <span class="badge-grado"><?php echo $row['grado_aux'] ?? 'Auxiliar de Policía'; ?></span>
                        </td>
                        <td>
                            <span style="color:var(--primary); font-size:0.75rem; font-weight: bold;"><?php echo $row['tipo_registro']; ?></span><br>
                            <span style="color: #cbd5e1;"><?php echo $row['asunto']; ?></span>
                            <span class="tag-creador">Por: <?php echo $row['nombre_creador'] ?? 'Desconocido'; ?></span>
                        </td>
                        <td style="text-align:center;">
                            <?php if($row['eliminado'] == 0 || $rol === 'superadmin'): ?>
                                <a href="editar.php?id=<?php echo $row['id_anotacion']; ?>" class="btn-abrir">
                                    <i class="fas fa-folder-open"></i> <?php echo ($row['eliminado'] == 1) ? 'REVISAR PAPELERA' : 'ABRIR REGISTRO'; ?>
                                </a>
                            <?php else: ?>
                                <span style="color: var(--danger); font-size: 0.7rem;">BLOQUEADO</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:40px; color:#64748b;">
                            <i class="fas fa-info-circle"></i> No hay registros activos en la bitácora.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <p><a href="index.php" style="color:#64748b; text-decoration:none; font-size:0.9rem; margin-top:20px; display:inline-block;">
        <i class="fas fa-arrow-left"></i> Volver al Panel
    </a></p>
</div>

</body>
</html>