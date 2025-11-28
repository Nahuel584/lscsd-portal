<?php
session_start();
include 'db.php';

// 1. SEGURIDAD
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$uid = $_SESSION['user_id'];
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Usuario';

// 2. CREAR PJ
$error = "";
if(isset($_POST['crear_pj'])) {
    $cnt = $conn->query("SELECT COUNT(*) as c FROM personajes WHERE user_id=$uid")->fetch_assoc()['c'];
    if($cnt < 3) {
        $n = $conn->real_escape_string($_POST['nombre']);
        $d = $conn->real_escape_string($_POST['dob']);
        $a = $conn->real_escape_string($_POST['domicilio']);
        $dc = $conn->real_escape_string($_POST['discord']);
        
        // Validación básica de formato Nombre_Apellido
        if(strpos($n, '_') === false) {
            $error = "El nombre debe tener el formato Nombre_Apellido.";
        } else {
            if($conn->query("INSERT INTO personajes (user_id, nombre_completo, fecha_nacimiento, domicilio, discord) VALUES ($uid, '$n', '$d', '$a', '$dc')")) {
                header("Location: dashboard.php?msg=created"); exit;
            } else {
                $error = "Error al crear: " . $conn->error;
            }
        }
    } else {
        $error = "Has alcanzado el límite de 3 personajes.";
    }
}

// 3. SELECCIONAR PJ -> REDIRIGIR A INDEX
if(isset($_GET['seleccionar'])) {
    $pid = intval($_GET['seleccionar']);
    $res = $conn->query("SELECT * FROM personajes WHERE id=$pid AND user_id=$uid");
    if($res->num_rows > 0) {
        $_SESSION['pj_activo'] = $res->fetch_assoc();
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sheriff-green: #0b3d26; --sheriff-gold: #d4af37; }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        
        /* NAVBAR SIMPLIFICADO */
        .navbar-custom { background-color: var(--sheriff-green); border-bottom: 3px solid var(--sheriff-gold); }
        
        /* HERO SECTION PEQUEÑO */
        .dashboard-hero {
            background: linear-gradient(135deg, #1a1a1a 0%, #0b3d26 100%);
            color: white;
            padding: 40px 0;
            text-align: center;
            border-bottom: 1px solid #ddd;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        /* TARJETAS DE PERSONAJE */
        .char-card {
            background: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .char-card:hover { transform: translateY(-5px); box-shadow: 0 15px 25px rgba(0,0,0,0.1); border-color: var(--sheriff-gold); }
        
        .char-header {
            background-color: var(--sheriff-green);
            color: white;
            padding: 15px;
            text-align: center;
            border-bottom: 3px solid var(--sheriff-gold);
            position: relative;
        }
        
        .char-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .char-info { font-size: 0.9rem; color: #555; margin-bottom: 8px; }
        .char-info i { width: 25px; color: var(--sheriff-green); text-align: center; margin-right: 5px; background: #e9ecef; border-radius: 50%; padding: 5px; font-size: 0.8rem; }

        /* BOTÓN NUEVO PERSONAJE (Estilo Card) */
        .new-char-card {
            border: 2px dashed #ccc;
            background: transparent;
            color: #777;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            cursor: pointer;
            min-height: 250px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .new-char-card:hover { border-color: var(--sheriff-gold); color: var(--sheriff-green); background: rgba(212, 175, 55, 0.05); transform: translateY(-5px); }

        .btn-gold { background: var(--sheriff-gold); color: #000; font-weight: bold; border: none; width: 100%; padding: 10px; text-transform: uppercase; transition: 0.2s; margin-top: auto; }
        .btn-gold:hover { background: #f1c40f; }

        /* MODAL */
        .modal-header { background-color: var(--sheriff-green); color: white; border-bottom: 3px solid var(--sheriff-gold); }
        .btn-close-white { filter: invert(1); }
        
        footer { margin-top: auto; background-color: #111; color: #777; padding: 20px 0; text-align: center; border-top: 3px solid var(--sheriff-gold); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="imagenes/lscsd.png" width="40" class="me-3" alt="Logo">
                <span class="fw-bold">LSCSD | Dashboard</span>
            </a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-white me-3 d-none d-md-block">Bienvenido, <strong><?php echo $username; ?></strong></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt me-1"></i> Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-hero">
        <div class="container">
            <h2 class="fw-bold">Selección de Identidad</h2>
            <p class="lead mb-0 text-white-50">Selecciona el personaje con el que deseas operar hoy.</p>
        </div>
    </div>

    <div class="container py-5">
        <?php if($error): ?>
            <div class="alert alert-danger text-center mb-4 shadow-sm border-0"><i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row g-4 justify-content-center">
            
            <?php 
            $res = $conn->query("SELECT * FROM personajes WHERE user_id=$uid");
            $cantidad_pj = $res->num_rows;
            while($row = $res->fetch_assoc()): 
            ?>
            <div class="col-md-4 col-lg-3">
                <div class="char-card">
                    <div class="char-header">
                        <i class="fas fa-user-shield fa-3x mb-2 opacity-75"></i>
                        <h5 class="fw-bold m-0 text-truncate"><?php echo $row['nombre_completo']; ?></h5>
                    </div>
                    <div class="char-body">
                        <div class="char-info"><i class="fab fa-discord"></i> <?php echo $row['discord']; ?></div>
                        <div class="char-info"><i class="fas fa-map-marker-alt"></i> <?php echo $row['domicilio']; ?></div>
                        <div class="char-info"><i class="fas fa-birthday-cake"></i> <?php echo date('d/m/Y', strtotime($row['fecha_nacimiento'])); ?></div>
                        
                        <hr class="my-3 text-muted opacity-25">
                        
                        <a href="?seleccionar=<?php echo $row['id']; ?>" class="btn btn-gold shadow-sm">
                            <i class="fas fa-play me-2"></i> Seleccionar
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>

            <?php if($cantidad_pj < 3): ?>
            <div class="col-md-4 col-lg-3">
                <div class="new-char-card h-100" data-bs-toggle="modal" data-bs-target="#modalNew">
                    <i class="fas fa-plus-circle fa-4x mb-3"></i>
                    <h5 class="fw-bold">Crear Personaje</h5>
                    <p class="small text-center px-3 mb-0">Registra una nueva identidad ciudadana en la base de datos.</p>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <footer>
        <div class="container">
            <small>&copy; 2025 Los Santos County Sheriff's Department. Panel de Acceso Restringido.</small>
        </div>
    </footer>

    <div class="modal fade" id="modalNew" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i> Nuevo Expediente</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST">
                        <input type="hidden" name="crear_pj" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej: John_Doe" required>
                            <div class="form-text small">Debe incluir guión bajo ( _ ) entre nombre y apellido.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Fecha de Nacimiento</label>
                            <input type="date" name="dob" class="form-control" min="1900-01-01" max="2025-12-31" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Domicilio Principal</label>
                            <input type="text" name="domicilio" class="form-control" placeholder="Ej: 1234 Paleto Blvd" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Usuario de Discord</label>
                            <input type="text" name="discord" class="form-control" placeholder="Ej: usuario#1234" required>
                        </div>

                        <div class="d-grid mt-4">
                            <button class="btn btn-gold py-2">REGISTRAR IDENTIDAD</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>