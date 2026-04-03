<?php
session_start();
// 1. VERIFICACIÓN DE SESIÓN
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$id_logueado = $_SESSION['id_usuario'];
$rol_usuario = $_SESSION['rol'] ?? 'usuario';

// Obtener el ID de la anotación a editar
$id_anotacion = $_GET['id'] ?? '';

// CONSULTA: Traemos los datos y el estado de 'eliminado'
$query = "SELECT a.*, aux.nombres 
          FROM anotaciones a 
          INNER JOIN auxiliares aux ON a.id_auxiliar = aux.id_auxiliar 
          WHERE a.id_anotacion = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_anotacion);
$stmt->execute();
$resultado = $stmt->get_result();
$data = $resultado->fetch_assoc();

if (!$data) {
    echo "Registro no encontrado.";
    exit();
}

// --- BLOQUE DE SEGURIDAD PARA PAPELERA ---
if ($data['eliminado'] == 1) {
    if ($rol_usuario !== 'superadmin') {
        echo "<script>
                alert('ACCESO DENEGADO: Este folio se encuentra en la papelera de reciclaje.');
                window.location.href = 'mis_registros.php';
              </script>";
        exit();
    }
}

// SEGURIDAD: Propiedad del registro
if ($rol_usuario !== 'admin' && $rol_usuario !== 'superadmin' && $data['id_usuario'] != $id_logueado) {
    die("No tiene permisos para editar este registro.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Folio - STF MESOA</title>
    <link rel="stylesheet" href="style.css?v=1.9">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .input-box textarea {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            color: white;
            border-radius: 10px;
            padding: 15px;
            font-family: inherit;
            outline: none;
        }

        /* MEJORA DE VISIBILIDAD PARA MODO LECTURA */
        .input-readonly {
            background: rgba(255, 255, 255, 0.08) !important;
            color: #38bdf8 !important; /* Azul brillante para leer claramente */
            cursor: default;
            border: 1px solid rgba(56, 189, 248, 0.3) !important;
            pointer-events: none;
            font-weight: 500;
        }

        .alerta-papelera {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid #ef4444;
            color: #ef4444;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }

        .opcional-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed #334155;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .fecha-grid { display: flex; gap: 10px; }
    </style>
</head>
<body class="index-body">

    <div class="container-main">
        <div class="login-card" style="max-width: 800px; text-align: left; margin: auto;">
            
            <?php if ($data['eliminado'] == 1): ?>
                <div class="alerta-papelera">
                    <i class="fas fa-exclamation-triangle"></i> MODO AUDITORÍA: ESTE FOLIO ESTÁ EN LA PAPELERA
                </div>
            <?php endif; ?>

            <h2 class="stf-brand" style="font-size: 2rem; text-align: center;">EDITAR REGISTRO</h2>
            <p style="text-align: center; color: #94a3b8; font-size: 0.8rem; letter-spacing: 2px; margin-bottom: 30px;">
                ACTUALIZACIÓN DE FOLIO HISTÓRICO - <?php echo strtoupper($data['nombres']); ?>
            </p>
            
            <form action="actualizar.php" method="POST">
                <input type="hidden" name="id_anotacion" value="<?php echo $data['id_anotacion']; ?>">

                <div class="input-box">
                    <label><i class="fas fa-lock"></i> FECHA DE LA ANOTACIÓN (No editable)</label>
                    <div class="fecha-grid">
                        <input type="number" value="<?php echo $data['dia']; ?>" class="input-readonly" readonly style="width: 20%;">
                        <input type="number" value="<?php echo $data['mes']; ?>" class="input-readonly" readonly style="width: 20%;">
                        <input type="number" value="<?php echo $data['anio']; ?>" class="input-readonly" readonly style="width: 30%;">
                    </div>
                </div>

                <div class="input-box">
                    <label><i class="fas fa-lock"></i> TIPO DE REGISTRO</label>
                    <input type="text" class="input-readonly" value="<?php echo $data['tipo_registro']; ?>" readonly>
                </div>

                <div class="input-box">
                    <label><i class="fas fa-bookmark"></i> ASUNTO</label>
                    <input type="text" name="asunto" value="<?php echo $data['asunto']; ?>" 
                           class="<?php echo ($data['eliminado'] == 1) ? 'input-readonly' : ''; ?>" 
                           <?php echo ($data['eliminado'] == 1) ? 'readonly' : 'required'; ?>>
                </div>

                <div class="input-box">
                    <label><i class="fas fa-align-left"></i> DETALLE</label>
                    <textarea name="descripcion" rows="8" 
                              class="<?php echo ($data['eliminado'] == 1) ? 'input-readonly' : ''; ?>" 
                              <?php echo ($data['eliminado'] == 1) ? 'readonly' : 'required'; ?>><?php echo $data['descripcion']; ?></textarea>
                </div>

                <div class="input-box">
                    <label><i class="fas fa-gavel"></i> NORMATIVA APLICADA</label>
                    <input type="text" name="normativa" value="<?php echo $data['normativa']; ?>" 
                           class="<?php echo ($data['eliminado'] == 1) ? 'input-readonly' : ''; ?>" 
                           <?php echo ($data['eliminado'] == 1) ? 'readonly' : 'required'; ?>>
                </div>

                <div class="opcional-box">
                    <label style="color: #94a3b8; font-size: 0.9rem;"><i class="fas fa-clock"></i> FECHA DE ENTERADO</label>
                    <div class="fecha-grid" style="margin-top: 10px;">
                        <input type="number" name="dia_ent" value="<?php echo $data['dia_ent']; ?>" 
                               class="<?php echo ($data['eliminado'] == 1) ? 'input-readonly' : ''; ?>" style="width: 20%;"
                               <?php echo ($data['eliminado'] == 1) ? 'readonly' : ''; ?>>
                        <input type="number" name="mes_ent" value="<?php echo $data['mes_ent']; ?>" 
                               class="<?php echo ($data['eliminado'] == 1) ? 'input-readonly' : ''; ?>" style="width: 20%;"
                               <?php echo ($data['eliminado'] == 1) ? 'readonly' : ''; ?>>
                        <input type="number" name="anio_ent" value="<?php echo $data['anio_ent']; ?>" 
                               class="<?php echo ($data['eliminado'] == 1) ? 'input-readonly' : ''; ?>" style="width: 30%;"
                               <?php echo ($data['eliminado'] == 1) ? 'readonly' : ''; ?>>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <?php if ($data['eliminado'] == 0): ?>
                        <button type="submit" class="btn-entrar" style="flex: 2; margin: 0; background: #38bdf8; color: #000;">
                            <i class="fas fa-sync-alt"></i> ACTUALIZAR FOLIO
                        </button>
                    <?php endif; ?>

                    <a href="mis_registros.php" class="btn-logout" style="flex: 1; text-decoration: none; display: flex; align-items: center; justify-content: center; background: #334155; color: white; border-radius: 10px;">
                        <?php echo ($data['eliminado'] == 1) ? 'VOLVER AL HISTORIAL' : 'CANCELAR'; ?>
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>