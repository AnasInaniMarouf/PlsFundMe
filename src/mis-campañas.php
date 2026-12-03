<?php

require 'repetitivo/config.php';
proteger();   //sin sesion, redirige al login

//solo las campañas del usuario que ha iniciado sesion
$stmt = $pdo->prepare(
    'SELECT c.*, COALESCE(SUM(d.cantidad), 0) AS recaudado
        FROM campañas c
        LEFT JOIN donaciones d ON d.campaña_id = c.id
        WHERE c.usuario_id = :u
        GROUP BY c.id
        ORDER BY c.fecha_creacion DESC'
);
$stmt->execute([':u' => $_SESSION['usuario_id']]);
$campañas = $stmt->fetchAll();

$titulo = 'Mis campañas';
include 'repetitivo/header.php';
?>
<h1>Mis campañas</h1>
<p><a class="boton" href="formulario.php">+ Nueva campaña</a></p>

<?php if (!$campañas): ?>
    <p class="aviso">Todavía no has creado ninguna campaña.</p>
<?php else: ?>
    <div class="tabla-scroll">
    <table class="tabla">
        <thead>
            <tr><th>Título</th><th>Tipo</th><th>País</th><th>Recaudado</th><th>Meta</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($campañas as $c): ?>
            <tr>
                <td><a href="campaña.php?id=<?= (int)$c['id'] ?>"><?= e($c['titulo']) ?></a></td>
                <td><?= e(ucfirst($c['tipo'])) ?></td>
                <td><?= e($c['pais']) ?></td>
                <td><?= dinero($c['recaudado']) ?></td>
                <td><?= dinero($c['meta']) ?></td>
                <td class="acciones">
                    <a class="boton-peq" href="formulario.php?id=<?= (int)$c['id'] ?>">Editar</a>
                    <form method="post" action="borrar.php" onsubmit="return confirm('¿Seguro que quieres borrar esta campaña?');">
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <button class="boton-peq peligro" type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
<?php include 'repetitivo/footer.php'; ?>
