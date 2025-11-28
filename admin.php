<?php 
session_start();
include 'db.php'; 

// 1. SEGURIDAD HC
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$rol = $_SESSION['rol'];

if($rol != 'HC') {
    die("<div style='padding:50px;text-align:center;background:#222;color:white;height:100vh;'><h1>⛔ ACCESO DENEGADO</h1><p>Panel restringido al High Command.</p><a href='index.php' style='color:gold'>Volver al Inicio</a></div>");
}

// 2. GESTIÓN USUARIOS
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    $tid = intval($_POST['target_id']);
    
    if($_POST['accion'] == 'cambiar_rol') {
        $nr = $conn->real_escape_string($_POST['nuevo_rol']);
        $conn->query("UPDATE usuarios SET rol = '$nr' WHERE id = $tid");
    }
    elseif($_POST['accion'] == 'borrar_usuario') {
        $conn->query("DELETE FROM usuarios WHERE id = $tid");
    }
    header("Location: admin.php?msg=ok"); exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>High Command Panel - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .admin-nav { background-color: #1e2124; border-bottom: 4px solid #0b3d26; }
        .card-panel { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; }
        .shortcut-btn { padding: 20px; font-weight: bold; border-radius: 10px; transition: 0.3s; color: white; text-decoration: none; display: block; text-align: center; }
        .shortcut-btn:hover { transform: translateY(-5px); color: white; filter: brightness(1.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg admin-nav py-3 sticky-top">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold text-warning"><i class="fas fa-user-shield me-2"></i> HIGH COMMAND PANEL</span>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">Hola, <?=$_SESSION['username']?></span>
            <a href="index.php" class="btn btn-outline-light btn-sm me-2">Ir a Web</a>
        </div>
    </div>
</nav>

<div class="container mt-4 pb-5">

    <h5 class="mb-3 text-secondary">Accesos de Supervisión</h5>
    <div class="row g-3 mb-5">
        <div class="col-md-3">
            <a href="ver_postulaciones.php" class="shortcut-btn bg-success shadow-sm">
                <i class="fas fa-briefcase fa-2x mb-2"></i><br>RECLUTAMIENTO (FTO)
            </a>
        </div>
        <div class="col-md-3">
            <a href="ver_licencias.php" class="shortcut-btn bg-primary shadow-sm">
                <i class="fas fa-id-card fa-2x mb-2"></i><br>LICENCIAS (FLD)
            </a>
        </div>
        <div class="col-md-3">
            <a href="ver_denuncias.php" class="shortcut-btn bg-warning text-dark shadow-sm">
                <i class="fas fa-database fa-2x mb-2"></i><br>MDT DENUNCIAS
            </a>
        </div>
    </div>

    <div class="card-panel">
        <h4 class="text-danger border-bottom border-danger pb-2 mb-3"><i class="fas fa-users-cog"></i> Gestión de Usuarios</h4>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr><th>ID</th><th>Usuario</th><th>Rol Actual</th><th>Cambiar Rol</th><th>Eliminar</th></tr></thead>
                <tbody>
                    <?php $r=$conn->query("SELECT * FROM usuarios ORDER BY id DESC"); while($d=$r->fetch_assoc()): ?>
                    <tr>
                        <td>#<?=$d['id']?></td><td class="fw-bold"><?=$d['username']?></td>
                        <td><span class="badge bg-dark"><?=$d['rol']?></span></td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="accion" value="cambiar_rol">
                                <input type="hidden" name="target_id" value="<?=$d['id']?>">
                                <select name="nuevo_rol" class="form-select form-select-sm" style="width:120px">
                                    <option value="Civil" <?=($d['rol']=='Civil')?'selected':''?>>Civil</option>
                                    <option value="Deputy" <?=($d['rol']=='Deputy')?'selected':''?>>Deputy</option>
                                    <option value="FTO" <?=($d['rol']=='FTO')?'selected':''?>>FTO</option>
                                    <option value="FLD" <?=($d['rol']=='FLD')?'selected':''?>>FLD</option>
                                    <option value="HC" <?=($d['rol']=='HC')?'selected':''?>>HC</option>
                                </select>
                                <button class="btn btn-warning btn-sm"><i class="fas fa-save"></i></button>
                            </form>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('¿Eliminar usuario definitivamente?');">
                                <input type="hidden" name="accion" value="borrar_usuario">
                                <input type="hidden" name="target_id" value="<?=$d['id']?>">
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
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