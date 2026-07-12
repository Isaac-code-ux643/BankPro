<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM compte WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: accounts.php');
exit;
