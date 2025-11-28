<?php
session_start();
ob_start();
include 'db.php';

// 1. SEGURIDAD
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if (!isset($_SESSION['pj_activo'])) { header("Location: dashboard.php"); exit; }

$pj = $_SESSION['pj_activo'];
$mensaje = "";

// 2. PROCESAR FORMULARIOS
if (isset($_POST['tramite'])) {
    $pid = $pj['id'];
    $tipo = $_POST['tramite'];

    // TRAMITE: LICENCIA CIVIL (PF o CCW)
    if ($tipo == 'PF_CIVIL') {
        $subtipo = $conn->real_escape_string($_POST['tipo_licencia']); 
        $arma_mod = $conn->real_escape_string($_POST['arma_modelo']);
        $arma_ser = $conn->real_escape_string($_POST['arma_serial']);
        $motivo = $conn->real_escape_string($_POST['motivo']);
        
        // Concatenamos las respuestas del cuestionario al motivo para guardarlo todo
        $cuestionario = "\n[Antecedentes: " . $_POST['q_antecedentes'] . "] [Salud Mental: " . $_POST['q_salud'] . "]";
        $motivo_final = $motivo . $cuestionario;

        $conn->query("INSERT INTO solicitudes_pf (personaje_id, tipo, arma_modelo, arma_serial, motivo) VALUES ($pid, '$subtipo', '$arma_mod', '$arma_ser', '$motivo_final')");
        $mensaje = "<div class='alert alert-success text-center shadow-sm'><strong>Solicitud ($subtipo) Registrada.</strong></div>";
    }
    // TRAMITE: GUARD CARD
    elseif ($tipo == 'GC') {
        $emp = $conn->real_escape_string($_POST['empresa']);
        $mot = $conn->real_escape_string($_POST['motivo']);
        $conn->query("INSERT INTO solicitudes_gc (personaje_id, empresa_seguridad, motivo) VALUES ($pid, '$emp', '$mot')");
        $mensaje = "<div class='alert alert-success text-center shadow-sm'><strong>Solicitud de Guard Card Enviada.</strong></div>";
    }
    // TRAMITE: REPORTE DE ROBO
    elseif ($tipo == 'ROBO') {
        $mod = $conn->real_escape_string($_POST['modelo']);
        $ser = $conn->real_escape_string($_POST['serial']);
        $det = $conn->real_escape_string($_POST['detalles']);
        $conn->query("INSERT INTO reportes_robo (personaje_id, modelo_arma, numero_serie, detalles_robo) VALUES ($pid, '$mod', '$ser', '$det')");
        $mensaje = "<div class='alert alert-success text-center shadow-sm'><strong>Reporte de Robo Archivado.</strong></div>";
    }
    // TRAMITE: LEO CCW
    elseif ($tipo == 'LEO') {
        $ape = $conn->real_escape_string($_POST['apellido']);
        $nom = $conn->real_escape_string($_POST['nombre']);
        $seg = $conn->real_escape_string($_POST['segundo_nombre']);
        $tel = $conn->real_escape_string($_POST['telefono']);
        $ran = $conn->real_escape_string($_POST['rango']);
        $pf  = isset($_POST['pf_check']) ? 1 : 0;
        $fot = isset($_POST['photo_check']) ? 1 : 0;
        $arma_mod = $conn->real_escape_string($_POST['arma_modelo']);
        $arma_ser = $conn->real_escape_string($_POST['arma_serial']);
        $ley = isset($_POST['leyo_restricciones']) ? 1 : 0;
        $ext = $_POST['info_extra'];
        $det = $conn->real_escape_string($_POST['detalles_extra']);
        $nim = $conn->real_escape_string($_POST['nombre_impreso']);
        $fec = $conn->real_escape_string($_POST['fecha_firma']);
        $fir = "Firma Digital Verificada: " . $pj['nombre_completo'];

        if ($ley == 1) {
            $conn->query("INSERT INTO solicitudes_leo_ccw (personaje_id, apellido, nombre, segundo_nombre, telefono, rango, posee_pf, tiene_foto, arma_modelo, arma_serial, leyo_restricciones, info_extra, detalles_extra, nombre_impreso, fecha_firma, firma_texto) VALUES ($pid, '$ape', '$nom', '$seg', '$tel', '$ran', $pf, $fot, '$arma_mod', '$arma_ser', $ley, '$ext', '$det', '$nim', '$fec', '$fir')");
            $mensaje = "<div class='alert alert-success text-center shadow-sm'><strong>Solicitud LEO Enviada.</strong></div>";
        } else {
            $mensaje = "<div class='alert alert-danger text-center shadow-sm'>Error: Debe aceptar la sección 2.1.</div>";
        }
    }
}

