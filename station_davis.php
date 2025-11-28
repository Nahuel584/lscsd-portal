<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Davis Station - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        /* HERO DAVIS */
        .hero { 
            background: linear-gradient(135deg, #343a40 0%, #000000 100%);
            height: 50vh; 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            flex-direction: column;
        }
        .hero-logo { height: 130px; width: auto; margin-bottom: 20px; filter: drop-shadow(0 0 10px rgba(0,0,0,0.5)); }
        .nav-custom { background: #0b3d26; border-bottom: 3px solid #d4af37; }
        
        .text-justify { text-align: justify; }
        .section-title { color: #0b3d26; font-weight: bold; border-bottom: 2px solid #d4af37; padding-bottom: 10px; margin-bottom: 20px; }
        .info-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #0b3d26; }
        
        footer { background-color: #161616; color: #ccc; padding-top: 60px; margin-top: 50px; }
        footer a { color: #ccc; text-decoration: none; }
        footer a:hover { color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark nav-custom">
    <div class="container"><a href="index.php" class="navbar-brand"><i class="fas fa-arrow-left"></i> Volver al Inicio</a></div>
</nav>

<div class="hero">
    <img src="imagenes/davis.png" class="hero-logo" alt="Logo Davis">
    <h1 class="display-4 fw-bold">Davis Sheriff's Station</h1>
    <p class="lead text-warning mb-0">Estación #28</p>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="info-box">
                <h3 class="section-title">Historia de la Estación</h3>
                <p class="text-justify">
                    El <strong>Departamento de Policía de Davis</strong> sirvió a la Ciudad de Davis y sus áreas no incorporadas desde 1906 hasta el 14 de mayo de 1998. El Departamento de Policía de Davis fue disuelto por el Concejo Municipal de Davis como resultado de las tasas de homicidios disparadas que quedaron desatendidas, junto con controversias significativas con las comunidades locales, múltiples reclamos de brutalidad policial y escándalos que involucraban a los ejecutivos del Departamento.
                </p>
                <p class="text-justify">
                    Las instalaciones de la antigua Estación de Policía de Davis se convirtieron posteriormente en un centro de actividades juveniles en un intento de combatir el elevado recuento de homicidios realizados por menores. Este centro estuvo en uso antes de cerrar a principios de 2000 debido a la falta de fondos para el programa.
                </p>
                <p class="text-justify">
                    Poco después, el 17 de septiembre de 2000, el Concejo Municipal de Davis contrató al <strong>Departamento del Sheriff del Condado de Los Santos</strong> para convertirse en la principal agencia municipal de aplicación de la ley para la Ciudad de Davis. Los enormes 22 millones de dólares anuales pagados por la Ciudad de Davis al Condado se utilizan para proporcionar una variedad de equipos especializados y diputados de patrulla altamente capacitados para servir a Davis y sus áreas no incorporadas.
                </p>
                <p class="text-justify text-muted fst-italic border-start border-4 border-warning ps-3">
                    Un año después de la apertura en 2000, el comando de la Estación del Sheriff de Davis adoptó <strong>"impavidus bellator"</strong> como el lema de la estación. Traducido del latín significa "el guerrero intrépido", rindiendo homenaje a los diputados que trabajan en la estación y la fuerza de voluntad que tienen para superar cualquier tarea, sin importar la dificultad.
                </p>
            </div>

            <div class="info-box" style="border-left-color: #dc3545;">
                <h3 class="section-title text-danger">Controversias y Desafíos</h3>
                <p class="text-justify">
                    A lo largo de la existencia de la Estación del Sheriff de Davis, brotaron una multitud de controversias bajo el mandato del Sheriff Joseph Cline y el Capitán Damian Suarez. Una variedad de escándalos de brutalidad, fraude y <strong>"deputy gangs"</strong> (pandillas de diputados) empañaron el nombre de la estación, resultando en manifestaciones justo afuera de las instalaciones. Una de las cuales fue el Concejo Municipal de Davis acusando a los ejecutivos del Departamento de estafar a la ciudad por horas de contrato, fabricando estadísticas sobre el cumplimiento de dichas horas.
                </p>
                <p class="text-justify">
                    Como resultado de los disturbios del 30 de julio de 2022, una diputada de la Estación del Sheriff de Davis dio un paso al frente para hablar sobre las supuestas denuncias de brutalidad encontradas en la estación en la fecha mencionada. La Diputada Sarah Ostrowski fue a una cadena de noticias local, denunciando el hecho de que la estación estaba <strong>institucionalmente corrupta</strong> e impregnada por pandillas violentas de diputados. Lo que destaca de esta queja es que todo fue hecho por una oficial que trabajó en la estación durante más de media década.
                </p>
            </div>

            <div class="info-box">
                <h3 class="section-title">Áreas de Servicio</h3>
                <p class="mb-3">La Estación del Sheriff de Davis sirve con orgullo a las siguientes comunidades:</p>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> Ciudad de Davis</li>
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> Strawberry</li>
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> Chamberlain Hills</li>
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> Rancho</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> Palomino Highlands</li>
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> Cypress Flats</li>
                            <li class="list-group-item"><i class="fas fa-map-pin text-success me-2"></i> La Puerta (No incorporada)</li>
                        </ul>
                    </div>
                </div>
            </div>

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