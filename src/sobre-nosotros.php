<?php
//sobre-nosotros.php : pagina informativa (publica)
require 'repetitivo/config.php';
$titulo = 'Sobre nosotros';
include 'repetitivo/header.php';
?>
<h1>Sobre nosotros</h1>

<section class="caja">
    <h2>¿Qué es pls<strong>fundme</strong>?</h2>
    <p>pls<strong>fundme</strong> es una plataforma de donaciones en la que cualquier persona puede ayudar a otras
        o crear una campaña para recibir ayuda. Nuestro objetivo es que el dinero llegue a quien
        realmente lo necesita.</p>
</section>

<section class="caja">
    <h2>¿Cómo se verifican las campañas?</h2>
    <ol>
        <li>El usuario se registra y crea su campaña con una descripción de su situación.</li>
        <li>Nuestro equipo revisa la información y pide documentación que la acredite.</li>
        <li>Si la información es correcta, la campaña queda publicada y ya puede recibir donaciones.</li>
        <li>Si detectamos un fraude, la campaña se elimina.</li>
    </ol>
</section>

<section class="caja">
    <h2>Contacto</h2>
    <p><a target="_blank" href="https://www.linkedin.com/in/anas-im/">Linkedin</a> · <a target="_blank" href="https://github.com/AnasInMa">GitHub</a> · <a target="_blank" href="mailto:inanimarouf@gmail.com">inanimarouf@gmail.com</a></p>
</section>
<?php include 'repetitivo/footer.php'; ?>
