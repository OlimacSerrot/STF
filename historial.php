<?php
session_start();
include 'db.php';

// 1. SEGURIDAD DE NIVEL DE ACCESO
$roles_permitidos = ['admin', 'superadmin'];

if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['rol'], $roles_permitidos)) {
    header("Location: index.php?error=acceso_restringido");
    exit();
}

$mi_rol = $_SESSION['rol'];

// 2. CONSULTA SQL AVANZADA
$sql = "SELECT a.*, 
               aux.nombres as nombre_auxiliar, 
               aux.grado as grado_auxiliar,
               u.nombre_completo as creador_original,
               u.estado as estado_usuario,
               n.usuario_nombre as ultimo_editor,
               n.fecha_hora as fecha_auditoria,
               n.accion as tipo_accion
        FROM anotaciones a
        INNER JOIN auxiliares aux ON a.id_auxiliar = aux.id_auxiliar
        LEFT JOIN usuarios u ON a.id_usuario = u.id_usuario 
        LEFT JOIN stf_notificaciones n ON a.id_anotacion = n.folio_afectado
        AND n.id = (SELECT MAX(id) FROM stf_notificaciones WHERE folio_afectado = a.id_anotacion)
        ORDER BY a.eliminado DESC, a.anio DESC, a.mes DESC, a.dia DESC";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STF - Historial Administrativo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --primary: #38bdf8; 
            --bg: #0f172a; 
            --card: #1e293b; 
            --danger: #ef4444; 
            --warning: #f59e0b; 
            --success: #10b981; 
        }
        
        body { background: var(--bg); color: white; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 20px; }
        .container { max-width: 1240px; margin: auto; }
        
        /* Header Responsive */
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
            border-bottom: 1px solid #334155; 
            padding-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .tabla-card { 
            background: var(--card); 
            border-radius: 15px; 
            padding: 10px; 
            border: 1px solid rgba(56, 189, 248, 0.1); 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3); 
        }

        /* Contenedor para scroll en móviles */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
        }

        table { width: 100%; border-collapse: collapse; min-width: 800px; } /* Min-width asegura que no se amontone */
        
        th { color: var(--primary); text-transform: uppercase; font-size: 0.75rem; text-align: left; padding: 15px; border-bottom: 2px solid #334155; white-space: nowrap; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 0.85rem; vertical-align: top; }
        
        .badge-status { padding: 6px 10px; border-radius: 6px; font-size: 0.7rem; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
        .status-original { background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid var(--success); }
        .status-editado { background: rgba(245, 158, 11, 0.15); color: var(--warning); border: 1px solid var(--warning); }
        .status-eliminado { background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid var(--danger); }
        
        .fila-eliminada { background: rgba(239, 68, 68, 0.05); opacity: 0.9; }
        .user-info { font-size: 0.75rem; color: #94a3b8; margin-top: 5px; line-height: 1.4; }
        
        .btn-accion { 
            color: var(--primary); 
            text-decoration: none; 
            border: 1px solid var(--primary); 
            padding: 6px 12px; 
            border-radius: 8px; 
            font-size: 0.75rem; 
            transition: 0.3s; 
            display: inline-flex; 
            align-items: center; 
            gap: 5px; 
            white-space: nowrap;
        }
        .btn-accion:hover { background: var(--primary); color: var(--bg); }
        .btn-eliminar { color: var(--danger); border-color: var(--danger); }
        .btn-eliminar:hover { background: var(--danger); color: white; }
        .btn-purgar { background: rgba(239, 68, 68, 0.1); color: #ff4d4d; border-color: #ff4d4d; }

        /* Media Queries para móviles */
        @media (max-width: 600px) {
            body { padding: 10px; }
            .header { text-align: center; justify-content: center; }
            .header div { width: 100%; text-align: center !important; }
            .stf-brand { font-size: 1.2rem; }
            .btn-logout { width: 100%; justify-content: center; margin-top: 10px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1 style="margin:0; font-size: 1.5rem;">HISTORIAL MAESTRO <span style="color:var(--primary)">STF</span></h1>
            <p style="color: #64748b; margin: 5px 0 0 0;">Panel de Auditoría y Control de Registros</p>
        </div>
        <div style="text-align: right;">
            <span style="color: var(--danger); font-weight: bold; font-size: 0.8rem;">ACCESO: <?php echo strtoupper($mi_rol); ?></span>
            <br>
            <a href="index.php" class="btn-accion" style="margin-top: 10px;"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
        </div>
    </div>

    <div class="tabla-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Fecha Folio</th>
                        <th>Auxiliar Evaluado</th>
                        <th>Detalle del Registro</th>
                        <th>Estado de Auditoría</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado->num_rows > 0): ?>
                        <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr class="<?php echo ($row['eliminado'] == 1) ? 'fila-eliminada' : ''; ?>">
                            
                            <td style="color: #cbd5e1; font-weight: bold; white-space: nowrap;">
                                <?php echo "{$row['dia']}/{$row['mes']}/{$row['anio']}"; ?>
                            </td>

                            <td>
                                <strong><?php echo $row['nombre_auxiliar']; ?></strong><br>
                                <span style="color: var(--primary); font-size: 0.75rem;"><?php echo $row['grado_auxiliar']; ?></span>
                            </td>

                            <td>
                                <span style="color: #fff; font-weight: 500;"><?php echo $row['asunto']; ?></span><br>
                                <div class="user-info">
                                    Creado por: 
                                    <?php 
                                        if (!empty($row['creador_original'])) {
                                            echo $row['creador_original'];
                                            if ($row['estado_usuario'] == 0) echo ' <span style="color:#ef4444;">(Inactivo)</span>';
                                        } else {
                                            echo '<span style="color:#ef4444; font-weight:bold;">USUARIO ELIMINADO</span>';
                                        }
                                    ?>
                                </div>
                            </td>

                            <td>
                                <?php 
                                if ($row['eliminado'] == 1) {
                                    echo '<span class="badge-status status-eliminado"><i class="fas fa-trash"></i> EN PAPELERA</span>';
                                } elseif ($row['tipo_accion'] === 'EDICIÓN DE REGISTRO') {
                                    echo '<span class="badge-status status-editado"><i class="fas fa-pen"></i> EDITADO</span>';
                                    echo '<div class="user-info">Por: '.$row['ultimo_editor'].'<br>'.date("d/m/y H:i", strtotime($row['fecha_auditoria'])).'</div>';
                                } else {
                                    echo '<span class="badge-status status-original"><i class="fas fa-check-circle"></i> ORIGINAL</span>';
                                }
                                ?>
                            </td>

                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="editar.php?id=<?php echo $row['id_anotacion']; ?>" class="btn-action btn-accion" style="color: var(--primary); border: 1px solid var(--primary); padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; text-decoration: none;">
                                        <i class="fas fa-search-plus"></i> <?php echo ($row['eliminado'] == 1) ? 'AUDITAR' : 'VER/EDITAR'; ?>
                                    </a>

                                    <?php if ($mi_rol === 'superadmin'): ?>
                                        <?php if ($row['eliminado'] == 1): ?>
                                            <a href="eliminar_definitivo.php?id=<?php echo $row['id_anotacion']; ?>" 
                                               class="btn-accion btn-purgue" 
                                               onclick="return confirm('ADVERTENCIA: ¿Eliminar este folio permanentemente?');">
                                                <i class="fas fa-skull"></i> PURGAR
                                            </a>
                                        <?php else: ?>
                                            <a href="eliminar_anotacion.php?id=<?php echo $row['id_anotacion']; ?>" 
                                               class="btn-accion btn-eliminar" 
                                               onclick="return confirm('¿Enviar a la papelera de reciclaje?');">
                                                <i class="fas fa-trash-alt"></i> ELIMINAR
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; padding: 40px; color: #64748b;">No hay registros en el historial.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>