<?php

function generarHoja($sucursal)
{
    ?>
    <section class="hoja" aria-label="Hoja A4 con ocho etiquetas para recortar">
        <div class="hoja__etiquetas">
            <?php for ($i = 0; $i < 8; $i++) { ?>
                <?php generarRecuadroSucursal($sucursal); ?>
            <?php } ?>
        </div>
        <img class="hoja__tijera hoja__tijera--vertical" src="assets/img/tijeras.svg" alt="" aria-hidden="true">
        <img class="hoja__tijera hoja__tijera--horizontal-primera" src="assets/img/tijeras.svg" alt="" aria-hidden="true">
        <img class="hoja__tijera hoja__tijera--horizontal-segunda" src="assets/img/tijeras.svg" alt="" aria-hidden="true">
        <img class="hoja__tijera hoja__tijera--horizontal-tercera" src="assets/img/tijeras.svg" alt="" aria-hidden="true">
    </section>
    <?php
}