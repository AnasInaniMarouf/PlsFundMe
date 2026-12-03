<?php
/* Fichero que inicia la sesion, conecta con la BD y
 * define unas funciones pequenas que se usan en varias paginas
*/

//1) SESION: permite recordar al usuario que ha iniciado sesion
session_start();

//2) CONEXION A LA BASE DE DATOS (PDO)
//Los datos se leen de las variables de entorno (vienen del .env)
$pdo = new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
    getenv('DB_USER'),
    getenv('DB_PASSWORD'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       //los errores lanzan excepciones
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]  //las filas llegan como array asociativo
);

//3) FUNCIONES Y DATOS AUXILIARES

//categorias disponibles: valor de la BD => nombre que se ve en pantalla
const CATEGORIAS = [
    'medica' => 'Médica',
    'educacion' => 'Educación',
    'emergencia' => 'Emergencia',
    'animales' => 'Animales',
    'otros' => 'Otros',
];

//escapa el texto antes de mostrarlo en HTML (evita ataques XSS)
function e(string $texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

//da formato de dinero: 1234.5 -> "1.234,50 €"
function dinero(float $n) {
    return number_format($n, 2, ',', '.') . ' €';
}

//porcentaje recaudado (maximo 100)
function porcentaje(float $recaudado, int $meta) {
    return (int)min(100, round($recaudado / $meta * 100));
}

//protege las paginas privadas: si no hay sesion, manda al login
function proteger() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

//dibuja la tarjeta HTML de una campaña
function tarjeta(array $c) {
    $pct = porcentaje($c['recaudado'], $c['meta']);
    ?>
    <article class="tarjeta">
        <?php if ($c['imagen_url']) { ?>
            <img class="tarjeta-img" src="<?= e($c['imagen_url']) ?>" alt="<?= e($c['titulo']) ?>">
        <?php } else { ?>
            <div class="tarjeta-img placeholder"><?= e(mb_substr($c['beneficiario'], 0, 1)) ?></div>
        <?php } ?>
        <div class="tarjeta-cuerpo">
            <span class="etiqueta"><?= e(CATEGORIAS[$c['categoria']]) ?></span>
            <span class="etiqueta pais"><?= e($c['pais']) ?></span>
            <h3><?= e($c['titulo']) ?></h3>
            <p class="beneficiario"><?= e($c['beneficiario']) ?></p>
            <p class="resumen"><?= e(mb_strimwidth($c['descripcion'], 0, 110, '...')) ?></p>
            <div class="barra"><div class="barra-relleno" style="width: <?= $pct ?>%"></div></div>
            <p class="progreso"><strong><?= dinero($c['recaudado']) ?></strong> de <?= dinero($c['meta']) ?> (<?= $pct ?>%)</p>
            <a class="boton" href="campaña.php?id=<?= (int)$c['id'] ?>">Ver y donar</a>
        </div>
    </article>
    <?php
}
