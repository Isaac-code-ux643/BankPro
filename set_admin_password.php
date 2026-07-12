<?php
require __DIR__ . '/config.php';

$password = 'Kdih_2005';
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare('UPDATE utilisateur SET motdepasse = ? WHERE login = ?');
$result = $stmt->execute([$hash, 'admin']);

$stmt = $pdo->prepare('SELECT motdepasse FROM utilisateur WHERE login = ?');
$stmt->execute(['admin']);
$stored = $stmt->fetchColumn();

echo 'UPDATED=' . ($result ? '1' : '0') . PHP_EOL;
echo 'HASH=' . $stored . PHP_EOL;
echo 'VERIFY=' . (password_verify($password, $stored) ? 'YES' : 'NO') . PHP_EOL;
