# topEtiquetasProblemas

Aplicación local TOP, sin base de datos, para imprimir etiquetas de recepción de equipos con problemas.

## Requisitos

- PHP 5.6 o superior.
- Navegador con soporte de impresión.

## Uso local

Desde la carpeta del proyecto, iniciá el servidor integrado de PHP:

```sh
php -S localhost:8000
```

Abrí `http://localhost:8000/index.php?sucursal=24`, cambiando el código por el de la sucursal correspondiente. La aplicación detecta la sucursal desde el parámetro `sucursal`; no hay selector ni conexión a base de datos.

## Impresión

El botón **Imprimir hoja** abre el diálogo de impresión del navegador. Se muestra una hoja A4 con ocho etiquetas en dos columnas y cuatro filas, con guías punteadas para recortar. Cada etiqueta muestra la sucursal y la fecha en la parte superior, el título **PROBLEMA:** centrado debajo y espacio libre para escribir el problema a mano. Elegí papel **A4**, escala **100 % / tamaño real** y desactivá **Ajustar a página** para conservar el tamaño. El navegador usa la impresora predeterminada del equipo y administra su propio diálogo; una página PHP no puede seleccionar una impresora local directamente.

Los campos de fecha y problema quedan en blanco para completarlos a mano. Si no se recibe una sucursal válida, se muestra un aviso en lugar de imprimir etiquetas con datos incorrectos.

## Sucursales configuradas

`01` Sabattini, `02` Belgrano, `05` Merlo, `06` Mina Clavero, `08` Laboulaye Sur, `09` Laboulaye Centro, `10` Carlota, `11` Huinca Renancó, `12` Abasto, `15` Cura Brochero, `18` Roca, `19` San Martin, `20` Cabrera, `21` Villa Maria, `23` Bell Ville, `24` Mina Clavero II y `25` Banda Norte.

La lista se mantiene en `config/sucursales.php`.