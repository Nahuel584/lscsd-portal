<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MCB - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        /* HERO MEJORADO */
        .hero { 
            background: linear-gradient(135deg, #2c3e50 0%, #000000 100%);
            height: 50vh; 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            flex-direction: column;
        }
        .hero-logo { height: 120px; width: auto; margin-bottom: 20px; filter: drop-shadow(0 0 10px rgba(0,0,0,0.5)); }
        .nav-custom { background: #0b3d26; border-bottom: 3px solid #d4af37; }
        footer { background-color: #161616; color: #ccc; padding-top: 60px; margin-top: 50px; }
        footer a { color: #ccc; text-decoration: none; }
        footer a:hover { color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark nav-custom">
    <div class="container"><a href="index.php" class="navbar-brand"><i class="fas fa-arrow-left"></i> Volver a LSCSD</a></div>
</nav>

<div class="hero">
    <img src="imagenes/mcj.png" class="hero-logo" alt="Logo MCB">
    <h1 class="display-4 fw-bold">Major Crimes Bureau</h1>
    <p class="lead text-warning mb-0">Investigaciones Complejas y Homicidios</p>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-success fw-bold mb-4">La Élite Investigativa</h2>
            <p>El <strong>Major Crimes Bureau (MCB)</strong> es responsable de investigar los crímenes más atroces, mediáticos y complejos dentro del condado. Cuando un crimen excede la capacidad investigativa de una estación local, MCB toma el mando.</p>
            
            <h4 class="mt-4 text-dark">Áreas de Especialización</h4>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item bg-transparent"><strong>Homicide Detail:</strong> Investigadores expertos dedicados a resolver asesinatos, suicidios cuestionables y muertes accidentales complejas. Utilizan lo último en ciencia forense y tecnología de ADN.</li>
                <li class="list-group-item bg-transparent"><strong>Metro Detail:</strong> Enfocados en el crimen organizado "de carrera", mafias tradicionales, cárteles de droga internacionales y grandes redes de robo organizado.</li>
                <li class="list-group-item bg-transparent"><strong>Vice & Cyber Crimes:</strong> Lucha contra la trata de personas, la explotación, el juego ilegal y los crímenes cibernéticos de alta tecnología.</li>
            </ul>
            
            <p>Los detectives de MCB son seleccionados por su tenacidad, atención extrema al detalle y capacidad para manejar casos de larga duración que pueden tardar meses o incluso años en resolverse con éxito en la corte.</p>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="d-flex align-items-center mb-3"><img src="imagenes/lscsd.png" width="40" class="me-2"><h5 class="mb-0 text-white">LSCSD</h5></div>
                <div class="mt-3"><a href="https://discord.gg/lscsd" target="_blank" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-discord"></i> Discord</a><a href="https://lscsd.gtaw.es/index.php" target="_blank" class="btn btn-outline-light btn-sm"><i class="fas fa-comments"></i> Foro</a></div>
            </div>
            <div class="col-md-4 mb-4"><h5 class="text-warning">Ubicaciones</h5><ul class="list-unstyled small"><li>Davis Station (#28)</li><li>Senora Station (#11)</li></ul></div>
            <div class="col-md-4 mb-4"><h5 class="text-warning">Enlaces</h5><ul class="list-unstyled"><li><a href="empleo.php">Carrera</a></li><li><a href="fld.php">Licencias</a></li></ul></div>
        </div>
        <div class="text-center py-3 border-top border-secondary small">&copy; 2025 LSCSD.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>