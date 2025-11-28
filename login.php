<?php
session_start();
include 'db.php';

if(isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit; }

// Generar Token CSRF si no existe
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }

$msg = "";
$ip_actual = $_SERVER['REMOTE_ADDR'];
$navegador_actual = $_SERVER['HTTP_USER_AGENT'];

// --- 1. FUNCIÓN ANTI-FUERZA BRUTA (Con Prepared Statements) ---
function verificarBloqueo($conn, $ip) {
    $tiempo_bloqueo = 15; // Minutos
    $limite_intentos = 5; // Intentos

    $stmt = $conn->prepare("SELECT intentos, ultimo_intento FROM login_intentos WHERE ip_address = ?");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $tiempo_pasado = (time() - strtotime($data['ultimo_intento'])) / 60;

        if($data['intentos'] >= $limite_intentos && $tiempo_pasado < $tiempo_bloqueo) {
            return true; // Está bloqueado
        }
        if($tiempo_pasado >= $tiempo_bloqueo) {
            $conn->query("DELETE FROM login_intentos WHERE ip_address = '$ip'"); // Resetear si pasó el tiempo
        }
    }
    return false;
}

function registrarFallo($conn, $ip) {
    // Usamos INSERT ON DUPLICATE KEY para ahorrar código SQL
    $stmt = $conn->prepare("INSERT INTO login_intentos (ip_address, intentos, ultimo_intento) VALUES (?, 1, NOW()) ON DUPLICATE KEY UPDATE intentos = intentos + 1, ultimo_intento = NOW()");
    $stmt->bind_param("s", $ip);
    $stmt->execute();
}

