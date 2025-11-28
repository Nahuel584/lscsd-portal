<?php
session_start();
// SEGURIDAD: Solo Staff (Deputy+)
if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], ['HC', 'FTO', 'FLD', 'Deputy'])) {
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recursos Rápidos - LSCSD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sheriff-green: #0b3d26; --sheriff-gold: #d4af37; }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; font-size: 0.85rem; }
        
        .navbar-custom { background-color: var(--sheriff-green); border-bottom: 3px solid var(--sheriff-gold); padding: 5px 0; }
        
        /* TARJETAS COMPACTAS */
        .ref-card { border: none; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); background: white; overflow: hidden; margin-bottom: 15px; }
        .ref-header { background: #1e2124; color: white; padding: 8px 15px; font-weight: bold; text-transform: uppercase; border-bottom: 2px solid var(--sheriff-gold); font-size: 0.85rem; display: flex; justify-content: space-between; align-items: center; }
        
        /* TABLAS */
        .code-table { width: 100%; margin-bottom: 0; }
        .code-table tr { border-bottom: 1px solid #f0f0f0; }
        .code-table tr:last-child { border-bottom: none; }
        .code-table td { padding: 4px 10px; vertical-align: middle; }
        .code-key { font-weight: 800; color: var(--sheriff-green); width: 1%; white-space: nowrap; padding-right: 15px; font-family: monospace; font-size: 0.9rem; }
        .code-desc { color: #444; line-height: 1.2; }
        
        /* MIRANDA CORREGIDO */
        .miranda-card { 
            background: #fff3cd; 
            border-left: 4px solid #ffc107; 
            padding: 15px; 
            margin-bottom: 15px; 
            border-radius: 4px; 
            position: relative; 
            box-shadow: 0 1px 2px rgba(0,0,0,0.05); 
        }
        .miranda-text { 
            font-family: 'Courier New', monospace; 
            font-weight: bold; 
            font-size: 0.9rem; 
            color: #333; 
            margin: 0; 
            white-space: normal; 
            padding-right: 90px; 
            line-height: 1.4;
            cursor: pointer;
        }
        
        .btn-copy-abs { 
            position: absolute; 
            top: 50%; 
            right: 15px; 
            transform: translateY(-50%); 
            background: var(--sheriff-gold); 
            border: none; 
            font-weight: bold; 
            padding: 5px 15px; 
            border-radius: 20px; 
            font-size: 0.75rem; 
            cursor: pointer; 
            transition: 0.2s; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn-copy-abs:hover { background: #f1c40f; }

        /* BUSCADOR */
        .search-input { padding: 8px 15px 8px 35px; border-radius: 4px; border: 1px solid #ccc; font-size: 0.9rem; height: 35px; }
        .search-input:focus { border-color: var(--sheriff-green); box-shadow: none; }
        .search-icon { position: absolute; left: 12px; top: 10px; color: #999; font-size: 0.9rem; }

        /* EXTRAS */
        .bg-danger-soft { background-color: #fff5f5; }
        .text-danger-dark { color: #a50e0e; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom navbar-dark mb-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="imagenes/lscsd.png" width="25" class="me-2">
            <span class="fw-bold">LSCSD | Cheat Sheet</span>
        </a>
        <div class="ms-auto"><a href="index.php" class="btn btn-outline-light btn-sm py-0" style="font-size: 0.8rem;">Salir</a></div>
    </div>
</nav>

<div class="container-fluid px-4 pb-4">
    
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="miranda-card" onclick="copiarMiranda()" title="Click para copiar">
                <p class="miranda-text" id="mirandaTexto">"Tienes el derecho a permanecer en silencio. Cualquier cosa que digas puede ser utilizada en tu contra en un tribunal de justicia. Tienes el derecho a la presencia de un abogado durante cualquier interrogatorio. Si no puedes permitirte un abogado, se te asignará uno. ¿Entiendes?"</p>
                <button class="btn-copy-abs" id="btnCopy"><i class="fas fa-copy"></i> COPIAR</button>
            </div>
        </div>
        <div class="col-lg-4 position-relative">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="buscador" class="form-control search-input" placeholder="Filtrar códigos (Ej: 'robo', '10-20')...">
        </div>
    </div>

    <div class="row g-3">
        
        <div class="col-lg-4">
            <div class="ref-card">
                <div class="ref-header"><span>Códigos 10 (Radio)</span></div>
                <table class="code-table table-hover">
                    <tbody class="searchable">
                        <tr><td class="code-key">10-04</td><td class="code-desc">Entendido / Afirmativo.</td></tr>
                        <tr><td class="code-key">10-15</td><td class="code-desc">Sospechoso en custodia (Arrestado).</td></tr>
                        <tr><td class="code-key">10-20</td><td class="code-desc">Ubicación actual.</td></tr>
                        <tr><td class="code-key">10-22</td><td class="code-desc">Cancelar / Ignorar última.</td></tr>
                        <tr><td class="code-key">10-31</td><td class="code-desc">Frecuencia TAC (Canal privado).</td></tr>
                        <tr><td class="code-key text-danger">10-33</td><td class="code-desc fw-bold text-danger">EMERGENCIA (Silencio de radio).</td></tr>
                        <tr><td class="code-key">10-34</td><td class="code-desc">Despejar frecuencia (Informe crimen).</td></tr>
                        <tr><td class="code-key">10-97</td><td class="code-desc">En escena / Llegué.</td></tr>
                        <tr><td class="code-key">10-98</td><td class="code-desc">Disponible / Terminado.</td></tr>
                        <tr><td class="code-key text-danger">10-99</td><td class="code-desc fw-bold text-danger">OFICIAL HERIDO / EN PELIGRO.</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="ref-card">
                <div class="ref-header"><span>Códigos de Estado</span></div>
                <table class="code-table table-hover">
                    <tbody class="searchable">
                        <tr><td class="code-key">CÓDIGO 0</td><td class="code-desc text-danger fw-bold">OFICIAL ABATIDO (Todos acudir).</td></tr>
                        <tr><td class="code-key">CÓDIGO 3</td><td class="code-desc">Emergencia (Luces y Sirenas).</td></tr>
                        <tr><td class="code-key">CÓDIGO 4</td><td class="code-desc">Situación controlada / No se requieren más unidades.</td></tr>
                        <tr><td class="code-key">CÓDIGO 5</td><td class="code-desc">Vigilancia (Alejarse de la zona).</td></tr>
                        <tr><td class="code-key">CÓDIGO 6</td><td class="code-desc">Investigando / Ocupado en zona.</td></tr>
                        <tr><td class="code-key">CÓDIGO 7</td><td class="code-desc">Fuera de Servicio (Descanso/Mecánico).</td></tr>
                        <tr><td class="code-key">CÓDIGO 9</td><td class="code-desc">Coordinación de Arresto (Cerco).</td></tr>
                        <tr><td class="code-key">CÓDIGO 14</td><td class="code-desc">Retomar asignaciones (Normalidad).</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ref-card">
                <div class="ref-header bg-danger"><span>Códigos Penales Rápidos</span></div>
                <table class="code-table table-hover">
                    <tbody class="searchable">
                        <tr><td class="code-key text-danger-dark">187</td><td class="code-desc">Homicidio.</td></tr>
                        <tr><td class="code-key text-danger-dark">207</td><td class="code-desc">Secuestro.</td></tr>
                        <tr><td class="code-key text-danger-dark">211</td><td class="code-desc">Robo (General).</td></tr>
                        <tr><td class="code-key text-danger-dark">215</td><td class="code-desc">Carjacking (Robo de auto con persona).</td></tr>
                        <tr><td class="code-key text-danger-dark">245</td><td class="code-desc">Asalto con Arma Mortal (ADW).</td></tr>
                        <tr><td class="code-key text-danger-dark">415</td><td class="code-desc">Disturbios / Pelea.</td></tr>
                        <tr><td class="code-key text-danger-dark">417</td><td class="code-desc">Persona Armada.</td></tr>
                        <tr><td class="code-key text-danger-dark">459</td><td class="code-desc">Allanamiento (Burglary).</td></tr>
                        <tr><td class="code-key text-danger-dark">480</td><td class="code-desc">Atropello y Fuga (Hit and Run).</td></tr>
                        <tr><td class="code-key text-danger-dark">503</td><td class="code-desc">Robo de Vehículo (Hurto).</td></tr>
                        <tr><td class="code-key text-danger-dark">998</td><td class="code-desc fw-bold bg-danger-soft">OFICIAL INVOLUCRADO EN TIROTEO.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ref-card">
                <div class="ref-header"><span>Identificativos (Callsigns)</span></div>
                <table class="code-table table-striped table-hover">
                    <tbody class="searchable">
                        <tr><td class="code-key">LINCOLN</td><td class="code-desc">Teniente (Liderazgo).</td></tr>
                        <tr><td class="code-key">SAM</td><td class="code-desc">Sargento (Supervisor).</td></tr>
                        <tr><td class="code-key">ADAM</td><td class="code-desc">Patrulla Doble (2 Oficiales).</td></tr>
                        <tr><td class="code-key">BOY/ED</td><td class="code-desc">Patrulla Básica (Solo/Doble).</td></tr>
                        <tr><td class="code-key">DAVID</td><td class="code-desc">Detective / Unidad Investigativa.</td></tr>
                        <tr><td class="code-key">FRANK</td><td class="code-desc">Intervención / Felonía.</td></tr>
                        <tr><td class="code-key">TOM</td><td class="code-desc">Tráfico (Traffic Enforcement).</td></tr>
                        <tr><td class="code-key">AIR</td><td class="code-desc">Soporte Aéreo.</td></tr>
                        <tr><td class="code-key">WILLIAM</td><td class="code-desc">SEB (SWAT).</td></tr>
                        <tr><td class="code-key">K9</td><td class="code-desc">Unidad Canina.</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="ref-card">
                <div class="ref-header"><span>Jerga Policial</span></div>
                <table class="code-table table-hover">
                    <tbody class="searchable">
                        <tr><td class="code-key text-dark">UNCOOP</td><td class="code-desc">Sujeto no cooperativo.</td></tr>
                        <tr><td class="code-key text-dark">HOOK</td><td class="code-desc">Grúa / Remolque.</td></tr>
                        <tr><td class="code-key text-dark">923</td><td class="code-desc">Disparos oídos (sin visual).</td></tr>
                        <tr><td class="code-key text-dark">GSW</td><td class="code-desc">Herida de bala (Gunshot Wound).</td></tr>
                        <tr><td class="code-key text-dark">GOA</td><td class="code-desc">Se fue al llegar (Gone on Arrival).</td></tr>
                        <tr><td class="code-key text-dark">UTL</td><td class="code-desc">Imposible localizar (Unable to Locate).</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    // COPIAR MIRANDA
    function copiarMiranda() {
        var texto = document.getElementById("mirandaTexto").innerText;
        navigator.clipboard.writeText(texto).then(function() {
            let btn = document.getElementById('btnCopy');
            btn.innerHTML = '<i class="fas fa-check"></i> COPIADO';
            btn.style.background = '#198754';
            btn.style.color = 'white';
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-copy"></i> COPIAR';
                btn.style.background = '';
                btn.style.color = '';
            }, 2000);
        });
    }

    // BUSCADOR GLOBAL
    document.getElementById('buscador').addEventListener('keyup', function() {
        let filtro = this.value.toLowerCase();
        document.querySelectorAll('.searchable tr').forEach(fila => {
            let texto = fila.innerText.toLowerCase();
            if (texto.includes(filtro)) {
                fila.style.display = '';
                // Resaltar si coincide
                fila.style.backgroundColor = (filtro.length > 1) ? '#fff3cd' : '';
            } else {
                fila.style.display = 'none';
                fila.style.backgroundColor = '';
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>