<?php

require 'repetitivo/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //buscamos al usuario por su email
    $stmt = $pdo->prepare('SELECT id, nombre, password FROM usuarios WHERE email = :email');
    $stmt->execute([':email' => trim($_POST['email'] ?? '')]);
    $usuario = $stmt->fetch();

    if ($usuario && ($_POST['password'] == $usuario['password'])) {
        session_regenerate_id(true);   //nuevo id de sesion por seguridad
        //guardamos los datos del usuario en la sesion
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        header('Location: index.php');
        exit;
    }
    $error = 'Email o contraseña incorrectos.';
}

$titulo = 'Iniciar sesión';
include 'repetitivo/header.php';
?>
<div class="formulario">
    <h1>Iniciar sesión</h1>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label>Email <input type="email" name="email" required></label>
        <label>Contraseña <input type="password" name="password" required></label>
        <button class="boton" type="submit">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
</div>
<?php include 'repetitivo/footer.php'; ?>
