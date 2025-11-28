<?php
session_start();
include 'db.php';

// 1. SEGURIDAD
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$rol = $_SESSION['rol'];
// Permisos: FLD y HC
if (!in_array($rol, ['FLD', 'HC'])) {
    die("<h1>ACCESO DENEGADO</h1><p>Se requiere permiso FLD.</p><a href='index.php'>Volver</a>");
}
$es_hc = ($rol == 'HC');

// 2. BORRAR (Solo HC)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['borrar']) && $es_hc) {
    $t = $conn->real_escape_string($_POST['tabla']);
    $id = intval($_POST['id']);
    $tablas_validas = ['solicitudes_pf', 'solicitudes_gc', 'solicitudes_leo_ccw', 'reportes_robo'];
    if(in_array($t, $tablas_validas)) {
        $conn->query("DELETE FROM $t WHERE id = $id");
        header("Location: ver_licencias.php?msg=borrado"); exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Licencias (FLD)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background-color: #1e2124; border-bottom: 3px solid #d4af37; }
        .card-panel { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container-fluid">
        <span class="navbar-brand"><i class="fas fa-id-card me-2"></i> Panel FLD</span>
        <span class="text-white">Hola, <?=$_SESSION['username']?> <span class="badge bg-warning text-dark"><?=$rol?></span> <a href="index.php" class="btn btn-outline-light btn-sm ms-3">Salir</a></span>
    </div>
</nav>

<div class="container-fluid px-4 pb-5">

    <div class="row">
        <div class="col-12 mb-3">
            <div class="card-panel">
                <h5 class="text-dark border-bottom pb-2">Licencias Civiles (PF/CCW)</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-secondary"><tr><th>ID</th><th>Solicitante</th><th>Tipo</th><th>Arma</th><th>Estado</th><th>Acción</th></tr></thead>
                        <tbody>
                        <?php $r=$conn->query("SELECT t.*, p.nombre_completo FROM solicitudes_pf t JOIN personajes p ON t.personaje_id = p.id ORDER BY t.fecha DESC"); 
                        while($d=$r->fetch_assoc()): ?>
                            <tr>
                                <td>#<?=$d['id']?></td><td class="fw-bold"><?=$d['nombre_completo']?></td>
                                <td><span class="badge bg-dark"><?=$d['tipo']?></span></td>
                                <td><?=($d['tipo']=='CCW') ? $d['arma_modelo'] : '-'?></td>
                                <td><span class="badge bg-info text-dark"><?=$d['estado']?></span></td>
                                <td>
                                    <a href="ver_solicitud.php?tipo=pf&id=<?=$d['id']?>" class="btn btn-outline-dark btn-sm" target="_blank">Ver</a>
                                    <?php if($es_hc): ?>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar?');">
                                        <input type="hidden" name="borrar" value="1"><input type="hidden" name="tabla" value="solicitudes_pf"><input type="hidden" name="id" value="<?=$d['id']?>">
                                        <button class="btn btn-outline-danger btn-sm border-0"><i class="fas fa-trash"></i></button>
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
        
        <div class="col-12 mb-3">
            <div class="card-panel">
                <h5 class="text-dark border-bottom pb-2">LEO CCW (Oficiales)</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-secondary"><tr><th>ID</th><th>Oficial</th><th>Rango</th><th>Arma</th><th>Estado</th><th>Acción</th></tr></thead>
                        <tbody>
                        <?php $r=$conn->query("SELECT * FROM solicitudes_leo_ccw ORDER BY id DESC"); 
                        while($d=$r->fetch_assoc()): ?>
                            <tr>
                                <td>#<?=$d['id']?></td><td class="fw-bold"><?=$d['nombre'].' '.$d['apellido']?></td><td><?=$d['rango']?></td><td><?=$d['arma_modelo']?></td>
                                <td><span class="badge bg-info text-dark"><?=$d['estado']?></span></td>
                                <td>
                                    <a href="ver_solicitud.php?tipo=leo_ccw&id=<?=$d['id']?>" class="btn btn-outline-dark btn-sm" target="_blank">Ver</a>
                                    <?php if($es_hc): ?>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar?');">
                                        <input type="hidden" name="borrar" value="1"><input type="hidden" name="tabla" value="solicitudes_leo_ccw"><input type="hidden" name="id" value="<?=$d['id']?>">
                                        <button class="btn btn-outline-danger btn-sm border-0"><i class="fas fa-trash"></i></button>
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

        <?php 
        $tablas_extra = [
            ['titulo'=>'Guard Cards', 'tabla'=>'solicitudes_gc', 'tipo'=>'gc', 'col_extra'=>'empresa_seguridad', 'label_extra'=>'Empresa'],
            ['titulo'=>'Reportes Robo', 'tabla'=>'reportes_robo', 'tipo'=>'robo', 'col_extra'=>'modelo_arma', 'label_extra'=>'Arma']
        ];
        foreach($tablas_extra as $t):
        ?>
        <div class="col-md-6">
            <div class="card-panel">
                <h5 class="text-secondary border-bottom pb-2"><?=$t['titulo']?></h5>
                <table class="table table-hover table-sm">
                    <thead><tr><th>Solicitante</th><th><?=$t['label_extra']?></th><th>Estado</th><th>Ir</th></tr></thead>
                    <tbody>
                    <?php $r=$conn->query("SELECT t.*, p.nombre_completo FROM {$t['tabla']} t JOIN personajes p ON t.personaje_id=p.id ORDER BY t.id DESC"); 
                    while($d=$r->fetch_assoc()): ?>
                        <tr>
                            <td><?=$d['nombre_completo']?></td><td><?=$d[$t['col_extra']]?></td><td><span class="badge bg-light text-dark border"><?=$d['estado']?></span></td>
                            <td>
                                <a href="ver_solicitud.php?tipo=<?=$t['tipo']?>&id=<?=$d['id']?>" class="btn btn-sm btn-secondary">></a>
                                <?php if($es_hc): ?>
                                <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar?');">
                                    <input type="hidden" name="borrar" value="1"><input type="hidden" name="tabla" value="<?=$t['tabla']?>"><input type="hidden" name="id" value="<?=$d['id']?>">
                                    <button class="btn btn-outline-danger btn-sm border-0 py-0 px-1"><i class="fas fa-trash"></i></button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>
</body>
</html>