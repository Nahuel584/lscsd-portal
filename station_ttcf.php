<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TTCF - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        /* HERO TTCF - Tono Gris/Azulado Acero para prisión */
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
        /* Si tienes la imagen, cambia el src abajo. Si no, usa este placeholder */
        .hero-logo { 
            height: 120px; width: auto; margin-bottom: 20px; 
            filter: drop-shadow(0 0 10px rgba(0,0,0,0.5));
            border-radius: 10px;
        }
        .nav-custom { background: #0b3d26; border-bottom: 3px solid #d4af37; }
        
        .text-justify { text-align: justify; }
        .section-title { color: #2c3e50; font-weight: bold; border-bottom: 2px solid #d4af37; padding-bottom: 10px; margin-bottom: 20px; }
        .info-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #2c3e50; }
        
        /* Cards de Servicios */
        .service-card { background: #fff; border: 1px solid #eee; padding: 20px; height: 100%; border-top: 3px solid #d4af37; transition:0.3s; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .service-title { font-weight: bold; color: #0b3d26; margin-bottom: 10px; font-size: 1.1rem; }

        footer { background-color: #161616; color: #ccc; padding-top: 60px; margin-top: 50px; }
        footer a { color: #ccc; text-decoration: none; } footer a:hover { color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark nav-custom">
    <div class="container"><a href="index.php" class="navbar-brand"><i class="fas fa-arrow-left"></i> Volver al Inicio</a></div>
</nav>

<div class="hero">
    <img src="https://placehold.co/150x150/333/fff?text=TTCF" class="hero-logo" alt="Logo TTCF">
    
    <h1 class="display-4 fw-bold">Twin Towers Correctional Facility</h1>
    <p class="lead text-warning mb-0">Custodia, Seguridad y Rehabilitación</p>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="info-box">
                <h3 class="section-title">Historia y Antecedentes</h3>
                <p class="text-justify">
                    La Twin Towers Correctional Facility abrió sus puertas en el verano de 1997, bajo el liderazgo del Sheriff Darrell Button. Sin embargo, tras varios escándalos de brutalidad y mala conducta, la instalación permaneció sin personal y desocupada hasta 2001. Durante este tiempo, los diputados tuvieron que evitar que ocupantes ilegales habitaran la instalación vacía.
                </p>
                <p class="text-justify">
                    A diferencia de la Cárcel Central de Hombres de LS, Twin Towers goza de una reputación más positiva entre los grupos de derechos humanos, aunque no está exenta de fallos. A principios de los 2000, investigaciones federales mostraron un trato preocupante hacia los reclusos, incluyendo perfiles raciales y conducta agresiva. Esto llevó a una intervención federal temporal.
                </p>
                <p class="text-justify">
                    Bajo el mandato del Sheriff Patrick Machado, se ordenó la reapertura total de Twin Towers para aliviar el hacinamiento regional. La administración, bajo la Capitana Isabella Ramirez, implementó numerosos programas para garantizar la seguridad, el bienestar y la rehabilitación de los reclusos.
                </p>
            </div>

            <h3 class="mb-4 text-center fw-bold text-uppercase" style="color: #2c3e50;">Servicios Prestados</h3>
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-title"><i class="fas fa-lock me-2"></i> Detención</div>
                        <p class="small text-muted text-justify">
                            Operando desde la Cárcel del Condado de Los Santos, proporcionamos servicios de detención a las entidades de Justicia Penal del condado. Tanto los detenidos en espera de juicio como las personas condenadas se alojan dentro de esta instalación. 
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-title"><i class="fas fa-gavel me-2"></i> Servicios Judiciales</div>
                        <p class="small text-muted text-justify">
                            Subordinados al Circuito Judicial del área de Los Santos, los diputados del Departamento del Sheriff sirven a la circunscripción a través de órdenes penales, procesos civiles y documentos, transporte de reclusos y seguridad en las cortes. 
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-title"><i class="fas fa-clipboard-list me-2"></i> Parole & Probation</div>
                        <p class="small text-muted text-justify">
                            En colaboración con el SADCR, establecimos la Fuerza de Tarea de Cumplimiento de Libertad Condicional (PETF). Los diputados asignados actúan como agentes de enlace para reducir el riesgo a la seguridad pública y ayudar a los liberados a reintegrarse en la comunidad. 
                        </p>
                    </div>
                </div>
            </div>

            <div class="info-box" style="border-left-color: #d4af37;">
                <h3 class="section-title">Operaciones e Instalaciones</h3>
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <p class="text-justify">
                            La Twin Towers Correctional Facility es la instalación principal para todos los individuos procesados inicialmente dentro del Condado de Los Santos. Con <strong>1.5 millones de pies cuadrados</strong>, es una de las instalaciones más modernas operadas por el LSSD.
                        </p>
                        <p class="text-justify">
                            Iniciada tras el terremoto que dañó los Salones de Justicia, la cárcel funciona tanto como instalación preventiva como prisión estatal debido a los mandatos de reorganización judicial. A pesar de su modernidad, enfrenta desafíos constantes de hacinamiento, clasificándose anteriormente como una de las diez peores cárceles de los Estados Unidos por revistas nacionales.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-secondary border-0 shadow-sm">
                <h5 class="fw-bold"><i class="fas fa-info-circle"></i> Información de Rol (OOC)</h5>
                <p class="small mb-0">
                    Buscamos crear un entorno de rol carcelario inmersivo y realista. Si deseas rolear como recluso, asistente de custodia o interactuar con el sistema de libertad condicional, visita nuestros foros para solicitar acceso al grupo de "Inmate" y ver el mapa de la instalación.
                </p>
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
            <div class="col-md-4 mb-4"><h5 class="text-warning">Ubicaciones</h5><ul class="list-unstyled small"><li>Davis Station (#28)</li><li>Senora Station (#11)</li><li>Twin Towers (#MCJ)</li></ul></div>
            <div class="col-md-4 mb-4"><h5 class="text-warning">Enlaces</h5><ul class="list-unstyled"><li><a href="empleo.php">Carrera</a></li><li><a href="fld.php">Licencias</a></li></ul></div>
        </div>
        <div class="text-center py-3 border-top border-secondary small">&copy; 2025 LSCSD.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>