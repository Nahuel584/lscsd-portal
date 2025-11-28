<?php 
session_start();
include 'db.php'; 

// 1. SEGURIDAD
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if (!isset($_SESSION['pj_activo'])) { header("Location: dashboard.php"); exit; }

$uid = $_SESSION['user_id'];
$pj = $_SESSION['pj_activo'];
$mensaje = "";

// DETECTAR VISTA ACTUAL (Por defecto 'inicio')
$vista = isset($_GET['v']) ? $_GET['v'] : 'inicio';

// ---------------------------------------------------------
// 2. PROCESAMIENTO DE FORMULARIOS (POST)
// ---------------------------------------------------------

// TRAINEE
if(isset($_POST['postulacion']) && $_POST['postulacion'] == 'trainee') {
    $nom = $conn->real_escape_string($_POST['nombre']);
    $fna = $conn->real_escape_string($_POST['fecha_nac']);
    $dom = $conn->real_escape_string($_POST['domicilio']);
    $ant = $conn->real_escape_string($_POST['antecedentes']);
    $mul = $conn->real_escape_string($_POST['multas']);
    $lic = $conn->real_escape_string($_POST['licencias']);
    $por = $conn->real_escape_string($_POST['porque']);
    $apo = $conn->real_escape_string($_POST['aporte']);
    
    $dis = $conn->real_escape_string($_POST['discord']);
    $eda = intval($_POST['edad_ooc']);
    $nic = $conn->real_escape_string($_POST['apodo_ooc']);
    $his = $conn->real_escape_string($_POST['historia']);

    $sql = "INSERT INTO solicitudes_trainee (user_id, nombre_ic, fecha_nacimiento, domicilio, antecedentes, multas, licencias_posee, porque_ingresar, que_aportar, discord, edad_ooc, apodo_ooc, historia_personaje) 
            VALUES ($uid, '$nom', '$fna', '$dom', '$ant', '$mul', '$lic', '$por', '$apo', '$dis', $eda, '$nic', '$his')";
            
    if($conn->query($sql)) {
        header("Location: empleo.php?msg=ok"); exit;
    } else {
        $mensaje = "<div class='alert alert-danger'>Error SQL: " . $conn->error . "</div>";
    }
}

// LATERAL
if(isset($_POST['postulacion']) && $_POST['postulacion'] == 'lateral') {
    $nom = $conn->real_escape_string($_POST['nombre']);
    $fna = $conn->real_escape_string($_POST['fecha_nac']);
    $dom = $conn->real_escape_string($_POST['domicilio']);
    $ant = $conn->real_escape_string($_POST['antecedentes']);
    $mul = $conn->real_escape_string($_POST['multas']);
    $lic = $conn->real_escape_string($_POST['licencias']);
    $ins = $conn->real_escape_string($_POST['institucion']);
    $mot = $conn->real_escape_string($_POST['motivo_traslado']);
    $por = $conn->real_escape_string($_POST['porque']); 
    $apo = $conn->real_escape_string($_POST['aporte']);
    
    $dis = $conn->real_escape_string($_POST['discord']);
    $eda = intval($_POST['edad_ooc']);
    $nic = $conn->real_escape_string($_POST['apodo_ooc']);
    $his = $conn->real_escape_string($_POST['historia']);

    $sql = "INSERT INTO solicitudes_lateral (user_id, nombre_ic, fecha_nacimiento, domicilio, antecedentes, multas, licencias_posee, institucion_origen, motivo_traslado, porque_ingresar, que_aportar, discord, edad_ooc, apodo_ooc, historia_personaje) 
            VALUES ($uid, '$nom', '$fna', '$dom', '$ant', '$mul', '$lic', '$ins', '$mot', '$por', '$apo', '$dis', $eda, '$nic', '$his')";

    if($conn->query($sql)) {
        header("Location: empleo.php?msg=ok"); exit;
    } else {
        $mensaje = "<div class='alert alert-danger'>Error SQL: " . $conn->error . "</div>";
    }
}

