<?php
require 'C:\wamp64\www\BankPro\config.php';
$stmt = $pdo->prepare('SELECT motdepasse FROM utilisateur WHERE login = ?');
$stmt->execute(['admin']);
$hash = $stmt->fetchColumn();
echo password_verify('Kdih_2005', $hash) ? 'VERIFIED' : 'NOT_VERIFIED';
