<?php
// Página de descargas de asistencias para el usuario.
// Incluye un botón para generar o descargar el reporte en PDF.
require_once __DIR__ . '/../headeriu.php';
?>
<main>
    <div class="head-title">
        <div class="left">
            <h1>Descargar Asistencias</h1>
        </div>
    </div>
    <div class="table-data">
        <div class="order">
            <a href="../functions/pdf.php">
                <button class="seleccionar-archivo">Descargar</button>
            </a>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../user/footer.php'; ?>
