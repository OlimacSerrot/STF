<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_usuario'])) { die("Error: Inicie sesión."); }

$id_logueado = $_SESSION['id_usuario'];
$rol_usuario = $_SESSION['rol'] ?? 'usuario';

// 1. Datos del Auxiliar
$cedula = $conn->real_escape_string($_GET['cedula'] ?? '');
$res_aux = $conn->query("SELECT * FROM auxiliares WHERE cedula = '$cedula'");
$auxiliar = $res_aux->fetch_assoc();
if (!$auxiliar) { die("Error: Auxiliar no encontrado."); }
$id_auxiliar = $auxiliar['id_auxiliar'];

// 2. LÓGICA DE FILTRADO
$condiciones = [];
$condiciones[] = "id_auxiliar = '$id_auxiliar'";
$condiciones[] = "eliminado = 0"; 

$hay_filtro_usuario = false;

if ($rol_usuario === 'admin' || $rol_usuario === 'superadmin') {
    if (isset($_GET['usuarios_filtro']) && is_array($_GET['usuarios_filtro']) && !empty(array_filter($_GET['usuarios_filtro']))) {
        $ids_seguros = array_map('intval', $_GET['usuarios_filtro']);
        $condiciones[] = "id_usuario IN (" . implode(',', $ids_seguros) . ")";
        $hay_filtro_usuario = true; 
    }
} else {
    $condiciones[] = "id_usuario = '$id_logueado'";
    $hay_filtro_usuario = true; 
}

$where_clause = " WHERE " . implode(" AND ", $condiciones);
$sql_anotaciones = "SELECT * FROM anotaciones $where_clause ORDER BY anio ASC, mes ASC, dia ASC";

// 3. Ejecución y Paginación
$anotaciones_array = [];
$res_anot = $conn->query($sql_anotaciones);
while($row = $res_anot->fetch_assoc()){ $anotaciones_array[] = $row; }

$paginas = []; $pagina_actual = []; $capacidad_maxima = 4800; $espacio_ocupado = 0;

