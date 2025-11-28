<?php
session_start();
include 'db.php';

// 1. SEGURIDAD: Verificar Login
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// 2. SEGURIDAD: Verificar Rango
// Recuperamos el rol desde la sesión (login.php ya lo guarda como $_SESSION['rol'])
$rol = $_SESSION['rol'];
$rangos_permitidos = ['HC', 'FTO', 'FLD', 'Deputy'];

// Si el rol NO está en la lista permitida
if (!in_array($rol, $rangos_permitidos)) {
    die("<div style='padding:50px;text-align:center;background:#222;color:white;font-family:sans-serif;'>
            <h1>⛔ ACCESO DENEGADO</h1>
            <p>Tu rango actual ($rol) no tiene permiso para ver denuncias.</p>
            <a href='index.php' style='color:gold'>Volver</a>
         </div>");
}

// 3. LÓGICA DE BORRADO (Solo para NO Deputies)
if (isset($_GET['borrar']) && $rol != 'Deputy') {
    $id_borrar = intval($_GET['borrar']);
    $conn->query("DELETE FROM denuncias WHERE id = $id_borrar");
    header("Location: ver_denuncias.php"); // Recargar para limpiar URL
    exit;
}

// 4. CONSULTA
$sql = "SELECT * FROM denuncias ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Base de Datos de Denuncias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .navbar-custom { background-color: #1e2124; border-bottom: 3px solid #d4af37; }
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .badge-rol { background: #d4af37; color: black; padding: 5px 10px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="fas fa-database me-2"></i> Central de Denuncias</span>
        <span class="text-white">
            Viendo como: <span class="badge-rol"><?php echo $rol; ?></span>
            <a href="index.php" class="btn btn-outline-light btn-sm ms-3">Salir</a>
        </span>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="table-container">
        <h4 class="mb-4 text-dark border-bottom pb-2">Denuncias Recientes</h4>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Delito</th>
                        <th>Fecha / Hora</th>
                        <th>Ubicación</th>
                        <th>Denunciante</th>
                        <th style="width: 35%;">Descripción</th>
                        
                        <?php if ($rol != 'Deputy'): ?>
                            <th class="text-center">Acciones</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><span class="badge bg-danger"><?php echo $row['tipo_delito']; ?></span></td>
                            <td>
                                <?php echo date('d/m/Y', strtotime($row['fecha'])); ?><br>
                                <small class="text-muted"><?php echo date('H:i', strtotime($row['horario'])); ?></small>
                            </td>
                            <td>
                                <strong><?php echo $row['zona']; ?></strong><br>
                                <small><?php echo $row['calle']; ?>, <?php echo $row['distrito']; ?></small>
                            </td>
                            <td>
                                <?php echo $row['nombre_denunciante']; ?><br>
                                <small class="text-muted"><i class="fas fa-phone"></i> <?php echo $row['telefono']; ?></small>
                            </td>
                            <td><small><?php echo $row['descripcion']; ?></small></td>

                            <?php if ($rol != 'Deputy'): ?>
                                <td class="text-center">
                                    <a href="ver_denuncias.php?borrar=<?php echo $row['id']; ?>" 
                                       class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('¿Estás seguro de eliminar esta denuncia permanentemente?');">
                                       <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No hay denuncias registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>