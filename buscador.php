<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
include 'db.php'; 

$resultado = null;
$auxiliar_info = null;
$usuarios_creadores = []; 
$rol_usuario = $_SESSION['rol'] ?? 'usuario'; 

if (isset($_GET['cedula'])) {
    $cc = $conn->real_escape_string($_GET['cedula']);
    $busqueda_texto = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
    
    $query_aux = "SELECT * FROM auxiliares WHERE cedula = '$cc' LIMIT 1";
    $res_aux = $conn->query($query_aux);
    $auxiliar_info = $res_aux->fetch_assoc();

    if ($auxiliar_info) {
        $id_aux = $auxiliar_info['id_auxiliar'];
        
        if ($rol_usuario === 'admin' || $rol_usuario === 'superadmin') {
            $sql_users = "SELECT DISTINCT u.id_usuario, u.nombre_completo 
                          FROM anotaciones a 
                          INNER JOIN usuarios u ON a.id_usuario = u.id_usuario 
                          WHERE a.id_auxiliar = '$id_aux' AND a.eliminado = 0";
            $res_users = $conn->query($sql_users);
            while($u = $res_users->fetch_assoc()) { $usuarios_creadores[] = $u; }
        }

        $sql_base = "SELECT a.*, u.nombre_completo as nombre_creador 
                     FROM anotaciones a
                     INNER JOIN usuarios u ON a.id_usuario = u.id_usuario
                     WHERE a.id_auxiliar = '$id_aux' AND a.eliminado = 0";

        if (!empty($busqueda_texto)) {
            $sql_base .= " AND (a.asunto LIKE '%$busqueda_texto%' OR a.descripcion LIKE '%$busqueda_texto%')";
        }

        if (($rol_usuario === 'admin' || $rol_usuario === 'superadmin') && isset($_GET['usuarios_filtro']) && !empty($_GET['usuarios_filtro'])) {
            $ids_filtrados = implode(',', array_map('intval', $_GET['usuarios_filtro']));
            $sql_base .= " AND a.id_usuario IN ($ids_filtrados)";
        } elseif ($rol_usuario === 'usuario') {
            $sql_base .= " AND a.id_usuario = '{$_SESSION['id_usuario']}'";
        }
        
        $resultado = $conn->query($sql_base . " ORDER BY a.anio DESC, a.mes DESC, a.dia DESC");
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STF - Consulta de Folios</title>
    <link rel="stylesheet" href="style.css?v=2.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Restauración de Tamaño y Estética Original */
        body { margin: 0; padding: 0; }
        
        .container-full {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .login-card-wide {
            width: 100%;
            max-width: 1100px; /* Tamaño grande restaurado */
            background: #1e293b;
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(56, 189, 248, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Buscador imponente */
        .search-container {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 15px;
            margin-bottom: 25px;
        }

        .input-box input {
            width: 100%;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid #334155;
            padding: 15px;
            border-radius: 10px;
            color: white;
            font-size: 1rem;
        }

        .btn-filtrar {
            background: #38bdf8;
            color: #0f172a;
            border: none;
            padding: 0 30px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            height: 52px;
        }

        .btn-filtrar:hover { background: #7dd3fc; transform: translateY(-2px); }

        /* Estilo de la Tabla */
        .tabla-scroll {
            width: 100%;
            overflow-x: auto;
            margin-top: 30px;
            background: rgba(15, 23, 42, 0.4);
            border-radius: 15px;
        }

        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { color: #38bdf8; text-align: left; padding: 20px; border-bottom: 2px solid #334155; font-size: 0.85rem; }
        td { padding: 20px; border-bottom: 1px solid rgba(51, 65, 85, 0.5); color: #cbd5e1; vertical-align: top; }

        .btn-pdf {
            background: #10b981;
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        /* Ajustes para móviles sin encoger el diseño en PC */
        @media (max-width: 800px) {
            .search-container { grid-template-columns: 1fr; }
            .login-card-wide { padding: 20px; }
            .header-flex { flex-direction: column; gap: 20px; text-align: center; }
        }
    </style>
</head>
<body class="index-body">

<div class="container-full">
    <div class="login-card-wide">
        <h2 class="stf-brand" style="text-align: center; font-size: 2.2rem; margin-bottom: 30px;">
            <i class="fas fa-search"></i> CONSULTA DE FOLIOS
        </h2>
        
        <form action="" method="GET">
            <div class="search-container">
                <div class="input-box">
                    <input type="text" name="cedula" placeholder="Cédula del Auxiliar..." value="<?php echo htmlspecialchars($_GET['cedula'] ?? ''); ?>" required>
                </div>
                <div class="input-box">
                    <input type="text" name="q" placeholder="Buscar en anotaciones (Ej: Disciplina)..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn-filtrar">
                    <i class="fas fa-filter"></i> FILTRAR
                </button>
            </div>

            <?php if ($auxiliar_info && !empty($usuarios_creadores)): ?>
                <div style="background: rgba(56, 189, 248, 0.05); padding: 15px; border-radius: 10px; margin-bottom: 20px; border: 1px dashed #38bdf8;">
                    <strong style="color: #38bdf8; font-size: 0.8rem;">FILTRAR POR AUTORIDAD:</strong>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px;">
                        <?php foreach($usuarios_creadores as $uc): ?>
                            <label style="color: #94a3b8; font-size: 0.8rem; cursor: pointer;">
                                <input type="checkbox" name="usuarios_filtro[]" value="<?php echo $uc['id_usuario']; ?>" <?php if(isset($_GET['usuarios_filtro']) && in_array($uc['id_usuario'], $_GET['usuarios_filtro'])) echo 'checked'; ?>>
                                <?php echo htmlspecialchars($uc['nombre_completo']); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </form>

        <?php if ($auxiliar_info): ?>
            <div class="header-flex" style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #334155; pt: 25px; margin-top: 25px;">
                <div style="padding-top: 20px;">
                    <h3 style="color: #38bdf8; margin: 0; font-size: 1.5rem;"><?php echo strtoupper($auxiliar_info['nombres']); ?></h3>
                    <p style="color: #64748b; margin: 5px 0;">CC: <?php echo $auxiliar_info['cedula']; ?></p>
                </div>
                <a href="reporte.php?<?php echo http_build_query($_GET); ?>" target="_blank" class="btn-pdf">
                    <i class="fas fa-file-pdf"></i> EXPORTAR RESULTADOS (PDF)
                </a>
            </div>

            <div class="tabla-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>FECHA</th>
                            <th>REGISTRO Y DESCRIPCIÓN</th>
                            <th>AUTORIDAD</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado && $resultado->num_rows > 0): ?>
                            <?php while($row = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td style="color: #38bdf8; font-weight: bold;">
                                    <?php echo sprintf("%02d/%02d/%d", $row['dia'], $row['mes'], $row['anio']); ?>
                                </td>
                                <td>
                                    <div style="color: #fff; font-weight: bold; margin-bottom: 5px;"><?php echo $row['tipo_registro']; ?></div>
                                    <div style="font-size: 0.9rem; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></div>
                                    <div style="font-size: 0.75rem; color: #38bdf8; margin-top: 10px; opacity: 0.8;">Transcrito por: <?php echo $row['nombre_creador']; ?></div>
                                </td>
                                <td style="font-size: 0.85rem;">
                                    <strong><?php echo $row['autoridad_nombre']; ?></strong><br>
                                    <span style="color: #64748b;"><?php echo $row['autoridad_cargo']; ?></span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align: center; padding: 50px; color: #fbbf24;">No se encontraron registros activos.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: #64748b; text-decoration: none; font-size: 0.9rem;"><i class="fas fa-arrow-left"></i> Volver al Inicio</a>
        </div>
    </div>
</div>

</body>
</html>