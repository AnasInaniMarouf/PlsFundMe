<?php

require 'repetitivo/config.php';
proteger();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('DELETE FROM campañas WHERE id = :id AND usuario_id = :u');
    $stmt->execute([':id' => (int)($_POST['id'] ?? 0), ':u' => $_SESSION['usuario_id']]);
}

header('Location: mis-campañas.php');
exit;