foreach ($anotaciones_array as $anot) {
    $texto_total = ($anot['tipo_registro'] ?? '') . ($anot['asunto'] ?? '') . ($anot['descripcion'] ?? '') . ($anot['normativa'] ?? '');
    $espacio_anotacion = 700 + (strlen($texto_total) * 1.1);
    
    $mostrar_id_ahora = (empty($paginas) && ($rol_usuario === 'admin' || $rol_usuario === 'superadmin') && !$hay_filtro_usuario);
    $margen_identificacion = ($mostrar_id_ahora) ? 1600 : 0;

    if (($espacio_ocupado + $espacio_anotacion + $margen_identificacion) > $capacidad_maxima && !empty($pagina_actual)) {
        $paginas[] = $pagina_actual; $pagina_actual = []; $espacio_ocupado = 0;
    }
    $pagina_actual[] = $anot; $espacio_ocupado += $espacio_anotacion;
}
if (!empty($pagina_actual)) { $paginas[] = $pagina_actual; }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Observador - SIPV</title>
    <style>
        @page { size: 21.59cm 27.94cm; margin: 0; }
        body { margin: 0; padding: 0; font-family: Arial, sans-serif; font-size: 10pt; }
        
        @media print {
            .btn-flotante { display: none; }
            .hoja { margin: 0; box-shadow: none; page-break-after: always; }
        }

        .hoja {
            width: 21.59cm; height: 27.94cm; background: white;
            margin: 0 auto; padding: 0.8cm; box-sizing: border-box;
            display: flex; flex-direction: column;
        }

        .tabla-id { width: 100%; border-collapse: collapse; border: 1px solid black; margin-bottom: 5px; table-layout: fixed; }
        .tabla-id td { border: 1px solid black; padding: 1px 4px; vertical-align: top; height: 0.7cm; }
        
        .val-id { color: black; font-weight: bold; display: block; text-align: center; font-size: 8.2pt; line-height: 1.2; text-transform: uppercase; }
        .lbl-id { font-weight: bold; display: block; font-size: 6.2pt; color: black; }
        .sub-lbl { font-size: 5pt; text-align: center; color: black; display: block; font-weight: bold; line-height: 1; }

        .tabla-datos { width: 100%; border-collapse: collapse; table-layout: fixed; border: 1px solid black; }
        .tabla-datos td { border-left: 1px solid black; border-right: 1px solid black; vertical-align: top; overflow: hidden; word-wrap: break-word; }
        .header-row td { border: 1px solid black !important; vertical-align: middle; background: #fff; }
        
        /* Ajuste: quitamos bordes de las filas de registros */
        .fila-registro td { border-bottom: none !important; border-top: none !important; }
        
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .cabecera-gris { background: #d9d9d9; text-align: center; font-weight: bold; padding: 4px; border: 1px solid black; border-bottom: none; font-size: 8.5pt; }
        
        .btn-flotante { position: fixed; top: 20px; left: 20px; padding: 10px 20px; background: #000; color: #fff; border-radius: 5px; cursor: pointer; z-index: 1000; border: none; }
        .seccion-normativa { margin-top: 5px; font-size: 8pt; font-style: italic; color: #333; border-top: 0.5px solid #ccc; padding-top: 3px; }
    </style>
</head>
<body>

<button class="btn-flotante" onclick="window.print()">IMPRIMIR FORMATO</button>

<?php foreach ($paginas as $index => $grupo): ?>
<div class="hoja">
    <table style="width:100%; border-collapse: collapse; border: 1px solid black; margin-bottom: 0.2cm;">
        <tr>
            <td style="width:3.8cm; border:1px solid black; padding:4px; font-weight:bold; font-size:8pt;">Página <?php echo $index + 1; ?></td>
            <td rowspan="2" style="text-align:center; border:1px solid black; font-weight:bold; font-size:9pt; padding: 5px;">PROCESO: DIRECCIONAMIENTO DEL TALENTO HUMANO</td>
            <td rowspan="4" style="text-align:center; width: 3cm; border:1px solid black;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Escudo_de_la_Polic%C3%ADa_Nacional_de_Colombia.svg/800px-Escudo_de_la_Polic%C3%ADa_Nacional_de_Colombia.svg.png" style="width: 1.1cm;"><br>
                <b style="font-size: 6pt;">POLICÍA NACIONAL</b>
            </td>
        </tr>
        <tr><td style="border:1px solid black; padding:4px; font-weight:bold; font-size:8pt;">Código: 1DH-FR-0027</td></tr>
        <tr>
            <td style="border:1px solid black; padding:4px; font-weight:bold; font-size:8pt;">FECHA: 11-12-2018</td>
            <td rowspan="2" style="text-align:center; border:1px solid black; font-weight:normal; font-size:9.5pt; padding: 5px;">OBSERVADOR DE COMPORTAMIENTO Y DESEMPEÑO AUXILIARES DE POLICÍA</td>
        </tr>
        <tr><td style="border:1px solid black; padding:4px; font-weight:bold; font-size:8pt;">Versión: 0</td></tr>
    </table>

    <?php if ($index === 0 && ($rol_usuario === 'admin' || $rol_usuario === 'superadmin') && !$hay_filtro_usuario): ?>
    <table class="tabla-id">
        <colgroup>
            <col style="width: 4.8cm;"> <col style="width: 4.5cm;">
            <col style="width: 1.25cm;"> <col style="width: 1.25cm;"> 
            <col style="width: 4.5cm;"> <col style="width: 3.2cm;"> 
        </colgroup>
        <tr><td colspan="6" style="background:#D9D9D9; text-align:center; font-weight:bold; font-size:8pt; border-bottom: 1px solid black;">IDENTIFICACIÓN DEL AUXILIAR DE POLICÍA</td></tr>
        <tr>
            <td colspan="2"><span class="lbl-id">APELLIDOS Y NOMBRES:</span><span class="val-id"><?php echo $auxiliar['nombres']; ?></span></td>
            <td colspan="2"><span class="lbl-id">NÚMERO CÉDULA:</span><span class="val-id"><?php echo $auxiliar['cedula']; ?></span></td>
            <td><span class="lbl-id">LUGAR EXPEDICIÓN:</span><span class="val-id"><?php echo $auxiliar['lugar_expedicion'] ?? 'SOACHA'; ?></span></td>
            <td rowspan="4" style="text-align:center; vertical-align:middle; font-size: 5.5pt; color: #555;">Fotografía medio cuerpo 3x4 Fondo Blanco Sin Cubre cabeza</td>
        </tr>
        <tr>
            <td><span class="lbl-id">FECHA NACIMIENTO:</span><span class="val-id"><?php echo $auxiliar['fecha_nacimiento']; ?></span></td>
            <td><span class="lbl-id">LUGAR NACIMIENTO:</span><span class="val-id"><?php echo $auxiliar['lugar_nacimiento']; ?></span></td>
            <td><span class="lbl-id">G-RH:</span><span class="val-id"><?php echo $auxiliar['rh'] ?? 'O+'; ?></span></td>
            <td><span class="lbl-id">EDAD:</span><span class="val-id"><?php echo $auxiliar['edad']; ?></span></td>
            <td><span class="lbl-id">CARGO:</span><span class="val-id" style="margin-top:5px;">AUXILIAR DE POLICÍA</span></td>
        </tr>
        <tr>
            <td colspan="2"><span class="lbl-id">DIRECCIÓN RESIDENCIA:</span><span class="val-id"><?php echo $auxiliar['direccion']; ?></span></td>
            <td colspan="2"><span class="lbl-id">TELÉFONO/CELULAR:</span><span class="val-id"><?php echo $auxiliar['telefono']; ?></span></td>
            <td><span class="lbl-id">CORREO ELECTRÓNICO:</span><span class="val-id" style="font-size:7pt;"><?php echo $auxiliar['correo_electronico'] ?? 'N/A'; ?></span></td>
        </tr>
        <tr>
            <td><span class="lbl-id">UNIDAD INSTRUYE:</span><span class="val-id">MESOA</span></td>
            <td style="padding:0;">
                <table style="width:100%; height:100%; border-collapse:collapse; table-layout:fixed;">
                    <tr>
                        <td style="border:none; border-right:1px solid black; width:50%;"><span class="sub-lbl">RES. ALTA NRO.<br>DD/MM/AA</span><span class="val-id" style="font-size:7pt;"><?php echo $auxiliar['res_alta'] ?? ''; ?></span></td>
                        <td style="border:none;"><span class="sub-lbl">UNIDAD DESTINA<br>DEPENDE/LABORA</span><span class="val-id" style="font-size:7pt;"><?php echo $auxiliar['unidad_destina'] ?? ''; ?></span></td>
                    </tr>
                </table>
            </td>
            <td colspan="2" style="padding:0;"><span class="sub-lbl">RES. LICENCIA NRO.<br>DD/MM/AA</span><span class="val-id" style="font-size:7pt;"><?php echo $auxiliar['res_licencia'] ?? ''; ?></span></td>
            <td><span class="lbl-id">TIEMPO DE SERVICIO:</span><span style="font-size:7pt; font-weight:bold; display:block; text-align:center; margin-top:2px;">12M ___ 18M ___ OTRO _____</span></td>
        </tr>
        <tr><td colspan="6" style="background:#D9D9D9; text-align:center; font-weight:bold; font-size:8pt;">COMPORTAMIENTO Y DESEMPEÑO</td></tr>
    </table>
    <?php endif; ?>

    <div class="cabecera-gris">Continuación Observador Auxiliar de Policia: <?php echo $auxiliar['nombres']; ?> C.C. <?php echo $cedula; ?></div>

    <table class="tabla-datos">
        <colgroup>
            <col style="width: 0.9cm;"> <col style="width: 0.9cm;"> <col style="width: 1.0cm;">
            <col style="width: 8.2cm;">
            <col style="width: 0.9cm;"> <col style="width: 0.9cm;"> <col style="width: 1.0cm;">
            <col style="width: 3.2cm;"> <col style="width: 2.0cm;">
        </colgroup>
        <tr class="header-row bold text-center" style="font-size: 8pt; height: 0.6cm;">
            <td colspan="3">FECHA</td><td rowspan="2" style="vertical-align: middle;">REGISTROS</td><td colspan="5" style="vertical-align: middle;">ENTERADO</td>
        </tr>
        <tr class="header-row bold text-center" style="font-size: 7.5pt; height: 0.6cm;">
            <td>Día</td><td>Mes</td><td>Año</td><td>Día</td><td>Mes</td><td>Año</td><td>Firma evaluado</td><td>Procede Recurso</td>
        </tr>

        <?php foreach ($grupo as $row): ?>
        <tr class="fila-registro">
            <td class="text-center" style="padding-top: 8px;"><?php echo $row['dia']; ?></td>
            <td class="text-center" style="padding-top: 8px;"><?php echo $row['mes']; ?></td>
            <td class="text-center" style="padding-top: 8px;"><?php echo $row['anio']; ?></td>
            <td style="padding: 10px 8px; text-align: justify; font-size: 9.5pt;">
                <b style="text-decoration: underline;"><?php echo $row['tipo_registro']; ?>:</b><br>
                <?php if(!empty($row['asunto'])): ?><b>ASUNTO:</b> <?php echo $row['asunto']; ?><br><?php endif; ?>
                <b>DETALLE:</b> <?php echo $row['descripcion']; ?><br>
                <?php if(!empty($row['normativa'])): ?>
                <div class="seccion-normativa"><strong>Normativa:</strong> <?php echo $row['normativa']; ?></div>
                <?php endif; ?>
                <div style="margin-top:0.6cm; text-align:center; font-weight:bold;">
                    <?php echo $row['autoridad_nombre']; ?><br>
                    <span style="font-weight: normal; font-size:8pt;"><?php echo $row['autoridad_cargo']; ?></span>
                </div>
            </td>
            <td class="text-center" style="padding-top: 8px;"><?php echo $row['dia_ent'] ?? ''; ?></td>
            <td class="text-center" style="padding-top: 8px;"><?php echo $row['mes_ent'] ?? ''; ?></td>
            <td class="text-center" style="padding-top: 8px;"><?php echo $row['anio_ent'] ?? ''; ?></td>
            <td></td>
            <td class="text-center" style="vertical-align: middle; font-size: 8pt; color: #555;">SI / NO</td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <div style="flex-grow: 1;"></div> 
    <div style="text-align: center; font-size: 8pt; margin-top: 5px; font-weight: bold;">FORMATO NO CONTROLADO</div>
</div>
<?php endforeach; ?>

</body>
</html>