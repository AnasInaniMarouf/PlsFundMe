<?php

require 'repetitivo/config.php';

//buscamos la campaña por su id (llega por la URL: campaña.php?id=3)
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare(
    'SELECT c.*, u.nombre AS autor, COALESCE(SUM(d.cantidad), 0) AS recaudado
        FROM campañas c
        JOIN usuarios u ON u.id = c.usuario_id
        LEFT JOIN donaciones d ON d.campaña_id = c.id
        WHERE c.id = :id
        GROUP BY c.id'
);
$stmt->execute([':id' => $id]);
$c = $stmt->fetch();

//si no existe, volvemos al inicio
if (!$c) {
    header('Location: index.php');
    exit;
}

//DONAR: se ejecuta solo cuando se envia el formulario
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    proteger();   //sin sesion no se puede donar
    $cantidad = (float)($_POST['cantidad'] ?? 0);

    if ($cantidad < 1 || $cantidad > 100000) {
        $error = 'La cantidad debe estar entre 1 € y 100.000 €.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO donaciones (campaña_id, usuario_id, cantidad) VALUES (:c, :u, :q)');
        $stmt->execute([':c' => $id, ':u' => $_SESSION['usuario_id'], ':q' => $cantidad]);
        //redirigimos para que al recargar (F5) no se repita la donacion
        header('Location: campaña.php?id=' . $id . '&gracias=1');
        exit;
    }
}

//ultimas 5 donaciones de esta campaña
$stmt = $pdo->prepare(
    'SELECT d.cantidad, u.nombre FROM donaciones d
        JOIN usuarios u ON u.id = d.usuario_id
        WHERE d.campaña_id = :id ORDER BY d.id DESC LIMIT 5'
);

$stmt->execute([':id' => $id]);
$ultimas = $stmt->fetchAll();

$pct = porcentaje($c['recaudado'], $c['meta']);
$titulo = $c['titulo'];
include 'repetitivo/header.php';
?>
<div class="detalle">
    <div>
        <?php if ($c['imagen_url']): ?>
            <img class="detalle-img" src="<?= e($c['imagen_url']) ?>" alt="<?= e($c['titulo']) ?>">
        <?php endif; ?>
        <span class="etiqueta"><?= e(CATEGORIAS[$c['categoria']]) ?></span>
        <span class="etiqueta pais"><?= e($c['pais']) ?></span>
        <h1><?= e($c['titulo']) ?></h1>
        <p class="beneficiario">Para: <?= e($c['beneficiario']) ?> · Creada por <?= e($c['autor']) ?></p>
        <p><?= nl2br(e($c['descripcion'])) ?></p>
    </div>

    <aside class="caja">
        <div class="barra"><div class="barra-relleno" style="width: <?= $pct ?>%"></div></div>
        <p class="progreso"><strong><?= dinero($c['recaudado']) ?></strong> de <?= dinero($c['meta']) ?> (<?= $pct ?>%)</p>

        <?php if (isset($_GET['gracias'])): ?><p class="exito">¡Gracias por tu donación!</p><?php endif; ?>
        <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <form method="post">
                <label>Cantidad a donar (€)
                    <input type="number" name="cantidad" min="1" max="100000" step="0.01" value="10" required>
                </label>
                <button class="boton" type="submit">Donar</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Inicia sesión</a> para donar.</p>
        <?php endif; ?>

        <h3>Últimas donaciones</h3>
        <?php if (!$ultimas): ?><p>Todavía no hay donaciones.</p><?php endif; ?>
        <ul class="lista-donaciones">
            <?php foreach ($ultimas as $d): ?>
                <li><?= e($d['nombre']) ?> donó <strong><?= dinero($d['cantidad']) ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </aside>
</div>
<?php include 'repetitivo/footer.php'; ?>
