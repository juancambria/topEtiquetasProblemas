# Equipment Issue Labels

A lightweight PHP application that generates printable A4 sheets of labels for reporting equipment issues.

## Overview

The application creates a print-ready sheet containing eight identical labels for a selected branch. Each label identifies the branch and leaves space for the date and a handwritten description of the problem.

## Features

- Generate eight labels on a single A4 page.
- Display the branch code and branch name from a configurable catalog.
- Leave date and problem-description fields blank for handwriting.
- Include dotted cutting guides and scissor indicators.
- Validate the requested branch code before generating the sheet.
- Use the browser's print dialog without requiring a database.

## Technology

- PHP
- HTML
- CSS
- JavaScript
- SVG

## Requirements

- PHP 5.6 or newer.
- A modern web browser with print support.

## Run locally

From the project directory, start PHP's built-in web server:

```bash
php -S localhost:8000
```

Open the following URL, replacing the example branch code with a code configured in `config/sucursales.php`:

```
http://localhost:8000/index.php?sucursal=24
```

## Printing

1. Select **Print** in the application.
2. Choose A4 paper.
3. Use 100% scale / actual size.
4. Disable browser options that resize the page to fit.

The browser controls the print dialog and the selected local printer.

## Project structure

- `config/sucursales.php` — branch code and name catalog.
- `includes/funciones.php` — validation and label content.
- `includes/generarHoja.php` — A4 sheet and eight-label layout.
- `includes/imprimir.php` — print output.
- `assets/` — styles, scripts, and visual assets.

## Notes

This application does not connect to a database. The branch catalog is maintained in the configuration file.
