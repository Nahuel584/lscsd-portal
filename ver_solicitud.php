<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = $_SESSION['user_id'];
$u_data = $conn->query("SELECT rol, username FROM usuarios WHERE id=$uid")->fetch_assoc();
$rol_user = $u_data['rol'];
$username = $u_data['username'];

$tipo = $_GET['tipo'] ?? '';
$id = intval($_GET['id'] ?? 0);

// Mapeo
$mapa = ['trainee'=>'solicitudes_trainee', 'lateral'=>'solicitudes_lateral', 'pf'=>'solicitudes_pf', 'gc'=>'solicitudes_gc', 'leo_ccw'=>'solicitudes_leo_ccw', 'robo'=>'reportes_robo'];
if(!array_key_exists($tipo, $mapa) || $id==0) die("Error: Solicitud inválida");
$tabla = $mapa[$tipo];

// Obtener Solicitud
$res = $conn->query("SELECT * FROM $tabla WHERE id=$id");
if($res->num_rows == 0) die("No encontrada");
$data = $res->fetch_assoc();

// SEGURIDAD
$es_dueno = false;
if(isset($data['user_id']) && $data['user_id'] == $uid) $es_dueno = true;
elseif(isset($data['personaje_id'])) {
    $pid = $data['personaje_id'];
    $check = $conn->query("SELECT user_id FROM personajes WHERE id=$pid AND user_id=$uid");
    if($check->num_rows > 0) $es_dueno = true;
}
$es_admin = ($rol_user != 'Civil'); 
if(!$es_dueno && !$es_admin) die("ACCESO DENEGADO");

// 1. PROCESAR CAMBIO DE ESTADO (ADMIN)
if(isset($_POST['nuevo_estado']) && $es_admin) {
    $ne = $conn->real_escape_string($_POST['nuevo_estado']);
    $conn->query("UPDATE $tabla SET estado='$ne', fecha=CURRENT_TIMESTAMP WHERE id=$id");
    
    // Guardar log automático
    $msg_auto = "🔴 <strong>SISTEMA:</strong> Estado actualizado a <u>".strtoupper($ne)."</u>";
    $conn->query("INSERT INTO chat_mensajes (tabla_origen, id_solicitud, user_id, mensaje) VALUES ('$tabla', $id, $uid, '$msg_auto')");
    
    header("Location: ver_solicitud.php?tipo=$tipo&id=$id"); exit;
}

// 2. PROCESAR NUEVO COMENTARIO (FEEDBACK)
if(isset($_POST['nuevo_comentario'])) {
    $msg = $conn->real_escape_string($_POST['nuevo_comentario']);
    if(!empty($msg)) {
        $conn->query("INSERT INTO chat_mensajes (tabla_origen, id_solicitud, user_id, mensaje) VALUES ('$tabla', $id, $uid, '$msg')");
    }
    header("Location: ver_solicitud.php?tipo=$tipo&id=$id"); exit;
}

// 3. PROCESAR EDICIÓN DE DATOS (USUARIO)
if(isset($_POST['guardar_edicion'])) {
    $updates = [];
    foreach($_POST as $k => $v) {
        if(!in_array($k, ['guardar_edicion','id','tipo'])) {
            $v = $conn->real_escape_string($v);
            $updates[] = "$k = '$v'";
        }
    }
    if(count($updates) > 0) {
        $sql = "UPDATE $tabla SET " . implode(', ', $updates) . " WHERE id=$id";
        $conn->query($sql);
        // Log de edición
        $msg_auto = "✏️ <strong>USUARIO:</strong> Ha modificado la solicitud.";
        $conn->query("INSERT INTO chat_mensajes (tabla_origen, id_solicitud, user_id, mensaje) VALUES ('$tabla', $id, $uid, '$msg_auto')");
    }
    header("Location: ver_solicitud.php?tipo=$tipo&id=$id"); exit;
}

