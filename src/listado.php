<?php

require 'repetitivo/config.php';

//leemos lo que llega por la URL
$tipo = ($_GET['tipo'] ?? '') == 'empresa' ? 'empresa' : 'persona';
$q = trim($_GET['q'] ?? '');
$categoria = $_GET['categoria'] ?? '';
$pais = $_GET['pais'] ?? '';
$orden = $_GET['orden'] ?? 'recientes';

//traduce el orden elegido a SQL (lista fija: asi nunca entra texto del usuario)
$ordenes = [
    'recientes' => 'c.fecha_creacion DESC',
    'antiguas' => 'c.fecha_creacion ASC',
    'mas_recaudado' => 'recaudado DESC',
    'menos_recaudado' => 'recaudado ASC',
];
$orderBy = $ordenes[$orden] ?? $ordenes['recientes'];

//consulta base: campañas del tipo elegido que contengan el texto buscado
$sql = 'SELECT c.*, COALESCE(SUM(d.cantidad), 0) AS recaudado
        FROM campañas c
        LEFT JOIN donaciones d ON d.campaña_id = c.id
        WHERE c.tipo = :tipo AND (c.titulo LIKE :q1 OR c.descripcion LIKE :q2)';
$params = [':tipo' => $tipo, ':q1' => "%$q%", ':q2' => "%$q%"];

//filtros opcionales: solo se anaden si el usuario los ha elegido
if ($categoria != '') {
    $sql .= ' AND c.categoria = :categoria';
    $params[':categoria'] = $categoria;
}
if ($pais != '') {
    $sql .= ' AND c.pais = :pais';
    $params[':pais'] = $pais;
}
$sql .= " GROUP BY c.id ORDER BY $orderBy";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$campañas = $stmt->fetchAll();

//paises disponibles para el desplegable del filtro
$stmt = $pdo->prepare('SELECT DISTINCT pais FROM campañas WHERE tipo = :tipo ORDER BY pais');
$stmt->execute([':tipo' => $tipo]);
$paises = $stmt->fetchAll(PDO::FETCH_COLUMN);

$titulo = $tipo == 'persona' ? 'Donar a personas' : 'Donar a empresas';
include 'repetitivo/header.php';
?>
<h1><?= e($titulo) ?></h1>

<div class="layout-listado">

    <!-- ASIDE: buscador, filtros y orden -->
    <aside class="filtros">
        <form method="get" action="listado.php">
            <input type="hidden" name="tipo" value="<?= e($tipo) ?>">

            <label>Buscar
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Título o descripción">
            </label>

            <label>Categoría
                <select name="categoria">
                    <option value="">Todas</option>
                    <?php foreach (CATEGORIAS as $valor => $nombre): ?>
                        <option value="<?= $valor ?>" <?= $categoria == $valor ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>País
                <select name="pais">
                    <option value="">Todos</option>
                    <?php foreach ($paises as $p): ?>
                        <option value="<?= e($p) ?>" <?= $pais == $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Ordenar por
                <select name="orden">
                    <option value="recientes" <?= $orden == 'recientes' ? 'selected' : '' ?>>Más recientes</option>
                    <option value="antiguas" <?= $orden == 'antiguas' ? 'selected' : '' ?>>Más antiguas</option>
                    <option value="mas_recaudado" <?= $orden == 'mas_recaudado' ? 'selected' : '' ?>>Más recaudado</option>
                    <option value="menos_recaudado" <?= $orden == 'menos_recaudado' ? 'selected' : '' ?>>Menos recaudado</option>
                </select>
            </label>

            <button class="boton" type="submit">Aplicar</button>
            <a class="enlace-limpiar" href="listado.php?tipo=<?= e($tipo) ?>">Limpiar filtros</a>
        </form>
    </aside>

    <!-- MATRIZ DE TARJETAS -->
    <section class="rejilla">
        <?php if (!$campañas): ?>
            <p class="aviso">No se han encontrado campañas con esos filtros.</p>
        <?php endif; ?>
        <?php foreach ($campañas as $c) { tarjeta($c); } ?>
    </section>
</div>
<?php include 'repetitivo/footer.php'; ?>
