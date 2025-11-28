<?php
session_start();
include 'db.php';

// 1. SEGURIDAD
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$rol = $_SESSION['rol'];
// Permisos: FTO y HC
if (!in_array($rol, ['FTO', 'HC'])) {
    die("<h1>ACCESO DENEGADO</h1><p>Se requiere permiso FTO.</p><a href='index.php'>Volver</a>");
}

$es_hc = ($rol == 'HC');

// 2. PROCESAR ACCIONES
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // A. Configuración Reclutamiento
    if (isset($_POST['accion']) && $_POST['accion'] == 'config_reclutamiento') {
        $c = $conn->real_escape_string($_POST['clave']);
        $v = $conn->real_escape_string($_POST['valor']);
        $sql = "INSERT INTO configuracion (clave, valor) VALUES ('$c', '$v') ON DUPLICATE KEY UPDATE valor='$v'";
        $conn->query($sql);
        header("Location: ver_postulaciones.php?msg=config_ok"); exit;
    }
    
    // B. Borrar Solicitud (Solo HC)
    if (isset($_POST['accion']) && $_POST['accion'] == 'borrar_solicitud' && $es_hc) {
        $t = $conn->real_escape_string($_POST['tabla']);
        $id = intval($_POST['id']);
        if (in_array($t, ['solicitudes_trainee', 'solicitudes_lateral'])) {
            $conn->query("DELETE FROM $t WHERE id = $id");
            header("Location: ver_postulaciones.php?msg=borrado"); exit;
        }
    }
}

// Cargar Configuración
$conf = []; 
$res_conf = $conn->query("SELECT * FROM configuracion"); 
if($res_conf) { while($r=$res_conf->fetch_assoc()){ $conf[$r['clave']]=$r['valor']; } }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Reclutamiento (FTO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background-color: #1e2124; border-bottom: 3px solid #d4af37; }
        .card-panel { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
        .status-open { background-color: #198754; color: white; padding: 3px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
        .status-closed { background-color: #dc3545; color: white; padding: 3px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container-fluid">
        <span class="navbar-brand"><i class="fas fa-briefcase me-2"></i> Panel FTO</span>
        <span class="text-white">Hola, <?=$_SESSION['username']?> <span class="badge bg-warning text-dark"><?=$rol?></span> <a href="index.php" class="btn btn-outline-light btn-sm ms-3">Salir</a></span>
    </div>
</nav>

<div class="container-fluid px-4 pb-5">

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card-panel d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="m-0 fw-bold text-secondary">Trainee Applications</h5>
                    <small>Estado actual:</small> <?php if(($conf['estado_trainee'] ?? 'CERRADO') == 'ABIERTO'): ?><span class="status-open">ABIERTO</span><?php else: ?><span class="status-closed">CERRADO</span><?php endif; ?>
                </div>
                <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="accion" value="config_reclutamiento"><input type="hidden" name="clave" value="estado_trainee">
                    <button name="valor" value="ABIERTO" class="btn btn-success btn-sm fw-bold">ABRIR</button>
                    <button name="valor" value="CERRADO" class="btn btn-danger btn-sm fw-bold">CERRAR</button>
                </form>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-panel d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="m-0 fw-bold text-secondary">Lateral Transfers</h5>
                    <small>Estado actual:</small> <?php if(($conf['estado_lateral'] ?? 'CERRADO') == 'ABIERTO'): ?><span class="status-open">ABIERTO</span><?php else: ?><span class="status-closed">CERRADO</span><?php endif; ?>
                </div>
                <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="accion" value="config_reclutamiento"><input type="hidden" name="clave" value="estado_lateral">
                    <button name="valor" value="ABIERTO" class="btn btn-success btn-sm fw-bold">ABRIR</button>
                    <button name="valor" value="CERRADO" class="btn btn-danger btn-sm fw-bold">CERRAR</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card-panel">
        <h5 class="text-success border-bottom pb-2 mb-3">Postulaciones: Deputy Sheriff Trainee</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark"><tr><th>ID</th><th>Nombre IC</th><th>Discord</th><th>Fecha</th><th>Estado</th><th>Acción</th></tr></thead>
                <tbody>
                    <?php $r=$conn->query("SELECT * FROM solicitudes_trainee ORDER BY id DESC"); 
                    while($d=$r->fetch_assoc()): ?>
                    <tr>
                        <td>#<?=$d['id']?></td><td class="fw-bold"><?=$d['nombre_ic']?></td><td><?=$d['discord']?></td><td><?=date('d/m H:i', strtotime($d['fecha']))?></td>
                        <td><span class="badge bg-secondary"><?=$d['estado']?></span></td>
                        <td>
                            <a href="ver_solicitud.php?tipo=trainee&id=<?=$d['id']?>" class="btn btn-primary btn-sm" target="_blank">Revisar</a>
                            <?php if($es_hc): ?>
                            <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar permanentemente?');">
                                <input type="hidden" name="accion" value="borrar_solicitud">
                                <input type="hidden" name="tabla" value="solicitudes_trainee">
                                <input type="hidden" name="id" value="<?=$d['id']?>">
                                <button class="btn btn-danger btn-sm ms-1"><i class="fas fa-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-panel">
        <h5 class="text-primary border-bottom pb-2 mb-3">Transferencias Laterales</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark"><tr><th>ID</th><th>Nombre IC</th><th>Agencia</th><th>Estado</th><th>Acción</th></tr></thead>
                <tbody>
                    <?php $r=$conn->query("SELECT * FROM solicitudes_lateral ORDER BY id DESC"); 
                    while($d=$r->fetch_assoc()): ?>
                    <tr>
                        <td>#<?=$d['id']?></td><td class="fw-bold"><?=$d['nombre_ic']?></td><td><?=$d['institucion_origen']?></td>
                        <td><span class="badge bg-secondary"><?=$d['estado']?></span></td>
                        <td>
                            <a href="ver_solicitud.php?tipo=lateral&id=<?=$d['id']?>" class="btn btn-primary btn-sm" target="_blank">Revisar</a>
                            <?php if($es_hc): ?>
                            <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar?');">
                                <input type="hidden" name="accion" value="borrar_solicitud">
                                <input type="hidden" name="tabla" value="solicitudes_lateral">
                                <input type="hidden" name="id" value="<?=$d['id']?>">
                                <button class="btn btn-danger btn-sm ms-1"><i class="fas fa-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>