<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'superadmin') {
    header("Location: index.php");
    exit();
}
include 'db.php';

// 1. Consulta de Folios
$query_folios = "SELECT a.id_anotacion, a.dia, a.mes, a.anio, a.asunto, aux.nombres 
                 FROM anotaciones a 
                 INNER JOIN auxiliares aux ON a.id_auxiliar = aux.id_auxiliar 
                 WHERE a.eliminado = 1 
                 ORDER BY a.fecha_registro DESC";
$res_folios = $conn->query($query_folios);

// 2. Consulta de Usuarios
$query_users = "SELECT id_usuario, nombre_completo, correo, rol 
                FROM usuarios 
                WHERE estado = 0 
                ORDER BY fecha_creacion DESC";
$res_users = $conn->query($query_users);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Recuperación - STF</title>
    <link rel="stylesheet" href="style.css?v=2.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Estructura Principal Adaptativa */
        .container-recuperacion {
            width: 95%;
            max-width: 1200px; /* Más ancho para que no se vea pequeño */
            margin: 20px auto;
            padding: 20px;
        }

        .card-dual {
            background: #1e293b;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(56, 189, 248, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Pestañas Responsive */
        .tab-container {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            border-bottom: 2px solid #334155;
            padding-bottom: 15px;
            flex-wrap: wrap; /* Para que bajen en móviles */
        }

        .tab-btn { 
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid #334155;
            color: #94a3b8;
            padding: 12px 25px;
            cursor: pointer;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1; /* Crecen por igual */
            justify-content: center;
            min-width: 200px;
        }

        .tab-btn.active {
            background: rgba(56, 189, 248, 0.15);
            border-color: #38bdf8;
            color: #38bdf8;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.1);
        }

        /* Tablas con Scroll Horizontal en Móviles */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px; /* Evita que se amontone el texto */
        }

        th {
            background: rgba(30, 41, 59, 0.8);
            color: #38bdf8;
            text-align: left;
            padding: 18px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 18px;
            border-bottom: 1px solid rgba(51, 65, 85, 0.5);
            color: #cbd5e1;
            font-size: 0.9rem;
        }

        tr:hover { background: rgba(255, 255, 255, 0.02); }

        .btn-action {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.2s;
            text-decoration: none;
        }

        .btn-restore { color: #10b981; background: rgba(16, 185, 129, 0.1); }
        .btn-restore:hover { background: #10b981; color: white; }

        .btn-purgue { color: #ef4444; background: rgba(239, 68, 68, 0.1); }
        .btn-purgue:hover { background: #ef4444; color: white; }

        .btn-view { color: #38bdf8; background: rgba(56, 189, 248, 0.1); }
        .btn-view:hover { background: #38bdf8; color: white; }

        .tab-content { display: none; animation: slideUp 0.4s ease-out; }
        .tab-content.active { display: block; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Ajustes para Pantallas Pequeñas */
        @media (max-width: 600px) {
            .card-dual { padding: 15px; }
            .stf-brand { font-size: 1.4rem; }
            .tab-btn { font-size: 0.8rem; padding: 10px; }
        }
    </style>
</head>
<body class="index-body">

    <div class="container-recuperacion">
        <div class="card-dual">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h2 class="stf-brand" style="margin:0;"><i class="fas fa-recycle"></i> CENTRO DE RECUPERACIÓN</h2>
                    <p style="color: #64748b; font-size: 0.9rem; margin-top: 5px;">Control total sobre registros inactivos</p>
                </div>
                <a href="index.php" class="btn-logout" style="text-decoration: none; padding: 10px 20px; font-size: 0.8rem;">
                    <i class="fas fa-arrow-left"></i> VOLVER AL PANEL
                </a>
            </div>

            <div class="tab-container">
                <button class="tab-btn active" onclick="openTab(event, 'tabFolios')">
                    <i class="fas fa-file-invoice"></i> FOLIOS EN PAPELERA (<?php echo $res_folios->num_rows; ?>)
                </button>
                <button class="tab-btn" onclick="openTab(event, 'tabUsuarios')">
                    <i class="fas fa-user-slash"></i> USUARIOS INACTIVOS (<?php echo $res_users->num_rows; ?>)
                </button>
            </div>

            <div id="tabFolios" class="tab-content active">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Auxiliar</th>
                                <th>Asunto del Registro</th>
                                <th style="text-align: center;">Gestión</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res_folios->num_rows > 0): ?>
                                <?php while($row = $res_folios->fetch_assoc()): ?>
                                    <tr>
                                        <td><span style="color: #38bdf8; font-weight: bold;"><?php echo "{$row['dia']}/{$row['mes']}/{$row['anio']}"; ?></span></td>
                                        <td><strong><?php echo $row['nombres']; ?></strong></td>
                                        <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?php echo $row['asunto']; ?>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 10px; justify-content: center;">
                                                <a href="editar.php?id=<?php echo $row['id_anotacion']; ?>" class="btn-action btn-view" title="Ver Detalles"><i class="fas fa-eye"></i></a>
                                                <a href="restaurar.php?id=<?php echo $row['id_anotacion']; ?>" class="btn-action btn-restore" title="Restaurar" onclick="return confirm('¿Devolver al historial activo?')"><i class="fas fa-undo"></i></a>
                                                <a href="eliminar_definitivo.php?id=<?php echo $row['id_anotacion']; ?>" class="btn-action btn-purgue" title="Eliminar Permanente" onclick="return confirm('¡PELIGRO! Se borrará para siempre.')"><i class="fas fa-skull"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" style="text-align: center; padding: 50px; color: #475569;">No se encontraron folios eliminados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tabUsuarios" class="tab-content">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Funcionario</th>
                                <th>Correo Institucional</th>
                                <th>Rol</th>
                                <th style="text-align: center;">Gestión</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res_users->num_rows > 0): ?>
                                <?php while($user = $res_users->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo $user['nombre_completo']; ?></strong></td>
                                        <td><?php echo $user['correo']; ?></td>
                                        <td><span style="background: rgba(148, 163, 184, 0.1); padding: 5px 10px; border-radius: 6px; font-size: 0.75rem;"><?php echo strtoupper($user['rol']); ?></span></td>
                                        <td>
                                            <div style="display: flex; gap: 10px; justify-content: center;">
                                                <a href="restaurar_usuario.php?id=<?php echo $user['id_usuario']; ?>" class="btn-action btn-restore" title="Reactivar Usuario" onclick="return confirm('¿Restaurar acceso?')"><i class="fas fa-user-check"></i></a>
                                                <a href="purgar_usuario.php?id=<?php echo $user['id_usuario']; ?>" class="btn-action btn-purgue" title="Eliminar Permanente" onclick="return confirm('¿Borrar usuario definitivamente?')"><i class="fas fa-user-times"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" style="text-align: center; padding: 50px; color: #475569;">No hay usuarios en la papelera.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>