// --- PROCESAMIENTO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // A. SEGURIDAD: HONEYPOT (Trampa para bots)
    // Si el campo invisible 'website' tiene algo, es un bot.
    if (!empty($_POST['website'])) {
        die("Acceso denegado."); // Muerte silenciosa al bot
    }

    // B. SEGURIDAD: CSRF
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Error de validación de seguridad (CSRF). Recarga la página.");
    }

    $accion = $_POST['accion'];

    // --- REGISTRO ---
    if ($accion == 'registro') {
        $user = trim($_POST['username']);
        $pass = $_POST['password'];

        // Validación básica
        if(strlen($pass) < 6) {
            $msg = "<div class='alert alert-danger text-center shadow-sm'><i class='fas fa-exclamation-triangle'></i> La contraseña es muy corta (mínimo 6).</div>";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $user)) { 
            // Solo letras, números y guión bajo para evitar caracteres raros
            $msg = "<div class='alert alert-warning text-center shadow-sm'><i class='fas fa-bug'></i> El usuario contiene caracteres inválidos.</div>";
        } else {
            // Verificar si existe (Prepared Statement)
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
            $stmt->bind_param("s", $user);
            $stmt->execute();
            if($stmt->get_result()->num_rows > 0) {
                $msg = "<div class='alert alert-warning text-center shadow-sm'><i class='fas fa-user-times'></i> El usuario ya existe.</div>";
            } else {
                // Crear usuario
                $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO usuarios (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $user, $pass_hash);
                
                if($stmt->execute()) {
                    $msg = "<div class='alert alert-success text-center shadow-sm'><i class='fas fa-check-circle'></i> Cuenta creada. Inicia sesión.</div>";
                } else {
                    $msg = "<div class='alert alert-danger'>Error técnico. Intenta más tarde.</div>";
                }
            }
        }
    }

    // --- LOGIN ---
    if ($accion == 'login') {
        if(verificarBloqueo($conn, $ip_actual)) {
            $msg = "<div class='alert alert-danger text-center shadow-sm fw-bold'><i class='fas fa-hand-paper'></i> Demasiados intentos. Espera 15 minutos.</div>";
        } else {
            $user = trim($_POST['username']);
            $pass = $_POST['password'];

            // Buscar usuario (Prepared Statement)
            $stmt = $conn->prepare("SELECT id, username, password, rol FROM usuarios WHERE username = ?");
            $stmt->bind_param("s", $user);
            $stmt->execute();
            $res = $stmt->get_result();

            if($res->num_rows > 0) {
                $row = $res->fetch_assoc();
                if(password_verify($pass, $row['password'])) {
                    // ÉXITO
                    $conn->query("DELETE FROM login_intentos WHERE ip_address = '$ip_actual'");
                    session_regenerate_id(true); // Prevenir Session Fixation
                    
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['rol'] = $row['rol'];
                    
                    // SEGURIDAD EXTRA: Guardamos el navegador para validar en dashboard
                    $_SESSION['user_agent'] = $navegador_actual; 

                    header("Location: dashboard.php");
                    exit;
                } else {
                    // FALLO CONTRASEÑA
                    registrarFallo($conn, $ip_actual);
                    sleep(1); // Retraso artificial para molestar a fuerza bruta
                    $msg = "<div class='alert alert-danger text-center shadow-sm'><i class='fas fa-key'></i> Contraseña incorrecta.</div>";
                }
            } else {
                // USUARIO NO EXISTE
                registrarFallo($conn, $ip_actual);
                sleep(1); // Retraso artificial
                $msg = "<div class='alert alert-danger text-center shadow-sm'><i class='fas fa-user-slash'></i> Credenciales inválidas.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Seguro - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sheriff-green: #0b3d26; --sheriff-gold: #d4af37; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; min-height: 100vh; display: flex; flex-direction: column; }
        
        /* NAVBAR INTEGRADA */
        .navbar-custom { background-color: var(--sheriff-green); border-bottom: 3px solid var(--sheriff-gold); padding: 12px 0; }
        
        /* CAJA DE LOGIN */
        .auth-box { 
            background: white; 
            padding: 40px; 
            border-radius: 8px; 
            border-top: 5px solid var(--sheriff-gold); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        }

        /* PESTAÑAS (TABS) PERSONALIZADAS */
        .nav-tabs { border-bottom: 2px solid #eee; }
        .nav-link { color: #666; font-weight: 600; border: none; }
        .nav-link.active { color: var(--sheriff-green); border-bottom: 3px solid var(--sheriff-green); background: transparent; }
        .nav-link:hover { color: var(--sheriff-green); }

        /* INPUTS Y BOTONES */
        .form-control:focus { border-color: var(--sheriff-green); box-shadow: 0 0 0 0.2rem rgba(11, 61, 38, 0.15); }
        .input-group-text { background: #f8f9fa; border-right: none; color: var(--sheriff-green); }
        .form-control { border-left: none; }
        
        .btn-gold { background: var(--sheriff-gold); color: #000; font-weight: bold; border: none; width: 100%; padding: 12px; transition: 0.3s; }
        .btn-gold:hover { background: #f1c40f; }

        /* FOOTER */
        footer { margin-top: auto; background-color: #111; color: #777; padding: 30px 0; text-align: center; border-top: 3px solid var(--sheriff-gold); }
        
        /* OCULTAR HONEYPOT */
        .trap-field { display: none; visibility: hidden; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="imagenes/lscsd.png" width="40" class="me-3" alt="Logo LSCSD">
                <div class="d-flex flex-column">
                    <span style="font-weight: 900; line-height: 1; letter-spacing: 1px;">LOS SANTOS COUNTY</span>
                    <span style="font-size: 0.85rem; color: var(--sheriff-gold); letter-spacing: 2px;">SHERIFF'S DEPARTMENT</span>
                </div>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm"><i class="fas fa-home me-1"></i> Volver al Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Portal de Acceso</h2>
                    <p class="text-muted">Gestiona tus trámites y expedientes</p>
                </div>

                <?php echo $msg; ?>

                <div class="auth-box">
                    <ul class="nav nav-tabs nav-fill mb-4" id="authTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-panel" type="button">INICIAR SESIÓN</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-panel" type="button">REGISTRARSE</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="authTabContent">
                        
                        <div class="tab-pane fade show active" id="login-panel">
                            <form method="POST">
                                <input type="hidden" name="accion" value="login">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                
                                <input type="text" name="website" class="trap-field" autocomplete="off" tabindex="-1">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">USUARIO</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" name="username" class="form-control" placeholder="Nombre de usuario" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold small text-secondary">CONTRASEÑA</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                    </div>
                                </div>

                                <button class="btn btn-gold rounded-1">INGRESAR AL SISTEMA</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="register-panel">
                            <div class="alert alert-light border small text-muted mb-3">
                                <i class="fas fa-info-circle"></i> Crea una cuenta para gestionar tus licencias, carrera y denuncias.
                            </div>
                            <form method="POST">
                                <input type="hidden" name="accion" value="registro">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                
                                <input type="text" name="website" class="trap-field" autocomplete="off" tabindex="-1">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">NUEVO USUARIO</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-plus"></i></span>
                                        <input type="text" name="username" class="form-control" placeholder="Elige un usuario (letras y números)" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold small text-secondary">CONTRASEÑA</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6">
                                    </div>
                                </div>

                                <button class="btn btn-dark w-100 rounded-1 fw-bold">CREAR CUENTA</button>
                            </form>
                        </div>

                    </div>
                </div>

                <div class="text-center mt-4 text-muted small">
                    <i class="fas fa-shield-alt text-success"></i> Conexión Segura & Protegida
                </div>

            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <small>&copy; 2025 Los Santos County Sheriff's Department. Todos los derechos reservados.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>