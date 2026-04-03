<?php
session_start();
include 'db.php'; 

if (!isset($conn)) {
    die("Error de conexión");
}

// 1. CAPTURA DE SESIÓN
$id_oficial = $_SESSION['id_usuario'] ?? 0;
$rol_usuario = $_SESSION['rol'] ?? 'usuario';

if ($id_oficial == 0) {
    echo "<script>alert('Sesión expirada'); window.location.href='login.php';</script>";
    exit();
}

// 2. CAPTURA DE DATOS COMUNES (ANOTACIÓN)
$cedula_auxiliar  = $_POST['cedula_auxiliar'];
$nombres_auxiliar = strtoupper($_POST['nombres_visual']);
$unidad_instruye  = $_POST['unidad_instruye'];
$dia              = $_POST['dia'];
$mes              = $_POST['mes'];
$anio             = $_POST['anio'];
$tipo_registro    = $_POST['tipo_registro'];
$asunto           = $_POST['asunto']; 
$descripcion      = $_POST['descripcion']; 
$normativa        = $_POST['normativa']; 
$autoridad_nombre = $_POST['autoridad_nombre'];
$autoridad_cargo  = $_POST['autoridad_cargo'];

// 3. LÓGICA PARA EL AUXILIAR (BUSCAR O CREAR)
$check_aux = $conn->prepare("SELECT id_auxiliar FROM auxiliares WHERE cedula = ?");
$check_aux->bind_param("s", $cedula_auxiliar);
$check_aux->execute();
$res_check = $check_aux->get_result();

if ($res_check->num_rows > 0) {
    // EL AUXILIAR YA EXISTE
    $row_aux = $res_check->fetch_assoc();
    $id_final_auxiliar = $row_aux['id_auxiliar'];
} else {
    // EL AUXILIAR ES NUEVO - REQUIERE DATOS DE CREACIÓN (SOLO ADMIN)
    if ($rol_usuario === 'admin' || $rol_usuario === 'superadmin') {
        
        $lugar_exp      = $_POST['lugar_expedicion'] ?? 'NO REGISTRA';
        $f_nacimiento   = $_POST['fecha_nacimiento'] ?? '2000-01-01';
        $l_nacimiento   = $_POST['lugar_nacimiento'] ?? 'NO REGISTRA';
        $rh             = $_POST['rh'] ?? 'N/A';
        $edad           = $_POST['edad'] ?? 0;
        $direccion      = $_POST['direccion'] ?? 'NO REGISTRA';
        $telefono       = $_POST['telefono'] ?? '0';
        $correo         = $_POST['correo_electronico'] ?? 'no@correo.com';

        $ins_aux = $conn->prepare("INSERT INTO auxiliares (cedula, nombres, unidad_instruye, lugar_expedicion, lugar_nacimiento, fecha_nacimiento, rh, edad, direccion, telefono, correo_electronico) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $ins_aux->bind_param("sssssssisss", 
            $cedula_auxiliar, $nombres_auxiliar, $unidad_instruye, 
            $lugar_exp, $l_nacimiento, $f_nacimiento, $rh, 
            $edad, $direccion, $telefono, $correo
        );
        
        if(!$ins_aux->execute()){
            die("Error al crear perfil de auxiliar: " . $ins_aux->error);
        }
        $id_final_auxiliar = $conn->insert_id;
    } else {
        echo "<script>alert('❌ El auxiliar no existe. Solo un Administrador puede crear folios nuevos.'); window.history.back();</script>";
        exit();
    }
}

// 4. INSERT DE LA ANOTACIÓN
$sql = "INSERT INTO anotaciones (id_auxiliar, id_usuario, dia, mes, anio, tipo_registro, asunto, descripcion, normativa, autoridad_nombre, autoridad_cargo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiissssss", 
    $id_final_auxiliar, 
    $id_oficial, 
    $dia, 
    $mes, 
    $anio, 
    $tipo_registro, 
    $asunto, 
    $descripcion, 
    $normativa, 
    $autoridad_nombre, 
    $autoridad_cargo
);

if ($stmt->execute()) {
    echo "<script>alert('✅ Registro y Folio actualizados correctamente.'); window.location.href='index.php';</script>";
} else {
    echo "Error al guardar anotación: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>