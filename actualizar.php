<?php
session_start();
include 'db.php';

// 1. SEGURIDAD: Verificar sesión y que sea un método POST
if (!isset($_SESSION['id_usuario']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

// 2. CAPTURA DE DATOS DEL FORMULARIO
$id_anotacion = mysqli_real_escape_string($conn, $_POST['id_anotacion']);
$asunto       = mysqli_real_escape_string($conn, $_POST['asunto']);
$descripcion  = mysqli_real_escape_string($conn, $_POST['descripcion']);
$normativa    = mysqli_real_escape_string($conn, $_POST['normativa']);

// Fechas de Enterado (Si están vacías, enviamos NULL a la DB)
$dia_ent  = !empty($_POST['dia_ent']) ? (int)$_POST['dia_ent'] : 'NULL';
$mes_ent  = !empty($_POST['mes_ent']) ? (int)$_POST['mes_ent'] : 'NULL';
$anio_ent = !empty($_POST['anio_ent']) ? (int)$_POST['anio_ent'] : 'NULL';

// Datos del usuario logueado para la auditoría
$nombre_usuario_operador = $_SESSION['nombre_completo'] ?? 'Usuario Sistema';

// 3. INICIO DE TRANSACCIÓN (Opcional pero recomendado para integridad)
$conn->begin_transaction();

try {
    // A. ACTUALIZAR LA ANOTACIÓN
    // Nota: No actualizamos 'dia', 'mes', 'anio' ni 'tipo_registro' por seguridad histórica.
    $sql_update = "UPDATE anotaciones SET 
                    asunto = ?, 
                    descripcion = ?, 
                    normativa = ?, 
                    dia_ent = $dia_ent, 
                    mes_ent = $mes_ent, 
                    anio_ent = $anio_ent 
                   WHERE id_anotacion = ?";

    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sssi", $asunto, $descripcion, $normativa, $id_anotacion);
    $stmt->execute();

    // B. INSERTAR EN LA TABLA DE AUDITORÍA (stf_notificaciones)
    $accion = "EDICIÓN DE REGISTRO";
    $estado = "EXITOSO";
    
    $sql_audit = "INSERT INTO stf_notificaciones (usuario_nombre, accion, folio_afectado, fecha_hora, estado) 
                  VALUES (?, ?, ?, NOW(), ?)";
    
    $stmt_audit = $conn->prepare($sql_audit);
    $stmt_audit->bind_param("ssis", $nombre_usuario_operador, $accion, $id_anotacion, $estado);
    $stmt_audit->execute();

    // Confirmar cambios
    $conn->commit();

    // 4. RESPUESTA AL USUARIO
    echo "<script>
            alert('¡Registro actualizado y auditado correctamente!');
            window.location.href = 'historial.php';
          </script>";

} catch (Exception $e) {
    // Si algo falla, revertimos todo
    $conn->rollback();
    echo "Error al procesar la actualización: " . $e->getMessage();
}

$conn->close();
?>