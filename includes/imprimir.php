<?php

function imprimirHoja($sucursal)
{
    if ($sucursal === false || !isset($sucursal['codigo'])) {
        return;
    }
    ?>
    <button class="boton-imprimir" type="button" onclick="imprimirHoja('<?php echo escapar($sucursal['codigo']); ?>')">
        <span class="boton-imprimir__icono" aria-hidden="true">&#9113;</span>
        Imprimir hoja
    </button>
    <?php
}