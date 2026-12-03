<?php

require 'repetitivo/config.php';

//total donado en toda la web y numero de campañas
$total = $pdo->query('SELECT COALESCE(SUM(cantidad), 0) FROM donaciones')->fetchColumn();
$numcampañas = $pdo->query('SELECT COUNT(*) FROM campañas')->fetchColumn();

//campañas que NO han llegado al 50% de su meta (las que mas ayuda necesitan)
//recaudado = suma de las donaciones de cada campaña
$destacadas = $pdo->query(
    'SELECT c.*, COALESCE(SUM(d.cantidad), 0) AS recaudado
        FROM campañas c
        LEFT JOIN donaciones d ON d.campaña_id = c.id
        GROUP BY c.id
     HAVING recaudado < c.meta * 0.5
        ORDER BY c.fecha_creacion DESC
        LIMIT 10'
)->fetchAll();

$titulo = 'Inicio';
include 'repetitivo/header.php';
?>
<section class="portada">
    <h1>pls<span>fundme</span></h1>
    <p>Una plataforma para ayudar a quien más lo necesita. Dona a personas y organizaciones,
        o crea tu propia campaña para que otros puedan ayudarte a ti.</p>
    <div class="portada-botones">
        <a class="boton" href="listado.php?tipo=persona">Donar a personas</a>
        <a class="boton secundario" href="formulario.php">Crear una campaña</a>
    </div>
    <div class="total">
        <div><strong><?= dinero($total) ?></strong><span>recaudados en total</span></div>
        <div><strong><?= (int)$numcampañas ?></strong><span>campañas creadas</span></div>
    </div>
</section>

<section>
    <h2>Campañas que necesitan tu ayuda</h2>
    <p class="subtitulo">Aquí solo aparecen las campañas que aún no han llegado al 50% de su objetivo.</p>

    <?php if (!$destacadas): ?>
        <p class="aviso">Ahora mismo no hay campañas destacadas.</p>
    <?php else: ?>
        <div class="carrusel">
            <button class="flecha" id="flecha-izq" aria-label="Anterior">&#8249;</button>
            <div class="carrusel-pista" id="pista">
                <?php foreach ($destacadas as $c) { tarjeta($c); } ?>
            </div>
            <button class="flecha" id="flecha-der" aria-label="Siguiente">&#8250;</button>
        </div>
    <?php endif; ?>
</section>
<?php include 'repetitivo/footer.php'; ?>
