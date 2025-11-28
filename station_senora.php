<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Senora Station - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        /* HERO SENORA */
        .hero { 
            background: linear-gradient(135deg, #5e4b35 0%, #2b2216 100%);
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
        .section-title { color: #5e4b35; font-weight: bold; border-bottom: 2px solid #d4af37; padding-bottom: 10px; margin-bottom: 20px; }
        .info-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #5e4b35; }
        
        /* Tarjetas de programas */
        .prog-card { background: #fff; border: 1px solid #eee; padding: 20px; height: 100%; border-top: 3px solid #d4af37; }
        .prog-title { font-weight: bold; color: #0b3d26; margin-bottom: 15px; text-transform: uppercase; font-size: 0.9rem; }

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
    <img src="imagenes/senora.png" class="hero-logo" alt="Logo Senora">
    <h1 class="display-4 fw-bold">Senora Sheriff's Station</h1>
    <p class="lead text-warning mb-0">Estación #11</p>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="info-box">
                <h3 class="section-title">Historia de la Estación</h3>
                <p class="text-justify">
                    La Estación del Sheriff de Senora remonta su historia a 1900, cuando Mace Mays fue elegido como el primer Alguacil (Constable) de Sandy Shores. En los primeros días, antes de la construcción de la primera estación del sheriff del área, las oficinas del sheriff generalmente estaban ubicadas en la parte trasera de otros negocios locales, como bares y concesionarios de automóviles.
                </p>
                <p class="text-justify">
                    En 1937, la Estación de Senora se inauguró en la esquina de lo que ahora es Mountain View Drive y Alhambra Drive. El mismo año, el Departamento del Sheriff del Condado de Los Santos instituyó su primer sistema de radio bidireccional. En 1961, el nombre de la estación cambió a <strong>Tongva Valley Station</strong> y permaneció así hasta 1996, cuando se trasladó a su ubicación actual y pasó a llamarse Senora Station una vez más.
                </p>
                <p class="text-justify">
                    Hoy en día, la Estación del Sheriff de Senora es una de las más grandes del condado y es responsable del área de patrulla más extensa con más de 500 millas cuadradas, cubriendo toda la parte noreste del condado.
                </p>
                <div class="bg-light p-3 rounded border mt-3">
                    <strong>Área de Servicio:</strong> Paleto Bay, Mount Chiliad, Mount Gordo, Grapeseed, Raton Canyon, Sandy Shores, Grand Senora Desert, Harmony, Tongva Hills, Banham Canyon, North Chumash, Pacific Bluffs, Vinewood Hills, Richman, Del Perro, Rockford Hills, Vespucci, Little Seoul, Downtown LS, Vinewood.
                </div>
            </div>

            <h3 class="mb-4 text-center fw-bold text-uppercase" style="color: #0b3d26;">Programas Especializados de la Estación</h3>
            
            <div class="row g-4">
                
                <div class="col-md-6">
                    <div class="prog-card">
                        <div class="prog-title"><i class="fas fa-motorcycle me-2"></i> Traffic Services</div>
                        <p class="small text-muted text-justify">
                            Una unidad de diputados especialmente capacitados proporciona servicios de investigación y cumplimiento de tráfico. La unidad está compuesta por un sargento, un coordinador, tres investigadores de tráfico y hasta 13 diputados de cumplimiento. Cada miembro está capacitado para realizar investigaciones de accidentes, recibiendo entrenamiento adicional de la Patrulla de Carreteras de San Andreas (SAHP) en reconstrucción de accidentes. También administran el programa de cumplimiento de vehículos todoterreno (Off-Highway).
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="prog-card">
                        <div class="prog-title"><i class="fas fa-shield-alt me-2"></i> North County Crime Impact Team</div>
                        <p class="small text-muted text-justify">
                            El Equipo de Impacto contra el Crimen del Condado Norte es un equipo de vigilancia policial proactiva formado para proporcionar cobertura entre las estaciones de Senora, Paleto Bay y Palomino. Se enfoca en la supresión de pandillas, patrullaje dirigido, operaciones de vigilancia e investigaciones. Los miembros del NCCIT a menudo son llamados para proporcionar recursos de mano de obra adicionales para resolver problemas especiales en las áreas de servicio de las tres estaciones.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="prog-card">
                        <div class="prog-title"><i class="fas fa-dog me-2"></i> Canine Team (K-9)</div>
                        <p class="small text-muted text-justify">
                            Un equipo de seis diputados y un sargento junto con sus compañeros caninos brindan servicios de apoyo las 24 horas, los 7 días de la semana. Antes de la asignación, tanto el manejador como el canino deben someterse a un curso básico de 240 horas certificado. Los caninos están entrenados en detección de narcóticos, armas de fuego, explosivos y aprehensión.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="prog-card">
                        <div class="prog-title"><i class="fas fa-house-user me-2"></i> Resident Deputies</div>
                        <p class="small text-muted text-justify">
                            Sirven a los residentes de comunidades rurales conectándolos con un punto de contacto policial que comprende las necesidades únicas de esas comunidades. Como expertos en su terreno local, a menudo se les llama para ayudar en los esfuerzos de búsqueda y rescate. Reciben entrenamiento cruzado como Técnicos en Emergencias Médicas (EMT) y Técnicos de Rescate.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="prog-card">
                        <div class="prog-title"><i class="fas fa-hiking me-2"></i> Search and Rescue (SAR)</div>
                        <p class="small text-muted text-justify">
                            Fundado en 1965, el equipo SAR de Senora brinda servicios las 24 horas, los 365 días del año. Compuesto mayoritariamente por voluntarios civiles (algunos entrenados como diputados de reserva nivel II) y diputados de tiempo completo. Sus capacidades incluyen rescate terrestre, rescate con cuerdas, atención médica de emergencia, rescate técnico, rescate en aguas rápidas y operaciones helitransportadas.
                        </p>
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