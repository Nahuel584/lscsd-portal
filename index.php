<?php
session_start();
// Verificar sesión para mostrar menú correcto
$logueado = isset($_SESSION['user_id']);
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';

// Recuperamos el rol si existe, para usarlo en el menú
$rol_actual = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Los Santos County Sheriff's Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sheriff-green: #0b3d26; --sheriff-gold: #d4af37; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
        
        /* NAVBAR */
        .navbar-custom { background-color: var(--sheriff-green); border-bottom: 3px solid var(--sheriff-gold); padding: 12px 0; }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; text-transform: uppercase; margin: 0 10px; transition: 0.3s; letter-spacing: 0.5px; }
        .nav-link:hover { color: var(--sheriff-gold) !important; }
        .navbar-toggler { border-color: var(--sheriff-gold); }
        
        /* BOTONES DE SESIÓN */
        .btn-auth { border: 1px solid var(--sheriff-gold); color: var(--sheriff-gold); padding: 5px 20px; border-radius: 4px; text-transform: uppercase; font-size: 0.85rem; font-weight: bold; }
        .btn-auth:hover { background-color: var(--sheriff-gold); color: #0b3d26; }
        .btn-user { background-color: var(--sheriff-gold); color: #0b3d26; border: none; padding: 5px 20px; border-radius: 4px; font-weight: bold; text-transform: uppercase; }
        
        /* CARRUSEL */
        .carousel-item { height: 80vh; background-color: #000; }
        .carousel-item img { height: 100%; object-fit: cover; opacity: 0.75; }
        .carousel-caption { bottom: 20%; text-shadow: 3px 3px 6px rgba(0,0,0,0.9); }
        .carousel-caption h1 { font-size: 4rem; font-weight: 800; letter-spacing: 2px; border-bottom: 3px solid var(--sheriff-gold); display: inline-block; padding-bottom: 10px; }
        
        /* TEXTO Y SECCIONES */
        .section-title { color: var(--sheriff-green); border-left: 6px solid var(--sheriff-gold); padding-left: 20px; font-weight: 800; text-transform: uppercase; margin-bottom: 30px; letter-spacing: 1px; }
        .text-justify { text-align: justify; line-height: 1.8; color: #444; }
        h3.sub-title { color: var(--sheriff-green); font-weight: bold; margin-top: 40px; margin-bottom: 15px; font-size: 1.4rem; }
        
        /* TARJETAS (LOGOS Y DIVISIONES) */
        .card-custom { border: none; background: white; height: 100%; transition: transform 0.3s, box-shadow 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; }
        .card-custom:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); cursor: pointer; }
        .station-card { border-top: 5px solid var(--sheriff-gold); }
        .division-card { border-bottom: 5px solid var(--sheriff-green); }
        
        /* CONTENEDOR DE IMAGEN (Para que no se corten) */
        .img-container {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        .card-img-logo {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain; /* ESTO EVITA QUE SE CORTEN */
            filter: drop-shadow(0 5px 5px rgba(0,0,0,0.1));
        }

        a.clean-link { text-decoration: none; color: inherit; }

        /* FOOTER */
        footer { background-color: #111; color: #bbb; padding-top: 70px; margin-top: 0; border-top: 5px solid var(--sheriff-gold); }
        footer a { color: #bbb; text-decoration: none; transition: 0.2s; }
        footer a:hover { color: var(--sheriff-gold); }

        /* ESTILOS DEL DROPDOWN (MENÚ DESPLEGABLE) */
        .dropdown-menu-custom { 
            background-color: var(--sheriff-green); 
            border: 1px solid var(--sheriff-gold); 
            padding: 0;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
        }
        .dropdown-item-custom { 
            color: rgba(255,255,255,0.9); 
            padding: 10px 20px; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            font-weight: 500;
        }
        .dropdown-item-custom:hover { 
            background-color: var(--sheriff-gold); 
            color: #0b3d26; 
        }
        .dropdown-item-custom:last-child { border-bottom: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-white" href="index.php">
                <img src="imagenes/lscsd.png" width="50" class="me-3" alt="Logo LSCSD">
                <div class="d-flex flex-column">
                    <span style="font-weight: 900; line-height: 1; letter-spacing: 1px;">LOS SANTOS COUNTY</span>
                    <span style="font-size: 0.85rem; color: var(--sheriff-gold); letter-spacing: 2px;">SHERIFF'S DEPARTMENT</span>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#estaciones">Estaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="#trabajo">Divisiones</a></li>
                    
                    <li class="nav-item">
                        <a class="nav-link text-danger fw-bold" href="crear_denuncia.php">Denuncias</a>
                    </li>
                    
                    <?php if($logueado): ?>
                        
                        <li class="nav-item"><a class="nav-link" href="fld.php">Trámites</a></li>
                        <li class="nav-item"><a class="nav-link" href="empleo.php">Carrera</a></li>
                        
                        <li class="nav-item ms-lg-3">
                            <a href="dashboard.php" class="btn btn-user shadow-sm">
                                <i class="fas fa-user-circle me-2"></i> <?php echo $username; ?>
                            </a>
                        </li>

                        <?php 
                        $es_staff = in_array($rol_actual, ['HC', 'FTO', 'FLD', 'Deputy']);
                        if($es_staff): 
                        ?>
                            <li class="nav-item dropdown ms-2">
                                <a class="nav-link dropdown-toggle fw-bold text-warning border border-warning rounded px-3" href="#" id="staffDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-shield-alt me-1"></i> GESTIÓN
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom" aria-labelledby="staffDropdown">
                                    
                                    <li><a class="dropdown-item dropdown-item-custom" href="ver_denuncias.php"><i class="fas fa-database me-2"></i> MDT Denuncias</a></li>
                                    <li><a class="dropdown-item dropdown-item-custom" href="calculadora.php"><i class="fas fa-calculator me-2"></i> Calculadora Penal</a></li>
                                    <li><a class="dropdown-item dropdown-item-custom" href="recursos.php"><i class="fas fa-book me-2"></i> Recursos Rápidos</a></li>

                                    <?php if(in_array($rol_actual, ['HC', 'FTO'])): ?>
                                    <li><a class="dropdown-item dropdown-item-custom" href="ver_postulaciones.php"><i class="fas fa-briefcase me-2"></i> Reclutamiento</a></li>
                                    <?php endif; ?>

                                    <?php if(in_array($rol_actual, ['HC', 'FLD'])): ?>
                                    <li><a class="dropdown-item dropdown-item-custom" href="ver_licencias.php"><i class="fas fa-id-card me-2"></i> Licencias</a></li>
                                    <?php endif; ?>

                                    <?php if($rol_actual == 'HC'): ?>
                                    <li><hr class="dropdown-divider bg-secondary m-0"></li>
                                    <li><a class="dropdown-item dropdown-item-custom text-warning fw-bold" href="admin.php"><i class="fas fa-user-shield me-2"></i> ADMINISTRACIÓN</a></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                    <?php else: ?>
                        <li class="nav-item ms-lg-3">
                            <a href="login.php" class="btn btn-auth">
                                <i class="fas fa-sign-in-alt me-2"></i> Ingresar / Registro
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active"><img src="imagenes/image1.png" class="d-block w-100"><div class="carousel-caption d-none d-md-block"><h1>A TRADITION OF SERVICE</h1><p class="lead">Protegiendo el Condado de Los Santos desde 1850.</p></div></div>
            <div class="carousel-item"><img src="imagenes/image2.png" class="d-block w-100"></div>
            <div class="carousel-item"><img src="imagenes/image3.png" class="d-block w-100"></div>
            <div class="carousel-item"><img src="imagenes/image4.png" class="d-block w-100"></div>
            <div class="carousel-item"><img src="imagenes/image5.png" class="d-block w-100"></div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    </div>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="section-title">Sobre el LSSD</h2>
                    
                    <p class="text-justify lead mb-4">
                        El <strong>Departamento del Sheriff del Condado de Los Santos (LSSD)</strong> es la fuerza policial que sirve al Condado de Los Santos, San Andreas. Es el departamento de sheriff más grande de los Estados Unidos y la cuarta agencia policial local más grande del país. El LSSD cuenta con miles de empleados, diputados juramentados y personal profesional dedicado.
                    </p>
                    <p class="text-justify">
                        Las tres responsabilidades principales del departamento son proporcionar servicios de policía municipal dentro del Condado de Los Santos, seguridad en los tribunales para la Corte Superior del Condado de Los Santos, y servicios de alojamiento y transporte de reclusos dentro del sistema carcelario del condado. El LSSD brinda servicios de policía municipal a las comunidades no incorporadas y a 42 de las 88 ciudades dentro del Condado de Los Santos.
                    </p>

                    <h3 class="sub-title">Historia</h3>
                    <p class="text-justify">
                        El Departamento del Sheriff del Condado de Los Santos se estableció en 1850 poco después de la Guerra México-Americana. A principios del siglo XX, se convirtió oficialmente en una institución real de individuos permanentes. En 1947, se contrató a la primera mujer Deputy Sheriff de la nación.
                        Tras la caída del ex Sheriff Peter "Pico" Collins en 2017 debido a corrupción y escándalos de pandillas de diputados, y un breve mandato federal, Patrick Machado ganó el puesto como Sheriff del Condado de Los Santos en una elección especial, restaurando el honor de la agencia.
                    </p>

                    <h3 class="sub-title">Conducta Indebida (Misconduct)</h3>
                    <p class="text-justify">
                        A lo largo de la existencia de la Estación del Sheriff de Davis, brotaron una multitud de controversias bajo mandatos anteriores. Una variedad de escándalos de brutalidad y pandillas de diputados empañaron el nombre de la estación. Como resultado de los disturbios del 30 de julio de 2022, denuncias internas señalaron problemas de corrupción institucional que el departamento actual trabaja activamente por erradicar con transparencia total.
                    </p>

                    <h3 class="sub-title">Aplicación de la Ley por Contrato</h3>
                    <p class="text-justify">
                        El LSSD ha celebrado contratos con numerosas ciudades para servir como su agencia de aplicación de la ley. El <strong>Departamento de Policía de Davis</strong> sirvió a la ciudad hasta 1998, cuando fue disuelto debido a las altas tasas de criminalidad. Desde el año 2000, el LSSD provee servicios policiales de primer nivel a la ciudad. Asimismo, la <strong>Estación de Paleto Bay</strong> ha servido desde 1958 a una vasta área geográfica del norte del condado, incluyendo Sandy Shores y Grapeseed.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="estaciones" class="py-5" style="background-color: #f2f4f6;">
        <div class="container">
            <h2 class="section-title text-center border-0 mb-5">Nuestras Estaciones</h2>
            <div class="row g-4 justify-content-center">
                
                <div class="col-md-4">
                    <a href="station_davis.php" class="clean-link">
                        <div class="card card-custom station-card">
                            <div class="img-container">
                                <img src="imagenes/davis.png" class="card-img-logo" alt="Davis Logo">
                            </div>
                            <div class="card-body text-center p-4">
                                <h4 class="fw-bold">Davis Sheriff's Station</h4>
                                <h6 class="text-warning fw-bold">Estación #28</h6>
                                <p class="small text-muted mt-3">Patrullaje urbano de alta densidad y supresión de pandillas.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="station_senora.php" class="clean-link">
                        <div class="card card-custom station-card">
                            <div class="img-container">
                                <img src="imagenes/senora.png" class="card-img-logo" alt="Senora Logo">
                            </div>
                            <div class="card-body text-center p-4">
                                <h4 class="fw-bold">Senora Sheriff's Station</h4>
                                <h6 class="text-warning fw-bold">Estación #11</h6>
                                <p class="small text-muted mt-3">Jurisdicción rural, autopistas y búsqueda y rescate (SAR).</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="station_ttcf.php" class="clean-link">
                        <div class="card card-custom station-card">
                            <div class="img-container">
                                <img src="https://placehold.co/150x150/333/fff?text=TTCF" class="card-img-logo" alt="TTCF Logo">
                            </div>
                            <div class="card-body text-center p-4">
                                <h4 class="fw-bold">Twin Towers Facility</h4>
                                <h6 class="text-warning fw-bold">Custody Division</h6>
                                <p class="small text-muted mt-3">Centro correccional principal, servicios judiciales y transporte.</p>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section id="trabajo" class="py-5">
        <div class="container">
            <h2 class="section-title mb-4">Divisiones Especializadas</h2>
            <div class="row g-4">
                
                <div class="col-md-4">
                    <a href="div_seb.php" class="clean-link">
                        <div class="card card-custom division-card">
                            <div class="img-container">
                                <img src="imagenes/seb.png" class="card-img-logo" alt="SEB Logo">
                            </div>
                            <div class="card-body">
                                <h5 class="fw-bold text-success">Special Enforcement (SEB)</h5>
                                <p class="small text-muted">Unidad de armas y tácticas especiales (SWAT) y rescate aéreo (ESD) para situaciones de alto riesgo.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="div_oss.php" class="clean-link">
                        <div class="card card-custom division-card">
                            <div class="img-container">
                                <img src="imagenes/oss.png" class="card-img-logo" alt="OSS Logo">
                            </div>
                            <div class="card-body">
                                <h5 class="fw-bold text-success">Operation Safe Streets (OSS)</h5>
                                <p class="small text-muted">Bureau de inteligencia y supresión de pandillas. Investigaciones proactivas contra el crimen organizado.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="div_mcb.php" class="clean-link">
                        <div class="card card-custom division-card">
                            <div class="img-container">
                                <img src="imagenes/mcj.png" class="card-img-logo" alt="MCB Logo">
                            </div>
                            <div class="card-body">
                                <h5 class="fw-bold text-success">Major Crimes Bureau (MCB)</h5>
                                <p class="small text-muted">Detectives de élite encargados de homicidios, robos a gran escala y crimen organizado complejo.</p>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="imagenes/lscsd.png" width="40" class="me-2" alt="Logo">
                        <h5 class="mb-0 text-white">LSCSD</h5>
                    </div>
                    <div class="mt-3">
                        <a href="https://discord.gg/lscsd" target="_blank" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-discord"></i> Discord</a>
                        <a href="https://lscsd.gtaw.es/index.php" target="_blank" class="btn btn-outline-light btn-sm"><i class="fas fa-comments"></i> Foro Oficial</a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="text-warning">Ubicaciones</h5>
                    <ul class="list-unstyled small">
                        <li>Davis Station (#28) - Innocence Blvd</li>
                        <li>Senora Station (#11) - Route 68</li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="text-warning">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="empleo.php"><i class="fas fa-angle-right"></i> Carrera (Reclutamiento)</a></li>
                        <li><a href="fld.php"><i class="fas fa-angle-right"></i> Licencias (FLD)</a></li>
                        <li><a href="crear_denuncia.php"><i class="fas fa-angle-right"></i> Denuncias</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center py-3 border-top border-secondary small">
                &copy; 2025 Los Santos County Sheriff's Department.
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>