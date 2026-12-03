<?php

require 'repetitivo/config.php';

$error = '';
$nombre = '';
$email = '';

//este bloque solo se ejecuta cuando se envia el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nombre == '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Escribe tu nombre, un email válido y una contraseña de al menos 6 caracteres.';
    } else {
        //comprobamos que el email no este ya registrado
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $error = 'Ese email ya está registrado.';
        } else {
            //ciframos la contrasena: en la BD NUNCA se guarda en texto plano
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (:n, :e, :p)');
            $stmt->execute([':n' => $nombre, ':e' => $email, ':p' => $hash]);

            //iniciamos sesion directamente
            $_SESSION['usuario_id'] = $pdo->lastInsertId();
            $_SESSION['usuario_nombre'] = $nombre;
            header('Location: index.php');
            exit;
        }
    }
}

$titulo = 'Registro';
include 'repetitivo/header.php';
?>
<div class="formulario">
    <h1>Crear cuenta</h1>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label>Nombre <input type="text" name="nombre" value="<?= e($nombre) ?>" required></label>
        <label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Contraseña <input type="password" name="password" minlength="6" required></label>
        <button class="boton" type="submit">Registrarme</button>
    </form>
    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</div>
<?php include 'repetitivo/footer.php'; ?>
