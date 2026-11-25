<?php

function escapar($valor)
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function obtenerSucursalActual($sucursales)
{
    if (!isset($_GET['sucursal']) || !is_string($_GET['sucursal'])) {
        return false;
    }

    $codigo = trim($_GET['sucursal']);
    if (!preg_match('/^[0-9]{1,2}$/', $codigo)) {
        return false;
    }

    $codigo = str_pad($codigo, 2, '0', STR_PAD_LEFT);
    if (!isset($sucursales[$codigo])) {
        return false;
    }

    return array(
        'codigo' => $codigo,
        'nombre' => $sucursales[$codigo]
    );
}

function generarRecuadroSucursal($sucursal)
{
    $titulo = escapar($sucursal['codigo'] . ' - ' . $sucursal['nombre']);
    ?>
    <article class="etiqueta" aria-label="Etiqueta para sucursal <?php echo $titulo; ?>">
        <header class="etiqueta__encabezado">
            <h2><?php echo $titulo; ?></h2>
            <span class="etiqueta__fecha"> FECHA:</span>
        </header>
        <h3 class="etiqueta__problema">PROBLEMA:</h3>
    </article>
    <?php
}