// PREPARAR DATOS PERSONAJE
$parts = explode('_', $pj['nombre_completo']); 
$nom = $parts[0]; 
$ape = isset($parts[1]) ? $parts[1] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Licencias (FLD) - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; color: #333; }
        .navbar-custom { background-color: #0b3d26; border-bottom: 3px solid #d4af37; }
        
        .header-bg {
            background: linear-gradient(rgba(11,61,38,0.9),rgba(11,61,38,0.9)),url('imagenes/image1.png');
            background-size: cover;
            color: white;
            padding: 40px 0;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .card-form { background: transparent; border: none; } /* Contenedor transparente para que luzca el documento */
        
        .nav-tabs .nav-link { color: #555; font-weight: 600; background: #e9ecef; margin-right: 5px; border-radius: 5px 5px 0 0; }
        .nav-tabs .nav-link.active { color: #fff; background-color: #0b3d26; border-color: #0b3d26; }

        .btn-gold { background-color: #d4af37; color: #1e2124; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #b5942f; color: black; }

        /* ESTILO DOCUMENTO OFICIAL (Aplica a todos) */
        .leo-document { 
            background-color: #fff; 
            border: 1px solid #ccc;
            border-top: 6px solid #0b3d26; 
            padding: 40px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
            margin-top: 0;
            border-radius: 0 0 5px 5px;
        }
        .leo-header { text-align: center; border-bottom: 2px solid #0b3d26; padding-bottom: 15px; margin-bottom: 25px; }
        .leo-section-title { background-color: #e9ecef; padding: 8px 15px; font-weight: bold; text-transform: uppercase; border-left: 5px solid #0b3d26; margin: 25px 0 15px 0; font-size: 0.85rem; letter-spacing: 0.5px; }
        .legal-text { font-size: 0.8rem; color: #444; font-style: italic; text-align: justify; line-height: 1.4; border-left: 3px solid #ccc; padding-left: 15px; }
        
        label { font-weight: 700; font-size: 0.85rem; color: #333; margin-bottom: 4px; text-transform: uppercase; }
        .form-control, .form-select { background-color: #fff !important; border: 1px solid #aaa; color: #000; border-radius: 2px; }
        .form-control:focus { border-color: #0b3d26; box-shadow: none; background: #fdfdfd !important; }
        
        /* Sidebar Historial */
        .history-card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); height: 100%; border-top: 4px solid #d4af37; }
        .status-item { border-bottom: 1px solid #eee; padding: 15px 0; }
        .status-item:last-child { border-bottom: none; }
        .badge-status { font-size: 0.7rem; padding: 5px 10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom navbar-dark py-3 mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="imagenes/lscsd.png" width="40" class="me-3">
            <span class="fw-bold">LSCSD | Licensing Division</span>
        </a>
        <div class="d-flex align-items-center ms-auto text-white">
            <span class="me-3 d-none d-md-block"><small>Personaje:</small> <strong><?php echo $pj['nombre_completo']; ?></strong></span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Inicio</a>
        </div>
    </div>
</nav>

<div class="header-bg">
    <h2 class="fw-bold display-5">Firearms Licensing Division</h2>
    <p class="mb-0 lead">Gestión de Licencias, Permisos y Reportes</p>
</div>

<div class="container pb-5">
    
    <?php echo $mensaje; ?>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card-form">
                <ul class="nav nav-tabs border-0" id="myTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pf">PF / CCW Civil</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#gc">Guard Card</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#robo">Reporte Robo</button></li>
                    <li class="nav-item"><button class="nav-link text-success fw-bold" data-bs-toggle="tab" data-bs-target="#leo"><i class="fas fa-star me-1"></i> LEO CCW</button></li>
                </ul>

                <div class="tab-content">
                    
                    <div class="tab-pane fade show active" id="pf">
                        <form method="POST">
                            <input type="hidden" name="tramite" value="PF_CIVIL">
                            <div class="leo-document">
                                <div class="leo-header">
                                    <img src="imagenes/lscsd.png" width="60" class="mb-2">
                                    <h4 class="fw-bold mb-0 text-uppercase">Solicitud de Licencia de Armas</h4>
                                    <p class="mb-0 text-muted small">Personal Firearms (PF) & Carry Concealed Weapon (CCW)</p>
                                </div>

                                <div class="leo-section-title">A. INFORMACIÓN DEL SOLICITANTE</div>
                                <div class="row g-3">
                                    <div class="col-md-6"><label>Nombre Completo</label><input type="text" class="form-control" value="<?=$pj['nombre_completo']?>" readonly></div>
                                    <div class="col-md-6"><label>Domicilio Registrado</label><input type="text" class="form-control" value="<?=$pj['domicilio']?>" readonly></div>
                                    <div class="col-md-4"><label>Fecha Nacimiento</label><input type="text" class="form-control" value="<?=$pj['fecha_nacimiento']?>" readonly></div>
                                    <div class="col-md-8"><label>Tipo de Licencia Solicitada</label>
                                        <select name="tipo_licencia" class="form-select" onchange="toggleArmaCivil(this)">
                                            <option value="PF">PF - Posesión (Hogar/Negocio)</option>
                                            <option value="CCW">CCW - Porte Oculto (Requiere Justificación)</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="armaCivilInput" style="display:none;">
                                    <div class="leo-section-title text-danger">B. DETALLES DEL ARMA (SOLO CCW)</div>
                                    <div class="row g-3">
                                        <div class="col-md-6"><label class="text-danger">Modelo del Arma</label><input type="text" name="arma_modelo" class="form-control"></div>
                                        <div class="col-md-6"><label class="text-danger">Número de Serie</label><input type="text" name="arma_serial" class="form-control"></div>
                                    </div>
                                </div>

                                <div class="leo-section-title">C. CUESTIONARIO DE ELEGIBILIDAD</div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6"><label>¿Ha sido condenado por un delito grave?</label>
                                    <select name="q_antecedentes" class="form-select"><option value="NO">No</option><option value="SI">Sí</option></select></div>
                                    <div class="col-md-6"><label>¿Ha sido tratado por enfermedades mentales?</label>
                                    <select name="q_salud" class="form-select"><option value="NO">No</option><option value="SI">Sí</option></select></div>
                                </div>

                                <div class="leo-section-title">D. JUSTIFICACIÓN (MOTIVO)</div>
                                <textarea name="motivo" class="form-control" rows="4" required placeholder="Explique detalladamente por qué necesita esta licencia. Para CCW, debe demostrar 'Causa Justificada' y riesgo creíble."></textarea>

                                <div class="leo-section-title">FIRMA</div>
                                <div class="legal-text mb-3">Declaro bajo pena de perjurio que la información es verdadera. Entiendo que falsificar datos resultará en la denegación permanente.</div>
                                <div class="row g-3 align-items-end">
                                    <div class="col-8"><label>Nombre Impreso</label><input type="text" class="form-control" value="<?=$pj['nombre_completo']?>" readonly></div>
                                    <div class="col-4"><button class="btn btn-gold w-100 py-2">ENVIAR</button></div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="gc">
                        <form method="POST"><input type="hidden" name="tramite" value="GC">
                            <div class="leo-document">
                                <div class="leo-header">
                                    <img src="imagenes/lscsd.png" width="60" class="mb-2">
                                    <h4 class="fw-bold mb-0">REGISTRO DE GUARDIA DE SEGURIDAD</h4>
                                    <p class="mb-0 text-muted small">Solicitud de Guard Card (GC)</p>
                                </div>
                                
                                <div class="leo-section-title">DATOS DEL EMPLEO</div>
                                <div class="row g-3">
                                    <div class="col-12"><label>Nombre del Solicitante</label><input type="text" class="form-control" value="<?=$pj['nombre_completo']?>" readonly></div>
                                    <div class="col-12"><label>Empresa de Seguridad Contratante</label><input type="text" name="empresa" class="form-control" placeholder="Ej: Bobcat Security, Gruppe6..." required></div>
                                    <div class="col-12"><label>Justificación Laboral / Detalles del Puesto</label><textarea name="motivo" class="form-control" rows="5" required placeholder="Describa sus funciones y ubicación de trabajo..."></textarea></div>
                                </div>

                                <div class="leo-section-title">CERTIFICACIÓN</div>
                                <div class="legal-text mb-3">Certifico que he completado el entrenamiento requerido y no poseo antecedentes penales que me inhabiliten.</div>
                                <div class="text-end"><button class="btn btn-gold px-5 py-2">ENVIAR SOLICITUD</button></div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="tab-pane fade" id="robo">
                        <form method="POST"><input type="hidden" name="tramite" value="ROBO">
                            <div class="leo-document" style="border-top-color: #dc3545;">
                                <div class="leo-header" style="border-bottom-color: #dc3545;">
                                    <img src="imagenes/lscsd.png" width="60" class="mb-2">
                                    <h4 class="fw-bold mb-0 text-danger">REPORTE DE ARMA ROBADA/PERDIDA</h4>
                                    <p class="mb-0 text-muted small">División de Licencias e Investigaciones</p>
                                </div>

                                <div class="leo-section-title" style="border-left-color:#dc3545;">DETALLES DEL ARMA</div>
                                <div class="row g-3">
                                    <div class="col-md-6"><label>Propietario Registrado</label><input type="text" class="form-control" value="<?=$pj['nombre_completo']?>" readonly></div>
                                    <div class="col-md-6"><label>Fecha del Incidente</label><input type="date" class="form-control" required></div>
                                    <div class="col-md-6"><label>Modelo del Arma</label><input type="text" name="modelo" class="form-control" required></div>
                                    <div class="col-md-6"><label>Número de Serie</label><input type="text" name="serial" class="form-control" required></div>
                                </div>

                                <div class="leo-section-title" style="border-left-color:#dc3545;">DECLARACIÓN DE LOS HECHOS</div>
                                <textarea name="detalles" class="form-control" rows="6" required placeholder="Describa cómo, cuándo y dónde ocurrió la pérdida o robo..."></textarea>

                                <div class="alert alert-danger mt-4 small"><i class="fas fa-exclamation-triangle"></i> <strong>ADVERTENCIA:</strong> Presentar un reporte policial falso es un delito grave punible por la ley.</div>
                                <div class="text-end"><button class="btn btn-danger px-5 py-2 fw-bold">PRESENTAR REPORTE</button></div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="tab-pane fade" id="leo">
                        <form method="POST"><input type="hidden" name="tramite" value="LEO">
                            <div class="leo-document">
                                <div class="leo-header">
                                    <img src="imagenes/lscsd.png" width="60" class="mb-2">
                                    <h4 class="fw-bold mb-0">LOS SANTOS COUNTY SHERIFF'S DEPARTMENT</h4>
                                    <p class="mb-0 text-muted small">Solicitud Interna: LEO Carry Concealed Weapon</p>
                                </div>

                                <div class="leo-section-title">SECCIÓN A: INFORMACIÓN DEL OFICIAL</div>
                                <div class="row g-3">
                                    <div class="col-md-4"><label>Apellido(s)</label><input type="text" name="apellido" class="form-control form-control-sm" required></div>
                                    <div class="col-md-4"><label>Nombre</label><input type="text" name="nombre" class="form-control form-control-sm" required></div>
                                    <div class="col-md-4"><label>2º Nombre</label><input type="text" name="segundo_nombre" class="form-control form-control-sm"></div>
                                    
                                    <div class="col-md-6"><label>Teléfono</label><input type="text" name="telefono" class="form-control form-control-sm" required></div>
                                    <div class="col-md-6"><label>Rango</label><input type="text" name="rango" class="form-control form-control-sm" required></div>
                                    
                                    <div class="col-md-6"><label class="text-danger">Modelo Arma Personal</label><input type="text" name="arma_modelo" class="form-control form-control-sm border-danger" required></div>
                                    <div class="col-md-6"><label class="text-danger">Número de Serie</label><input type="text" name="arma_serial" class="form-control form-control-sm border-danger" required></div>

                                    <div class="col-md-6"><label>¿Posee PF?</label><div class="d-flex gap-3 mt-1"><div class="form-check"><input class="form-check-input" type="radio" name="pf_check" value="1"> Sí</div><div class="form-check"><input class="form-check-input" type="radio" name="pf_check" value="0"> No</div></div></div>
                                    <div class="col-md-6"><label>¿Foto en MDC?</label><div class="d-flex gap-3 mt-1"><div class="form-check"><input class="form-check-input" type="radio" name="photo_check" value="1"> Sí</div><div class="form-check"><input class="form-check-input" type="radio" name="photo_check" value="0"> No</div></div></div>
                                </div>

                                <div class="leo-section-title">SECCIÓN B: DECLARACIONES</div>
                                <div class="mb-3 p-3 bg-light border rounded">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="leyo_restricciones" value="1" required>
                                        <label class="form-check-label fw-bold small text-danger">Certifico que he leído y comprendido la Sección 2.1 (Restricciones). *</label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label>Info Extra:</label>
                                    <select class="form-select form-select-sm mb-2 w-auto" name="info_extra" onchange="toggleDetalles(this)"><option value="NO">No</option><option value="SI">Sí</option></select>
                                    <textarea name="detalles_extra" id="detallesInfo" class="form-control form-control-sm" rows="2" disabled style="background-color:#eee;"></textarea>
                                </div>

                                <div class="leo-section-title">FIRMA</div>
                                <div class="legal-text mb-3">Entiendo que la aceptación no garantiza emisión. El mal uso causará revocación y acciones penales.</div>
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-6"><label>Nombre Impreso</label><input type="text" name="nombre_impreso" class="form-control form-control-sm" required></div>
                                    <div class="col-md-6"><label>Fecha</label><input type="date" name="fecha_firma" class="form-control form-control-sm" min="1900-01-01" max="2099-12-31" required></div>
                                </div>
                                <hr class="mt-4"><button class="btn btn-dark w-100 fw-bold py-2">ENVIAR DOCUMENTO OFICIAL</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="history-card">
                <h5 class="text-success border-bottom pb-3 mb-0"><i class="fas fa-history me-2"></i> Historial de Trámites</h5>
                <?php 
                function mostrarEstado($conn, $tabla, $pid, $titulo, $icono, $tipo_corto) {
                    $r = $conn->query("SELECT * FROM $tabla WHERE personaje_id=$pid ORDER BY id DESC LIMIT 1");
                    if($r->num_rows > 0) {
                        $d = $r->fetch_assoc();
                        $col = 'bg-secondary';
                        if($d['estado']=='Aceptado'||$d['estado']=='Aprobado') $col='bg-success';
                        if($d['estado']=='Rechazado'||$d['estado']=='Denegado') $col='bg-danger';
                        if($d['estado']=='En Revision'||$d['estado']=='Investigando') $col='bg-warning text-dark';
                        echo '<div class="status-item"><div class="d-flex justify-content-between align-items-center mb-2"><strong class="small text-muted"><i class="'.$icono.' me-1"></i> '.$titulo.'</strong><span class="badge '.$col.' rounded-pill badge-status">'.$d['estado'].'</span></div><div class="d-grid"><a href="ver_solicitud.php?tipo='.$tipo_corto.'&id='.$d['id'].'" class="btn btn-dark btn-sm py-1" style="font-size:0.8rem;"><i class="fas fa-eye me-1"></i> VER / FEEDBACK</a></div><small class="text-muted d-block mt-1 text-end" style="font-size:0.7rem">'.date('d/m/Y', strtotime($d['fecha'])).'</small></div>';
                    }
                }
                mostrarEstado($conn, "solicitudes_pf", $pj['id'], "Licencia Armas", "fas fa-gun", "pf");
                mostrarEstado($conn, "solicitudes_gc", $pj['id'], "Guard Card", "fas fa-shield-alt", "gc");
                mostrarEstado($conn, "reportes_robo", $pj['id'], "Reporte Robo", "fas fa-exclamation-triangle", "robo");
                mostrarEstado($conn, "solicitudes_leo_ccw", $pj['id'], "LEO CCW", "fas fa-star", "leo_ccw");
                ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleDetalles(s) { const t = document.getElementById('detallesInfo'); t.disabled = (s.value === 'NO'); t.style.backgroundColor = (s.value === 'NO') ? '#eee' : '#fff'; }
    function toggleArmaCivil(s) { document.getElementById('armaCivilInput').style.display = (s.value === 'CCW') ? 'block' : 'none'; }
</script>
</body>
</html>