<?php
require_once __DIR__ . '/config/sucursales.php';
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/includes/generarHoja.php';
require_once __DIR__ . '/includes/imprimir.php';

$sucursal = obtenerSucursalActual($sucursales);
if ($sucursal === false && isset($_GET['sucursal'])) {
    http_response_code(400);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#102744">
    <title>topEtiquetasProblemas | TOP</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <main class="aplicacion">
        <header class="barra-superior">
            <a class="logotipo" href="./" aria-label="TOP Etiquetas">
                <span class="logotipo__simbolo">T</span>
                <span>TOP<span class="logotipo__subtitulo">ETIQUETAS DE SERVICIO</span></span>
            </a>
            <span class="barra-superior__estado"><span></span> Sistema local</span>
        </header>

        <section class="introduccion">
            <div class="introduccion__texto">
                <p class="sobrelinea">GESTIÓN DE EQUIPOS</p>
                <h1>Una etiqueta clara.<br><span>Cada reparación, en orden.</span></h1>
                <p class="introduccion__detalle">Imprimí, completá a mano y adjuntá al equipo que enviás a reparar.</p>
            </div>
            <?php if ($sucursal !== false) { ?>
                <div class="sucursal-activa">
                    <span class="sucursal-activa__etiqueta">SUCURSAL DETECTADA</span>
                    <strong><?php echo escapar($sucursal['codigo'] . ' — ' . $sucursal['nombre']); ?></strong>
                </div>
            <?php } ?>
        </section>

        <?php if ($sucursal === false) { ?>
            <section class="aviso-sucursal" role="status">
                <span class="aviso-sucursal__icono" aria-hidden="true">!</span>
                <div>
                    <h2>No se pudo detectar la sucursal</h2>
                    <p>Ingresá al sistema con el código en la dirección. Por ejemplo: <code>index.php?sucursal=24</code>.</p>
                </div>
            </section>
        <?php } else { ?>
            <section class="zona-trabajo">
                <div class="panel-impresion">
                    <div class="panel-impresion__texto">
                        <span class="panel-impresion__paso">LISTA PARA IMPRIMIR</span>
                        <h2>Vista previa de la hoja</h2>
                        <p>8 etiquetas · A4 · Cortá por las líneas punteadas</p>
                    </div>
                    <?php imprimirHoja($sucursal); ?>
                </div>

                <div class="vista-previa">
                    <?php generarHoja($sucursal); ?>
                </div>
                <p class="nota-impresion">Para un tamaño correcto, imprimí en papel A4 con escala del 100 % y sin ajustar a página.</p>
            </section>
        <?php } ?>

        <footer class="pie">
            <span>TOP <span class="pie__separador">/</span> Etiquetas de servicio</span>
            <span>Fecha y problema se completan a mano</span>
        </footer>
    </main>
    <script src="assets/js/app.js"></script>
</body>
</html>