// Modo edición activo?
$editando = (isset($_GET['modo']) && $_GET['modo']=='editar' && $es_dueno && ($data['estado']=='Pendiente' || $data['estado']=='En Revision'));
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Expediente #<?=$id?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{background:#f0f2f5;padding-top:20px;}.card{border:none;box-shadow:0 2px 5px rgba(0,0,0,0.05);}.label-f{font-weight:bold;font-size:0.85rem;color:#555;text-transform:uppercase;}.comment-box{max-height:500px;overflow-y:auto;}.comment-item{background:white;border-left:4px solid #ccc;padding:10px;margin-bottom:10px;}.comment-HC,.comment-FTO,.comment-FLD{border-color:#dc3545;background:#fff5f5;}.comment-Civil{border-color:#0d6efd;}</style></head><body>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Expediente #<?=$id?> <span class="badge bg-secondary"><?=$data['estado']?></span></h3>
        <a href="<?=$es_admin?'admin.php':($tipo=='trainee'||$tipo=='lateral'?'empleo.php':'fld.php')?>" class="btn btn-outline-dark btn-sm">Volver</a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <h5 class="text-primary m-0">Información de la Solicitud</h5>
                    <?php if($es_dueno && !$editando && ($data['estado']=='Pendiente'||$data['estado']=='En Revision')): ?>
                        <a href="?tipo=<?=$tipo?>&id=<?=$id?>&modo=editar" class="btn btn-warning btn-sm fw-bold">✏️ EDITAR DATOS</a>
                    <?php endif; ?>
                </div>

                <?php if($editando): ?>
                    <form method="POST">
                        <input type="hidden" name="guardar_edicion" value="1">
                        <?php foreach($data as $k=>$v): if(in_array($k,['id','user_id','personaje_id','estado','fecha'])) continue; ?>
                        <div class="mb-3"><label class="label-f"><?=str_replace('_',' ',$k)?></label>
                        <textarea name="<?=$k?>" class="form-control" rows="<?=strlen($v)>50?3:1?>"><?=htmlspecialchars($v)?></textarea></div>
                        <?php endforeach; ?>
                        <button class="btn btn-success w-100">GUARDAR CAMBIOS</button>
                        <a href="?tipo=<?=$tipo?>&id=<?=$id?>" class="btn btn-link w-100">Cancelar</a>
                    </form>
                <?php else: ?>
                    <div class="row">
                        <?php foreach($data as $k=>$v): if(in_array($k,['id','user_id','personaje_id'])) continue; ?>
                        <div class="col-12 mb-3 border-bottom pb-2">
                            <span class="label-f d-block"><?=str_replace('_',' ',$k)?></span>
                            <span class="text-dark"><?=nl2br(htmlspecialchars($v))?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5">
            
            <?php if($es_admin): ?>
            <div class="card p-3 mb-4 border-warning">
                <h6 class="fw-bold">Cambiar Estado</h6>
                <form method="POST" class="d-flex gap-1">
                    <button name="nuevo_estado" value="Pendiente" class="btn btn-secondary btn-sm flex-fill">Pendiente</button>
                    <button name="nuevo_estado" value="En Revision" class="btn btn-warning btn-sm flex-fill">Revisión</button>
                    <button name="nuevo_estado" value="Aceptado" class="btn btn-success btn-sm flex-fill">ACEPTAR</button>
                    <button name="nuevo_estado" value="Rechazado" class="btn btn-danger btn-sm flex-fill">RECHAZAR</button>
                </form>
            </div>
            <?php endif; ?>

            <div class="card p-3 bg-light">
                <h6 class="fw-bold mb-3">📝 Observaciones / Retroalimentación</h6>
                
                <div class="comment-box mb-3">
                    <?php 
                    $msgs = $conn->query("SELECT c.*, u.username, u.rol FROM chat_mensajes c JOIN usuarios u ON c.user_id=u.id WHERE tabla_origen='$tabla' AND id_solicitud=$id ORDER BY fecha DESC");
                    if($msgs->num_rows == 0) echo "<p class='text-muted small text-center'>No hay observaciones aún.</p>";
                    while($m = $msgs->fetch_assoc()):
                    ?>
                    <div class="comment-item comment-<?=$m['rol']?>">
                        <div class="d-flex justify-content-between small mb-1">
                            <strong><?=$m['username']?> (<?=$m['rol']?>)</strong>
                            <span class="text-muted"><?=date('d/m H:i', strtotime($m['fecha']))?></span>
                        </div>
                        <div class="small"><?=$m['mensaje']?></div>
                    </div>
                    <?php endwhile; ?>
                </div>

                <form method="POST">
                    <textarea name="nuevo_comentario" class="form-control mb-2" rows="2" placeholder="Escribir una observación..." required></textarea>
                    <button class="btn btn-dark btn-sm w-100">PUBLICAR OBSERVACIÓN</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body></html>