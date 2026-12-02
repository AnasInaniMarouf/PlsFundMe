<?php
//header.php : cabecera y menu comunes. Cada pagina define $titulo antes de incluirlo
$pagina = basename($_SERVER['SCRIPT_NAME']);   //pagina actual (para marcar el menu)
$tipoActual = $_GET['tipo'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | plsfundme</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="cabecera">
    <a class="logo" href="index.php">pls<span>fundme</span></a>
    <nav>
        <a <?= $pagina == 'index.php' ? 'class="activo"' : '' ?> href="index.php">Inicio</a>
        <a <?= $tipoActual == 'persona' ? 'class="activo"' : '' ?> href="listado.php?tipo=persona">Personas</a>
        <a <?= $tipoActual == 'empresa' ? 'class="activo"' : '' ?> href="listado.php?tipo=empresa">Empresas</a>
        <a <?= $pagina == 'sobre-nosotros.php' ? 'class="activo"' : '' ?> href="sobre-nosotros.php">Sobre nosotros</a>
    </nav>
    <div class="usuario">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="mis-campañas.php">Mis campañas</a>
            <span class="saludo">Hola, <?= e($_SESSION['usuario_nombre']) ?></span>
            <a class="boton-peq" href="logout.php">Salir</a>
        <?php else: ?>
            <a href="login.php">Entrar</a>
            <a class="boton-peq" href="registro.php">Registrarse</a>
        <?php endif; ?>
    </div>
</header>
<main class="contenido">
