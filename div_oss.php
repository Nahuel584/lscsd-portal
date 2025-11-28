<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>OSS - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        /* HERO MEJORADO */
        .hero { 
            background: linear-gradient(135deg, #1a1a1a 0%, #333333 100%);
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
        
        /* Estilos de lista para las responsabilidades */
        .responsibility-list li { margin-bottom: 8px; position: relative; padding-left: 20px; }
        .responsibility-list li::before { content: "•"; color: #0b3d26; font-weight: bold; position: absolute; left: 0; }
        .unit-header { border-left: 5px solid #0b3d26; padding-left: 15px; color: #222; margin-top: 40px; margin-bottom: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark nav-custom">
    <div class="container"><a href="index.php" class="navbar-brand"><i class="fas fa-arrow-left"></i> Volver a LSCSD</a></div>
</nav>

<div class="hero">
    <img src="imagenes/oss.png" class="hero-logo" alt="Logo OSS">
    <h1 class="display-4 fw-bold">Operation Safe Streets</h1>
    <p class="lead text-warning mb-0">Inteligencia y Supresión de Pandillas</p>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h2 class="text-success fw-bold mb-4">Estructura del Bureau</h2>
            <p class="lead">El Operation Safe Streets Bureau (OSS) está compuesto por los siguientes detalles operativos:</p>
            
            <div class="row text-center mb-4">
                <div class="col-md-4"><div class="p-3 border rounded bg-white shadow-sm fw-bold">Gang Enforcement Team (GET)</div></div>
                <div class="col-md-4"><div class="p-3 border rounded bg-white shadow-sm fw-bold">Operation Safe Street Detail (OSS)</div></div>
                <div class="col-md-4"><div class="p-3 border rounded bg-white shadow-sm fw-bold">Gang Surveillance Unit (GSU)</div></div>
            </div>

            <h3 class="unit-header">Gang Enforcement Team (GET)</h3>
            <p>Es el componente uniformado encargado de la supresión directa en las calles. Sus responsabilidades incluyen:</p>
            <ul class="list-unstyled responsibility-list text-muted">
                <li>Proporcionar personal uniformado para realizar patrullajes dirigidos en las áreas de pandillas más activas o violentas.</li>
                <li>Recopilar, difundir e intercambiar información sobre pandillas callejeras y su asociación con los investigadores de OSS y otro personal policial.</li>
                <li>Proporcionar capacitación en servicio para agencias policiales externas que trabajan en la supresión de pandillas.</li>
                <li>Participar y preparar presentaciones para grupos cívicos sobre pandillas callejeras y sus actividades.</li>
            </ul>

            <h3 class="unit-header">Operation Safe Street Detail (OSS)</h3>
            <p>El componente investigativo principal, integrado en las estaciones de patrulla. Sus responsabilidades incluyen:</p>
            <ul class="list-unstyled responsibility-list text-muted">
                <li>Investigar delitos graves de alto grado cometidos por pandillas objetivo.</li>
                <li>Recopilar, coordinar y difundir información relativa a las pandillas y sus actividades delictivas relacionadas.</li>
                <li>Mantener enlace con diversas agencias locales, estatales y federales en materia de pandillas callejeras.</li>
                <li>Proporcionar capacitación interna a otros burós y unidades dentro del Departamento.</li>
                <li>Proporcionar experiencia técnica y testimonio de expertos en tribunales para otras agencias policiales.</li>
                <li>Realizar presentaciones a grupos comunitarios sobre pandillas y actividades delictivas.</li>
                <li>Participar en esfuerzos de supresión de pandillas callejeras dentro de las áreas asignadas al equipo OSS.</li>
                <li>Gestión y actualización de la base de datos SANGang.</li>
            </ul>

            <h3 class="unit-header">Gang Surveillance Unit (GSU)</h3>
            <p>Unidad especializada en seguimiento y operaciones tácticas de vigilancia. Sus responsabilidades incluyen:</p>
            <ul class="list-unstyled responsibility-list text-muted">
                <li>Vigilancia móvil, fija y electrónica de miembros de pandillas buscados.</li>
                <li>Asistir a los equipos de Operation Safe Street Detail (OSS) de las estaciones con la localización de sospechosos buscados.</li>
                <li>Preparación de órdenes de registro y órdenes de arresto.</li>
                <li>Ejecución de servicios de órdenes de registro y arresto de alto riesgo.</li>
                <li>Trabajar y asistir a agencias policiales estatales y federales en operaciones conjuntas.</li>
            </ul>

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