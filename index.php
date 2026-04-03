<?php
session_start();

// 1. Verificación con el nuevo nombre de variable
if (!isset($_SESSION['id_usuario'])) { 
    header("Location: login.php");
    exit();
}

include 'db.php';

// 2. Capturamos los datos usando los nombres unificados
$nombre_usuario = $_SESSION['nombre_completo'] ?? 'Oficial';
$rol_usuario    = $_SESSION['rol'] ?? 'usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STF - Panel Principal</title>
    <link rel="stylesheet" href="style.css?v=1.4">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="index-body">

    <nav class="navbar">
        <div class="nav-logo">
            <i class="fas fa-shield-halved"></i> STF
        </div>
        
        <div class="nav-user-area">
            <div class="user-tag">
                <span>Sesión Iniciada:</span>
                <b><?php echo htmlspecialchars($nombre_usuario); ?></b>
                <small style="display:block; color:#38bdf8; font-size:0.6rem; text-transform:uppercase;">
                    Rol: <?php echo $rol_usuario; ?>
                </small>
            </div>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-power-off"></i> SALIR
            </a>
        </div>
    </nav>

    <div class="container-main">
        <h1 class="main-title">SISTEMA DE TRANSCRIPCION DE FOLIO</h1>
        <p class="sub-title">Gestión de Folio y Observadores AXP</p>

        <div class="menu-grid">
            <a href="registro.php" class="menu-card">
                <i class="fas fa-file-signature"></i>
                <span>NUEVA ANOTACIÓN</span>
            </a>

            <a href="buscador.php" class="menu-card" style="border-color: #bfbfbf;">
                <i class="fas fa-magnifying-glass" style="color: #bfbfbf;"></i>
                <span style="color: #bfbfbf";>CONSULTAR FOLIO</span>
            </a>

            <a href="mis_registros.php" class="menu-card card-highlight" style="border-color: #ff8c00;">
                <i class="fas fa-clipboard-list" style="color: #ff8c00;" ></i>
                <span style="color: #ff8c00;" >MIS REGISTROS REALIZADOS</span>
            </a>

            <a href="manual.php" class="menu-card"style="border-color: #ff3300;">
                <i class="fas fa-book-open" style="color: #ff3300;" ></i>
                <span  style="color: #ff3300;" >MANUAL TÉCNICO</span>
            </a>

            <?php if ($rol_usuario === 'admin' || $rol_usuario === 'superadmin'): ?>
            <a href="admin_panel.php" class="menu-card" style="border-color: #fbbf24;">
                <i class="fas fa-user-shield" style="color: #fbbf24;"></i>
                <span style="color: #fbbf24;">PANEL DE CONTROL</span>
            </a>
            
            <a href="historial.php" class="menu-card" style="border-color: #85fb24;">
                <i class="fas fa-history" style="color: #85fb24;"></i>
                <span style="color: #85fb24;">HISTORIAL / LOGS</span>
            </a>
            <?php endif; ?>
            
        </div>
        <?php if ($_SESSION['rol'] === 'superadmin'): ?>
    <div class="admin-section" style="margin-top: 20px; border-top: 1px solid #334155; padding-top: 20px;">
        <h3 style="color: #ef4444; font-size: 0.9rem; letter-spacing: 1px;">
            <i class="fas fa-user-shield"></i> PANEL DE CONTROL MAESTRO
        </h3>
        <a href="papelera.php" class="btn-papelera" style="text-decoration: none; display: inline-flex; align-items: center; gap: 10px; background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 12px 20px; border-radius: 10px; border: 1px solid #ef4444; margin-top: 10px; transition: 0.3s;">
            <i class="fas fa-trash-alt"></i> 
            <span>GESTIONAR PAPELERA DE RECICLAJE</span>
        </a>
    </div>
<?php endif; ?>

        <footer style="margin-top: 80px; opacity: 0.5; font-size: 0.8rem; text-align: center;">
            <p>ELABORADO POR EL OLIMACSERROT</p>
        </footer>
    </div>

</body>
</html>