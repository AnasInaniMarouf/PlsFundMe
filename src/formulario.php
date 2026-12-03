<?php

require 'repetitivo/config.php';
proteger();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

//valores por defecto (formulario vacio)
$c = ['titulo' => '', 'beneficiario' => '', 'tipo' => 'persona', 'categoria' => 'medica',
        'pais' => '', 'meta' => '', 'imagen_url' => '', 'descripcion' => ''];

//si venimos a EDITAR: cargamos la campaña (solo si es del usuario)
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM campañas WHERE id = :id AND usuario_id = :u');
    $stmt->execute([':id' => $id, ':u' => $_SESSION['usuario_id']]);
    $c = $stmt->fetch();
    if (!$c) {
        header('Location: mis-campañas.php');
        exit;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //recogemos cada campo del formulario
    foreach (['titulo', 'beneficiario', 'tipo', 'categoria', 'pais', 'meta', 'imagen_url', 'descripcion'] as $campo) {
        $c[$campo] = trim($_POST[$campo] ?? '');
    }

    //validacion basica
    if ($c['titulo'] == '' || $c['beneficiario'] == '' || $c['pais'] == '' || $c['descripcion'] == '' || (float)$c['meta'] < 1) {
        $error = 'Rellena todos los campos obligatorios (la meta debe ser de al menos 1 €).';
    } elseif (!in_array($c['tipo'], ['persona', 'empresa']) || !isset(CATEGORIAS[$c['categoria']])) {
        $error = 'Tipo o categoría no válidos.';
    } else {
        //datos que se guardan (la imagen vacia se guarda como NULL)
        $datos = [
            ':t' => $c['titulo'], ':b' => $c['beneficiario'], ':tipo' => $c['tipo'],
            ':cat' => $c['categoria'], ':pais' => $c['pais'], ':d' => $c['descripcion'],
            ':img' => $c['imagen_url'] ?: null, ':meta' => $c['meta'], ':u' => $_SESSION['usuario_id'],
        ];

        if ($id) {
            //EDITAR (UPDATE): la condicion usuario_id evita tocar campañas ajenas
            $datos[':id'] = $id;
            $sql = 'UPDATE campañas SET titulo = :t, beneficiario = :b, tipo = :tipo, categoria = :cat,
                    pais = :pais, descripcion = :d, imagen_url = :img, meta = :meta
                    WHERE id = :id AND usuario_id = :u';
        } else {
            //CREAR (INSERT): el dueno es el usuario de la sesion
            $sql = 'INSERT INTO campañas (titulo, beneficiario, tipo, categoria, pais, descripcion, imagen_url, meta, usuario_id)
                    VALUES (:t, :b, :tipo, :cat, :pais, :d, :img, :meta, :u)';
        }
        $pdo->prepare($sql)->execute($datos);
        header('Location: mis-campañas.php');
        exit;
    }
}

$titulo = $id ? 'Editar campaña' : 'Crear campaña';
include 'repetitivo/header.php';
?>
<h1><?= e($titulo) ?></h1>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="post" class="formulario ancho">
    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Título
        <input type="text" name="titulo" maxlength="120" value="<?= e($c['titulo']) ?>" required>
    </label>

    <label>Nombre del beneficiario (persona u organización)
        <input type="text" name="beneficiario" maxlength="120" value="<?= e($c['beneficiario']) ?>" required>
    </label>

    <label>Tipo
        <select name="tipo">
            <option value="persona" <?= $c['tipo'] == 'persona' ? 'selected' : '' ?>>Persona</option>
            <option value="empresa" <?= $c['tipo'] == 'empresa' ? 'selected' : '' ?>>Empresa / organización</option>
        </select>
    </label>

    <label>Categoría
        <select name="categoria">
            <?php foreach (CATEGORIAS as $valor => $nombre): ?>
                <option value="<?= $valor ?>" <?= $c['categoria'] == $valor ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>País
        <input type="text" name="pais" maxlength="60" value="<?= e($c['pais']) ?>" required>
    </label>

    <label>Meta (€)
        <input type="number" name="meta" min="1" step="0.01" value="<?= e($c['meta']) ?>" required>
    </label>

    <label>URL de la imagen (opcional)
        <input type="url" name="imagen_url" maxlength="255" value="<?= e($c['imagen_url']) ?>" placeholder="https://...">
    </label>

    <label>Descripción de la situación
        <textarea name="descripcion" rows="6" required><?= e($c['descripcion']) ?></textarea>
    </label>

    <button class="boton" type="submit"><?= $id ? 'Guardar cambios' : 'Crear campaña' ?></button>
    <a class="enlace-limpiar" href="mis-campañas.php">Cancelar</a>
</form>
<?php include 'repetitivo/footer.php'; ?>
