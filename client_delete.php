<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM client WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: clients.php');
exit;
