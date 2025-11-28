<?php
session_start();
// SEGURIDAD: Solo Staff (Deputy, FTO, FLD, HC)
if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], ['HC', 'FTO', 'FLD', 'Deputy'])) {
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Penal - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sheriff-green: #0b3d26; --sheriff-gold: #d4af37; }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; padding-bottom: 100px; }
        
        .navbar-custom { background-color: var(--sheriff-green); border-bottom: 3px solid var(--sheriff-gold); }
        .main-container { padding-top: 30px; }

        /* CATEGORÍAS */
        .category-card { border: none; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); overflow: hidden; background: white; }
        .category-header { 
            background-color: #fff; padding: 15px 20px; font-weight: bold; color: var(--sheriff-green); 
            border-bottom: 2px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; cursor: pointer;
            transition: 0.2s;
        }
        .category-header:hover { background-color: #f8f9fa; }
        
        /* ITEMS DE DELITOS */
        .crime-item { padding: 8px 20px; border-bottom: 1px solid #f9f9f9; display: flex; align-items: center; font-size: 0.9rem; transition: 0.1s; }
        .crime-item:hover { background-color: #f0fcf5; }
        .crime-item:last-child { border-bottom: none; }
        
        .form-check-input { cursor: pointer; margin-right: 12px; border: 2px solid #ccc; width: 1.2em; height: 1.2em; }
        .form-check-input:checked { background-color: var(--sheriff-green); border-color: var(--sheriff-green); }
        
        .crime-label { cursor: pointer; flex-grow: 1; color: #333; margin-bottom: 0; font-weight: 500; }
        .crime-info { font-size: 0.75rem; font-weight: bold; padding: 2px 8px; border-radius: 4px; margin-left: 10px; white-space: nowrap; background: #eee; color: #555; }
        
        /* BADGES TIPO DE DELITO */
        .badge-type { width: 25px; text-align: center; display: inline-block; margin-right: 10px; border-radius: 4px; font-size: 0.7rem; font-weight: 800; padding: 3px 0; }
        .badge-felony { background-color: #dc3545; color: white; } /* F - Rojo */
        .badge-misdemeanor { background-color: #ffc107; color: black; } /* M - Amarillo */
        .badge-infraction { background-color: #6c757d; color: white; } /* I - Gris */

        /* PANEL LATERAL STICKY (DISEÑO CLARO) */
        .sticky-panel { position: sticky; top: 20px; z-index: 99; }
        .total-card { 
            background: white; 
            color: #333; 
            border-radius: 8px; 
            border-top: 5px solid var(--sheriff-gold); 
            box-shadow: 0 5px 25px rgba(0,0,0,0.1); 
        }
        .result-value { font-size: 2.2rem; font-weight: 800; color: var(--sheriff-green); line-height: 1; }
        .result-value-small { font-size: 1.8rem; font-weight: 800; color: #333; line-height: 1; }
        
        .btn-gold { background-color: var(--sheriff-gold); color: #000; font-weight: bold; border: none; width: 100%; padding: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .btn-gold:hover { background-color: #f1c40f; }
        
        /* Inputs del panel derecho */
        .panel-input { background-color: #f8f9fa; border: 1px solid #ddd; color: #333; }
        .panel-input:focus { background-color: #fff; border-color: var(--sheriff-green); box-shadow: none; }

        /* BÚSQUEDA */
        .search-box { position: relative; margin-bottom: 20px; }
        .search-input { padding-left: 40px; border-radius: 50px; border: 1px solid #ddd; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .search-icon { position: absolute; left: 15px; top: 10px; color: #aaa; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="imagenes/lscsd.png" width="40" class="me-3" alt="Logo">
            <span class="fw-bold">LSCSD | Penal Code</span>
        </a>
        <div class="ms-auto"><a href="index.php" class="btn btn-outline-light btn-sm">Volver</a></div>
    </div>
</nav>

<div class="container main-container">
    <div class="row">
        
        <div class="col-lg-8">
            
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput" class="form-control search-input" placeholder="Buscar delito (ej: 207, Robo, Exceso)...">
            </div>

            <div class="category-card">
                <div class="category-header" data-bs-toggle="collapse" data-bs-target="#cat1">
                    <span><i class="fas fa-gavel me-2"></i> TÍTULO I: DELITOS CONTRA EL ORDEN PÚBLICO</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="collapse show" id="cat1">
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(101) Evasión de impuestos" data-multa="15000" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">101. Evasión de impuestos</label><span class="crime-info">$15,000 / 5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(102) Fraude electoral" data-multa="0" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">102. Fraude electoral</label><span class="crime-info">5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(103) Corrupción de cargos públicos" data-multa="0" data-tiempo="168"><span class="badge-type badge-felony">F</span><label class="crime-label">103. Corrupción de cargos públicos</label><span class="crime-info">7D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(104) Negligencia en el deber público" data-multa="0" data-tiempo="144"><span class="badge-type badge-felony">F</span><label class="crime-label">104. Negligencia en el deber público</label><span class="crime-info">6D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(105) Soborno de un funcionario" data-multa="0" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">105. Soborno de un funcionario</label><span class="crime-info">5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(106) Incitación a disturbios" data-multa="0" data-tiempo="48"><span class="badge-type badge-felony">F</span><label class="crime-label">106. Incitación a disturbios</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(107) Reunión ilegal" data-multa="0" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">107. Reunión ilegal</label><span class="crime-info">1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(108) Manipulación de pruebas" data-multa="0" data-tiempo="96"><span class="badge-type badge-felony">F</span><label class="crime-label">108. Manipulación de pruebas</label><span class="crime-info">4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(109) Intimidar testigo/víctima" data-multa="0" data-tiempo="168"><span class="badge-type badge-felony">F</span><label class="crime-label">109. Intimidar a un testigo o víctima</label><span class="crime-info">7D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(110) Desacato al Tribunal" data-multa="20000" data-tiempo="96"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">110. Desacato al Tribunal</label><span class="crime-info">$20,000 / 4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(111) Perjurio" data-multa="0" data-tiempo="72"><span class="badge-type badge-felony">F</span><label class="crime-label">111. Perjurio</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(112) Obstrucción de un deber público" data-multa="0" data-tiempo="4"><span class="badge-type badge-felony">F</span><label class="crime-label">112. Obstrucción de un deber público</label><span class="crime-info">4H</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(113) Obstrucción animal policial" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">113. Obstrucción animal oficial (Grave)</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(114) Fuga de la custodia legal" data-multa="0" data-tiempo="216"><span class="badge-type badge-felony">F</span><label class="crime-label">114. Fuga de la custodia legal</label><span class="crime-info">9D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(115) Evadir a un oficial de paz" data-multa="5000" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">115. Evadir a un oficial de paz</label><span class="crime-info">$5,000 / 5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(116) Resistencia al arresto" data-multa="0" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">116. Resistencia al arresto</label><span class="crime-info">1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(117) Mentir a agentes del gobierno" data-multa="10000" data-tiempo="96"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">117. Mentir a agentes del gobierno</label><span class="crime-info">$10,000 / 4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(118) Uso indebido 911" data-multa="5000" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">118. Uso indebido línea de emergencia</label><span class="crime-info">$5,000 / 1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(119) Suplantación falsa" data-multa="10000" data-tiempo="96"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">119. Suplantación falsa (Oficial)</label><span class="crime-info">$10,000 / 4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(120) Agresión a trabajador del gobierno" data-multa="0" data-tiempo="144"><span class="badge-type badge-felony">F</span><label class="crime-label">120. Agresión a trabajador del gobierno</label><span class="crime-info">6D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(121) Falsificación" data-multa="0" data-tiempo="72"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">121. Falsificación</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(122) Fraude" data-multa="0" data-tiempo="96"><span class="badge-type badge-felony">F</span><label class="crime-label">122. Fraude (>$15k)</label><span class="crime-info">4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(123) Lavado de dinero" data-multa="0" data-tiempo="216"><span class="badge-type badge-felony">F</span><label class="crime-label">123. Lavado de dinero</label><span class="crime-info">9D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(124) Desfigurar moneda" data-multa="0" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">124. Desfigurar moneda EEUU</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(125) Perturbar la paz" data-multa="2500" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">125. Perturbar la paz</label><span class="crime-info">$2,500 / 1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(126) Crimen organizado" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">126. Crimen organizado (RICO)</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(127) Interferencia de señal" data-multa="0" data-tiempo="72"><span class="badge-type badge-felony">F</span><label class="crime-label">127. Interferencia de señal (Jammer)</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(128) Robo de tarjetas" data-multa="0" data-tiempo="72"><span class="badge-type badge-felony">F</span><label class="crime-label">128. Robo de tarjetas (Skimming)</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(129) Rastreo vehicular ilegal" data-multa="0" data-tiempo="72"><span class="badge-type badge-felony">F</span><label class="crime-label">129. Rastreo vehicular ilegal</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(130) Rescatar prisionero" data-multa="0" data-tiempo="216"><span class="badge-type badge-felony">F</span><label class="crime-label">130. Rescatar a un prisionero</label><span class="crime-info">9D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(131) Contrabando en prisión" data-multa="45000" data-tiempo="168"><span class="badge-type badge-felony">F</span><label class="crime-label">131. Contrabando en prisión (Max)</label><span class="crime-info">$45k / 7D</span></div>
                </div>
            </div>

            <div class="category-card">
                <div class="category-header" data-bs-toggle="collapse" data-bs-target="#cat2">
                    <span><i class="fas fa-user-injured me-2"></i> TÍTULO II: DELITOS CONTRA LA PERSONA</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="collapse" id="cat2">
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(201) Asesinato capital" data-multa="0" data-tiempo="480"><span class="badge-type badge-felony">F</span><label class="crime-label">201. Asesinato capital (CK)</label><span class="crime-info">20D+</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(202) Asesinato 1er Grado" data-multa="0" data-tiempo="432"><span class="badge-type badge-felony">F</span><label class="crime-label">202. Asesinato 1er Grado</label><span class="crime-info">18D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(203) Asesinato 2do Grado" data-multa="0" data-tiempo="360"><span class="badge-type badge-felony">F</span><label class="crime-label">203. Asesinato 2do Grado</label><span class="crime-info">15D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(204) Homicidio voluntario" data-multa="0" data-tiempo="240"><span class="badge-type badge-felony">F</span><label class="crime-label">204. Homicidio voluntario</label><span class="crime-info">10D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(205) Homicidio involuntario" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">205. Homicidio involuntario</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(206) Asalto" data-multa="0" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">206. Asalto</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(207) Asalto con arma mortal" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">207. Asalto con arma mortal (Fuego)</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(208) Batería" data-multa="0" data-tiempo="72"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">208. Batería</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(209) Agresión agravada" data-multa="0" data-tiempo="144"><span class="badge-type badge-felony">F</span><label class="crime-label">209. Agresión agravada</label><span class="crime-info">6D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(210) Secuestro" data-multa="0" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">210. Secuestro</label><span class="crime-info">5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(214) Amenazas criminales" data-multa="0" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">214. Amenazas criminales</label><span class="crime-info">1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(215) Robo" data-multa="0" data-tiempo="96"><span class="badge-type badge-felony">F</span><label class="crime-label">215. Robo (Robbery)</label><span class="crime-info">4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(216) Robo a mano armada" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">216. Robo a mano armada</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(220) Acoso" data-multa="0" data-tiempo="72"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">220. Acoso</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(221) Violencia doméstica" data-multa="0" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">221. Violencia doméstica</label><span class="crime-info">2D</span></div>
                </div>
            </div>

            <div class="category-card">
                <div class="category-header" data-bs-toggle="collapse" data-bs-target="#cat3">
                    <span><i class="fas fa-house-damage me-2"></i> TÍTULO III: DELITOS CONTRA LA PROPIEDAD</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="collapse" id="cat3">
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(301) Incendio provocado" data-multa="0" data-tiempo="168"><span class="badge-type badge-felony">F</span><label class="crime-label">301. Incendio provocado</label><span class="crime-info">7D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(302) Robo (Burglary)" data-multa="0" data-tiempo="96"><span class="badge-type badge-felony">F</span><label class="crime-label">302. Robo (Allanamiento)</label><span class="crime-info">4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(303) Invasión de hogar" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">303. Invasión de hogar</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(304) Gran robo" data-multa="0" data-tiempo="48"><span class="badge-type badge-felony">F</span><label class="crime-label">304. Gran robo (>$5,500)</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(305) Hurto menor" data-multa="0" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">305. Hurto menor</label><span class="crime-info">1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(306) Grand Theft Auto" data-multa="0" data-tiempo="144"><span class="badge-type badge-felony">F</span><label class="crime-label">306. Grand Theft Auto (GTA)</label><span class="crime-info">6D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(307) Robo arma de fuego" data-multa="0" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">307. Gran robo de arma de fuego</label><span class="crime-info">5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(308) Herramientas robo" data-multa="0" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">308. Posesión herramientas robo</label><span class="crime-info">1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(309) Bienes robados" data-multa="0" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">309. Recepción bienes robados</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(310) Invasión (Trespassing)" data-multa="0" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">310. Invasión (Trespassing)</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(311) Vandalismo" data-multa="2500" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">311. Vandalismo</label><span class="crime-info">$2,500 / 2D</span></div>
                </div>
            </div>

            <div class="category-card">
                <div class="category-header" data-bs-toggle="collapse" data-bs-target="#cat4">
                    <span><i class="fas fa-car me-2"></i> TÍTULO IV: DELITOS VEHICULARES</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="collapse" id="cat4">
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(401) Sin licencia" data-multa="2500" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">401. Conducir sin licencia</label><span class="crime-info">$2,500 / 1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(402) Licencia suspendida" data-multa="5000" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">402. Licencia suspendida</label><span class="crime-info">$5,000 / 1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(408) Atropello y fuga" data-multa="0" data-tiempo="72"><span class="badge-type badge-felony">F</span><label class="crime-label">408. Atropello y fuga (Lesiones)</label><span class="crime-info">3D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(410) Exceso velocidad" data-multa="8000" data-tiempo="0"><span class="badge-type badge-infraction">I</span><label class="crime-label">410. Exceso velocidad (1-29mph)</label><span class="crime-info">$8,000</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(411) Exceso velocidad+" data-multa="20000" data-tiempo="0"><span class="badge-type badge-infraction">I</span><label class="crime-label">411. Exceso velocidad (30+ mph)</label><span class="crime-info">$20,000</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(419) Conducción imprudente" data-multa="5000" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">419. Conducción imprudente</label><span class="crime-info">$5,000 / 1D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(420) Peligro vehicular" data-multa="10000" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">420. Peligro vehicular</label><span class="crime-info">$10,000 / 5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(430) DUI" data-multa="12000" data-tiempo="24"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">430. Conducción en estado de ebriedad (DUI)</label><span class="crime-info">$12,000 / 1D</span></div>
                </div>
            </div>

            <div class="category-card">
                <div class="category-header" data-bs-toggle="collapse" data-bs-target="#cat7">
                    <span><i class="fas fa-gun me-2"></i> TÍTULO VII: ARMAS DE FUEGO</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="collapse" id="cat7">
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(701) Posesión criminal arma" data-multa="0" data-tiempo="48"><span class="badge-type badge-misdemeanor">M</span><label class="crime-label">701. Posesión criminal de arma (Sin Licencia)</label><span class="crime-info">2D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(702) Arma prohibida" data-multa="0" data-tiempo="144"><span class="badge-type badge-felony">F</span><label class="crime-label">702. Posesión arma prohibida</label><span class="crime-info">6D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(703) Posesión agravada" data-multa="0" data-tiempo="240"><span class="badge-type badge-felony">F</span><label class="crime-label">703. Posesión agravada (Múltiples)</label><span class="crime-info">10D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(706) Blandir arma" data-multa="0" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">706. Blandir un arma mortal</label><span class="crime-info">5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(707) Descarga pública" data-multa="0" data-tiempo="192"><span class="badge-type badge-felony">F</span><label class="crime-label">707. Descarga en público</label><span class="crime-info">8D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(708) Drive-by" data-multa="0" data-tiempo="120"><span class="badge-type badge-felony">F</span><label class="crime-label">708. Descarga desde vehículo (Drive-by)</label><span class="crime-info">5D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(711) Posesión por convicto" data-multa="0" data-tiempo="96"><span class="badge-type badge-felony">F</span><label class="crime-label">711. Posesión por convicto</label><span class="crime-info">4D</span></div>
                    <div class="crime-item"><input class="form-check-input crime-check" type="checkbox" data-name="(712) Munición ilegal" data-multa="0" data-tiempo="96"><span class="badge-type badge-felony">F</span><label class="crime-label">712. Posesión ilegal munición</label><span class="crime-info">4D</span></div>
                </div>
            </div>

        </div>

        <div class="col-lg-4">
            <div class="sticky-panel">
                <div class="total-card p-4">
                    <h4 class="text-center mb-4 text-uppercase" style="letter-spacing:2px; color:#333;">Sentencia Final</h4>
                    
                    <div class="row g-2 mb-3 text-center">
                        <div class="col-6 border-end border-secondary">
                            <small class="text-muted">MULTA ($)</small>
                            <div class="result-value" id="totalMulta">0</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">TIEMPO</small>
                            <div class="result-value-small" id="totalTiempo">0 <small style="font-size:1rem;">días</small></div>
                        </div>
                    </div>

                    <div class="mb-2"><input type="text" id="inputNombre" class="form-control panel-input" placeholder="Nombre del Detenido"></div>
                    <div class="mb-3"><textarea id="listaCargos" class="form-control panel-input" rows="8" readonly style="font-size:0.85rem;"></textarea></div>

                    <button onclick="copiar()" class="btn btn-gold mb-2 shadow"><i class="fas fa-copy me-2"></i> COPIAR INFORME</button>
                    <button onclick="limpiar()" class="btn btn-outline-secondary w-100 btn-sm">Limpiar Todo</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // BUSCADOR
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let val = this.value.toLowerCase();
        document.querySelectorAll('.crime-item').forEach(item => {
            let text = item.innerText.toLowerCase();
            item.style.display = text.includes(val) ? 'flex' : 'none';
        });
    });

    const checkboxes = document.querySelectorAll('.crime-check');
    const displayMulta = document.getElementById('totalMulta');
    const displayTiempo = document.getElementById('totalTiempo');
    const displayLista = document.getElementById('listaCargos');
    const inputNombre = document.getElementById('inputNombre');

    function calcular() {
        let multa = 0;
        let horasTotales = 0;
        let lista = [];

        checkboxes.forEach(chk => {
            if (chk.checked) {
                multa += parseInt(chk.dataset.multa);
                horasTotales += parseInt(chk.dataset.tiempo); // tiempo en horas
                lista.push(chk.dataset.name);
            }
        });

        displayMulta.innerText = '$' + multa.toLocaleString();
        
        // Conversión Horas -> Días
        let dias = Math.floor(horasTotales / 24);
        let horas = horasTotales % 24;
        let tiempoTexto = dias + 'd ' + horas + 'h';
        if(dias == 0) tiempoTexto = horas + 'h';
        
        displayTiempo.innerHTML = tiempoTexto;

        if (lista.length > 0) {
            let texto = "**INFORME DE ARRESTO**\n";
            texto += "--------------------------------\n";
            texto += "**Detenido:** " + (inputNombre.value ? inputNombre.value : "Sujeto Desconocido") + "\n";
            texto += "**Cargos:**\n";
            lista.forEach(c => texto += "- " + c + "\n");
            texto += "--------------------------------\n";
            texto += "**MULTA TOTAL:** $" + multa.toLocaleString() + "\n";
            texto += "**SENTENCIA:** " + tiempoTexto + " (" + horasTotales + " horas totales).";
            displayLista.value = texto;
        } else {
            displayLista.value = "";
        }
    }

    function copiar() {
        if (!displayLista.value) return alert("Selecciona al menos un cargo.");
        displayLista.select();
        document.execCommand("copy");
        let btn = document.querySelector('.btn-gold');
        let original = btn.innerHTML;
        btn.innerHTML = "<i class='fas fa-check'></i> ¡LISTO!";
        setTimeout(() => { btn.innerHTML = original; }, 2000);
    }

    function limpiar() {
        checkboxes.forEach(c => c.checked = false);
        inputNombre.value = "";
        calcular();
        document.getElementById('searchInput').value = '';
        document.querySelectorAll('.crime-item').forEach(i => i.style.display = 'flex');
    }

    checkboxes.forEach(c => c.addEventListener('change', calcular));
    inputNombre.addEventListener('input', calcular);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>