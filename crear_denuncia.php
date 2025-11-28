<?php
session_start();
include 'db.php';

// Procesar el formulario si se envía
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $conn->real_escape_string($_POST['nombre']);
    $tel = $conn->real_escape_string($_POST['telefono']);
    $del = $conn->real_escape_string($_POST['delito']);
    $fec = $conn->real_escape_string($_POST['fecha']);
    $hor = $conn->real_escape_string($_POST['hora']);
    $zon = $conn->real_escape_string($_POST['zona']);
    $dis = $conn->real_escape_string($_POST['distrito']);
    $cal = $conn->real_escape_string($_POST['calle']);
    $des = $conn->real_escape_string($_POST['descripcion']);

    $sql = "INSERT INTO denuncias (tipo_delito, zona, fecha, horario, distrito, calle, nombre_denunciante, telefono, descripcion) 
            VALUES ('$del', '$zon', '$fec', '$hor', '$dis', '$cal', '$nom', '$tel', '$des')";

    if ($conn->query($sql)) {
        $mensaje = "<div class='alert alert-success text-center fw-bold shadow'><i class='fas fa-check-circle'></i> Denuncia registrada correctamente. Las autoridades han sido notificadas.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Denuncias - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
        .navbar-custom { background-color: #0b3d26; border-bottom: 3px solid #d4af37; }
        .hero { background: linear-gradient(135deg, #1a1a1a 0%, #0b3d26 100%); color: white; padding: 60px 0; text-align: center; }
        .form-box { background: white; padding: 40px; border-radius: 8px; border-top: 5px solid #d4af37; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn-gold { background: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background: #f1c40f; }
        label { font-weight: 600; color: #0b3d26; margin-bottom: 5px; }
        footer { background-color: #111; color: #bbb; padding-top: 50px; margin-top: 50px; border-top: 5px solid #d4af37; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="imagenes/lscsd.png" width="40" class="me-3">
                <span class="fw-bold">LSCSD</span>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm">Volver al Inicio</a>
            </div>
        </div>
    </nav>

    <div class="hero">
        <h1 class="display-5 fw-bold">Sistema de Denuncias Ciudadanas</h1>
        <p class="lead text-warning">Reporte delitos o actividades sospechosas de forma segura</p>
    </div>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php echo $mensaje; ?>
                
                <div class="form-box">
                    <form method="POST">
                        <h4 class="mb-4 text-decoration-underline text-secondary">Información del Incidente</h4>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label>Nombre del Denunciante</label>
                                <input type="text" name="nombre" class="form-control" required placeholder="Nombre Apellido">
                            </div>
                            <div class="col-md-6">
                                <label>Teléfono de Contacto</label>
                                <input type="text" name="telefono" class="form-control" required placeholder="555-XXXX">
                            </div>

                            <div class="col-12"><hr></div>

                            <div class="col-md-4">
                                <label>Tipo de Delito</label>
                                <select name="delito" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                    <option value="Robo">Robo / Hurto</option>
                                    <option value="Agresión">Agresión / Pelea</option>
                                    <option value="Vandalismo">Vandalismo</option>
                                    <option value="Tráfico">Drogas / Armas</option>
                                    <option value="Homicidio">Homicidio</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label>Fecha</label>
                                <input type="date" name="fecha" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label>Horario Aprox.</label>
                                <input type="time" name="hora" class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label>Zona (Ej: Davis)</label>
                                <input type="text" name="zona" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label>Distrito</label>
                                <input type="text" name="distrito" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label>Calle</label>
                                <input type="text" name="calle" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label>Descripción de los Hechos</label>
                                <textarea name="descripcion" class="form-control" rows="5" required placeholder="Describa detalladamente lo sucedido..."></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-gold w-100 py-2 fs-5">ENVIAR DENUNCIA</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container text-center pb-4">
            <small>&copy; 2025 Los Santos County Sheriff's Department.</small>
        </div>
    </footer>

</body>
</html>