// MENSAJE DE ÉXITO
if(isset($_GET['msg']) && $_GET['msg']=='ok') {
    $mensaje = "<div class='alert alert-success text-center shadow fw-bold'>¡SOLICITUD ENVIADA CORRECTAMENTE!<br><small>Puedes ver el estado en tu panel.</small></div>";
}

// 3. OBTENER DATOS ACTUALES
$sql_t = "SELECT * FROM solicitudes_trainee WHERE user_id = $uid ORDER BY id DESC LIMIT 1";
$data_t = $conn->query($sql_t)->fetch_assoc();

$sql_l = "SELECT * FROM solicitudes_lateral WHERE user_id = $uid ORDER BY id DESC LIMIT 1";
$data_l = $conn->query($sql_l)->fetch_assoc();

// CONFIGURACIÓN
$config = []; $res = $conn->query("SELECT * FROM configuracion"); 
if($res){ while($r=$res->fetch_assoc()){ $config[$r['clave']]=$r['valor']; }}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Carrera - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{background:#f0f2f5;font-family:'Segoe UI',sans-serif;}
        .navbar-custom{background:#0b3d26;border-bottom:3px solid #d4af37;}
        .header-bg{background:linear-gradient(rgba(11,61,38,0.9),rgba(11,61,38,0.9)),url('imagenes/image1.png');background-size:cover;color:white;padding:50px 0;text-align:center;}
        .career-card { transition: 0.3s; border: none; border-top: 5px solid #d4af37; cursor:default; background:white; height:100%; }
        .career-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); }
        .form-container { background:white; padding:40px; border-radius:10px; border-top:6px solid #0b3d26; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        .label-title { font-weight: bold; font-size: 0.9rem; color: #0b3d26; margin-bottom: 5px; display: block; }
        .section-header { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; color: #555; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9rem; }
        .btn-gold { background-color: #d4af37; color: #0b3d26; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #b5942f; color: white; }
        .status-box { background:#e9ecef; padding:15px; border-radius:5px; border-left:5px solid #333; text-align:left; margin-top:15px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="imagenes/lscsd.png" width="40" class="me-3"> <span class="fw-bold">LSCSD | Careers</span>
        </a>
        <div class="d-flex align-items-center ms-auto text-white">
            <span class="me-3 d-none d-md-block"><small>Postulante:</small> <strong><?php echo $pj['nombre_completo']; ?></strong></span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Inicio</a>
        </div>
    </div>
</nav>

<div class="header-bg">
    <h1 class="fw-bold">Centro de Reclutamiento</h1>
    <p class="lead mb-0">Únete a las filas del Departamento del Sheriff.</p>
</div>

<div class="container mt-5 pb-5">
    <?php echo $mensaje; ?>
    
    <?php if($vista == 'inicio'): ?>
    <div class="row g-4 justify-content-center">
        
        <div class="col-md-5">
            <div class="card career-card p-4 text-center">
                <div class="mb-3 text-success"><i class="fas fa-user-graduate fa-3x"></i></div>
                <h3 class="fw-bold">Deputy Sheriff Trainee</h3>
                <p class="text-muted small">Posición de entrada para civiles sin experiencia.</p>
                
                <?php if($data_t): ?>
                    <div class="status-box">
                        <strong>Estado:</strong> <span class="badge bg-secondary"><?=$data_t['estado']?></span><br>
                        <small class="text-muted">Enviado: <?=$data_t['fecha']?></small>
                        <a href="ver_solicitud.php?tipo=trainee&id=<?=$data_t['id']?>" class="btn btn-dark btn-sm w-100 mt-2">VER / MODIFICAR</a>
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <?php if(($config['estado_trainee']??'CERRADO')=='ABIERTO'): ?><span class="badge bg-success">ABIERTO</span><?php else: ?><span class="badge bg-danger">CERRADO</span><?php endif; ?>
                    </div>
                    <div class="d-grid">
                        <?php if(($config['estado_trainee']??'CERRADO')=='ABIERTO'): ?>
                            <a href="empleo.php?v=trainee" class="btn btn-success fw-bold">APLICAR AHORA</a>
                        <?php else: ?>
                            <button class="btn btn-secondary disabled">NO DISPONIBLE</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card career-card p-4 text-center">
                <div class="mb-3 text-primary"><i class="fas fa-exchange-alt fa-3x"></i></div>
                <h3 class="fw-bold">Transferencia Lateral</h3>
                <p class="text-muted small">Para oficiales activos de otras agencias.</p>
                
                <?php if($data_l): ?>
                    <div class="status-box">
                        <strong>Estado:</strong> <span class="badge bg-secondary"><?=$data_l['estado']?></span><br>
                        <small class="text-muted">Enviado: <?=$data_l['fecha']?></small>
                        <a href="ver_solicitud.php?tipo=lateral&id=<?=$data_l['id']?>" class="btn btn-dark btn-sm w-100 mt-2">VER / MODIFICAR</a>
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <?php if(($config['estado_lateral']??'CERRADO')=='ABIERTO'): ?><span class="badge bg-success">ABIERTO</span><?php else: ?><span class="badge bg-danger">CERRADO</span><?php endif; ?>
                    </div>
                    <div class="d-grid">
                        <?php if(($config['estado_lateral']??'CERRADO')=='ABIERTO'): ?>
                            <a href="empleo.php?v=lateral" class="btn btn-primary fw-bold">SOLICITAR TRASPASO</a>
                        <?php else: ?>
                            <button class="btn btn-secondary disabled">NO DISPONIBLE</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if($vista == 'trainee'): ?>
    <div class="form-container">
        <div class="d-flex justify-content-between mb-4">
            <h2 class="text-success fw-bold m-0"><i class="fas fa-file-contract me-2"></i> Ingreso a la Academia</h2>
            <a href="empleo.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
        <form method="POST">
            <input type="hidden" name="postulacion" value="trainee">
            <div class="row">
                <div class="col-lg-8">
                    <div class="section-header">1. Información del Personaje (IC)</div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="label-title">Nombre y Apellido</label><input type="text" name="nombre" class="form-control" value="<?=$pj['nombre_completo']?>" readonly></div>
                        <div class="col-md-6"><label class="label-title">Fecha de Nacimiento</label><input type="date" name="fecha_nac" class="form-control" min="1900-01-01" max="2099-12-31" required></div>
                        <div class="col-12"><label class="label-title">Domicilio Actual</label><input type="text" name="domicilio" class="form-control" required></div>
                        <div class="col-12"><label class="label-title">¿Posee antecedentes penales?</label><textarea name="antecedentes" class="form-control" rows="2" required></textarea></div>
                        <div class="col-12"><label class="label-title">¿Posee multas de tráfico?</label><textarea name="multas" class="form-control" rows="2" required></textarea></div>
                        <div class="col-12"><label class="label-title">Licencias que posee</label><input type="text" name="licencias" class="form-control" required></div>
                        <div class="col-12"><label class="label-title">¿Por qué quiere ingresar?</label><textarea name="porque" class="form-control" rows="4" required></textarea></div>
                        <div class="col-12"><label class="label-title">¿Qué puede aportar?</label><textarea name="aporte" class="form-control" rows="4" required></textarea></div>
                    </div>
                    <div class="section-header mt-5">2. Información OOC</div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="label-title">Discord</label><input type="text" name="discord" class="form-control" required></div>
                        <div class="col-md-4"><label class="label-title">Edad</label><input type="number" name="edad_ooc" class="form-control" required></div>
                        <div class="col-md-4"><label class="label-title">Apodo</label><input type="text" name="apodo_ooc" class="form-control" required></div>
                        <div class="col-12"><label class="label-title">Historia del Personaje</label><textarea name="historia" class="form-control" rows="6" required></textarea></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card bg-danger text-white p-4 mb-3 shadow-sm border-0">
                        <h5 class="fw-bold mb-3"><i class="fas fa-robot"></i> POLÍTICA ANTI-IA</h5>
                        <p class="small text-justify">El uso de Inteligencia Artificial está prohibido. Postulaciones con IA serán rechazadas.</p>
                        <hr>
                        <div class="form-check"><input class="form-check-input" type="checkbox" required id="check1"><label class="form-check-label small fw-bold ms-2" for="check1">Acepto las condiciones.</label></div>
                    </div>
                    <button class="btn btn-success w-100 py-3 fw-bold shadow">ENVIAR POSTULACIÓN</button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <?php if($vista == 'lateral'): ?>
    <div class="form-container">
        <div class="d-flex justify-content-between mb-4">
            <h2 class="text-primary fw-bold m-0"><i class="fas fa-exchange-alt me-2"></i> Solicitud de Transferencia</h2>
            <a href="empleo.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
        <form method="POST">
            <input type="hidden" name="postulacion" value="lateral">
            <div class="row">
                <div class="col-lg-8">
                    <div class="section-header">1. Datos de Transferencia</div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="label-title">Nombre y Apellido</label><input type="text" name="nombre" class="form-control" value="<?=$pj['nombre_completo']?>" readonly></div>
                        <div class="col-md-6"><label class="label-title">Fecha de Nacimiento</label><input type="date" name="fecha_nac" class="form-control" min="1900-01-01" max="2099-12-31" required></div>
                        <div class="col-12 bg-light p-3 rounded border">
                            <div class="row g-3">
                                <div class="col-md-6"><label class="label-title text-primary">Institución Origen</label><input type="text" name="institucion" class="form-control" required></div>
                                <div class="col-md-6"><label class="label-title text-primary">Rango Actual</label><input type="text" name="rango" class="form-control" required></div>
                                <div class="col-12"><label class="label-title text-primary">Motivo del Traslado</label><textarea name="motivo_traslado" class="form-control" rows="3" required></textarea></div>
                            </div>
                        </div>
                        <div class="col-12"><label class="label-title">Domicilio Actual</label><input type="text" name="domicilio" class="form-control" required></div>
                        <div class="col-12"><label class="label-title">Antecedentes</label><textarea name="antecedentes" class="form-control" rows="2" required></textarea></div>
                        <div class="col-12"><label class="label-title">Multas</label><textarea name="multas" class="form-control" rows="2" required></textarea></div>
                        <div class="col-12"><label class="label-title">Licencias</label><input type="text" name="licencias" class="form-control" required></div>
                        <div class="col-12"><label class="label-title">¿Por qué LSSD?</label><textarea name="porque" class="form-control" rows="3" required></textarea></div>
                        <div class="col-12"><label class="label-title">Aporte</label><textarea name="aporte" class="form-control" rows="3" required></textarea></div>
                    </div>
                    <div class="section-header mt-5">2. Información OOC</div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="label-title">Discord</label><input type="text" name="discord" class="form-control" required></div>
                        <div class="col-md-4"><label class="label-title">Edad</label><input type="number" name="edad_ooc" class="form-control" required></div>
                        <div class="col-md-4"><label class="label-title">Apodo</label><input type="text" name="apodo_ooc" class="form-control" required></div>
                        <div class="col-12"><label class="label-title">Historia del Personaje</label><textarea name="historia" class="form-control" rows="6" required></textarea></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card bg-danger text-white p-4 mb-3 shadow-sm border-0">
                        <h5 class="fw-bold mb-3"><i class="fas fa-exclamation-circle"></i> ADVERTENCIA</h5>
                        <p class="small text-justify">Prohibido uso de IA.</p>
                        <hr>
                        <div class="form-check"><input class="form-check-input" type="checkbox" required id="check2"><label class="form-check-label small fw-bold ms-2" for="check2">Acepto las condiciones.</label></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow">ENVIAR SOLICITUD</button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>