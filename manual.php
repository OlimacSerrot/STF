<?php
session_start();

// 1. Verificación de sesión unificada
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// 2. Captura de datos reales del oficial
$nombre_usuario = $_SESSION['nombre_completo'] ?? 'Oficial';
$rol_usuario    = $_SESSION['rol'] ?? 'usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>STF - Manual de Operación</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=1.6"> 
    <style>
        :root {
            --primary-neon: #38bdf8; /* Azul neón para seguir tu estilo */
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
        }

        body {
            background-color: var(--bg-dark);
            color: #f1f5f9;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        /* Contenido del Manual con estética futurista */
        .manual-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 40px;
            background: var(--card-bg);
            border: 1px solid rgba(56, 189, 248, 0.1);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .section-header {
            color: var(--primary-neon);
            border-left: 4px solid var(--primary-neon);
            padding-left: 15px;
            margin-top: 40px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.2rem;
        }

        .tech-card {
            background: rgba(15, 23, 42, 0.6);
            padding: 20px;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 8px;
            margin: 20px 0;
            line-height: 1.6;
        }

        .highlight { color: #facc15; font-family: monospace; font-weight: bold; }

        .print-tip {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: rgba(56, 189, 248, 0.05);
            border-radius: 10px;
            margin-bottom: 10px;
        }

        @media print {
            .navbar, .btn-logout { display: none !important; }
            .manual-container { border: none; width: 100%; background: white; color: black; box-shadow: none; }
            .section-header { color: black; border-left: 4px solid black; }
            .highlight { color: black; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-logo">
            <i class="fas fa-book-bookmark"></i> STF // MANUAL TÉCNICO
        </div>
        
        <div class="nav-user-area">
            <div class="user-tag">
                <span>Operador:</span>
                <b><?php echo htmlspecialchars($nombre_usuario); ?></b>
                <small style="display:block; color:var(--primary-neon); font-size:0.6rem; text-transform:uppercase;">
                    Acceso: <?php echo $rol_usuario; ?>
                </small>
            </div>
            <a href="index.php" class="btn-logout">
                <i class="fas fa-arrow-left"></i> VOLVER
            </a>
        </div>
    </nav>

    <div class="manual-container">
        <header style="text-align: center; margin-bottom: 50px;">
            <i class="fas fa-microchip" style="font-size: 3rem; color: var(--primary-neon); margin-bottom: 20px;"></i>
            <h1 style="font-size: 2.2rem; letter-spacing: 4px; margin: 0;">DOCUMENTACIÓN STF</h1>
            <p style="opacity: 0.5; text-transform: uppercase; font-size: 0.8rem; margin-top: 10px;">Sistema de Transcripción de Folio - SIJIN MESOA</p>
        </header>

        <h2 class="section-header">1. PROPÓSITO DEL DESARROLLO</h2>
        <p>El aplicativo <strong>STF</strong> (Sistema de Transcripción de Folio) ha sido diseñado por <strong>OLIMACSERROT</strong> para digitalizar y estandarizar los libros de folios físicos. Su implementación busca optimizar la gestión del Grupo de Investigación Criminalística en la región.</p>

        <h2 class="section-header">2. ARQUITECTURA DE DATOS</h2>
        <div class="tech-card">
            <p>El sistema utiliza una base de datos relacional que vincula directamente al <strong>Oficial Evaluador</strong> con el <strong>Auxiliar de Policía</strong>. Cada registro se asocia mediante el ID único de usuario para garantizar la trazabilidad de la información según la normativa institucional.</p>
        </div>

        <h2 class="section-header">3. CONFIGURACIÓN DE SALIDA (IMPRESIÓN)</h2>
        <p>Para asegurar que los reportes generados coincidan con el formato oficial, siga estos parámetros en su navegador:</p>
        
        <div class="print-tip">
            <i class="fas fa-file-invoice" style="color:var(--primary-neon); font-size: 1.5rem;"></i>
            <span><strong>Tamaño de Papel:</strong> Configurar como <b>Oficio / Legal</b>.</span>
        </div>
        
        <div class="print-tip">
            <i class="fas fa-arrows-to-dot" style="color:var(--primary-neon); font-size: 1.5rem;"></i>
            <span><strong>Márgenes:</strong> Establecer en <b>"Ninguno"</b> para evitar cortes en el diseño.</span>
        </div>
        
        <div class="print-tip">
            <i class="fas fa-wand-magic-sparkles" style="color:var(--primary-neon); font-size: 1.5rem;"></i>
            <span><strong>Gráficos de Fondo:</strong> Debe estar <b>Activado</b> para visualizar logos y marcas de agua.</span>
        </div>

        <h2 class="section-header">4. SEGURIDAD Y ROLES</h2>
        <p>El sistema cuenta con tres niveles de acceso definidos: <span class="highlight">USUARIO</span>, <span class="highlight">ADMIN</span> y <span class="highlight">SUPERADMIN</span>. Los administradores tienen acceso al historial global de registros y al panel de control de usuarios.</p>

        <footer style="margin-top: 80px; text-align: center; font-size: 0.75rem; opacity: 0.4; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
            SISTEMA DE TRANSCRIPCIÓN DE FOLIO - STF // MESOA 2026 // TECNOLOGÍA POLICIAL
        </footer>
    </div>

</body>
</html>