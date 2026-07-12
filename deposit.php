<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT c.*, cl.nom AS client_nom, cl.prenom AS client_prenom FROM compte c JOIN client cl ON cl.id = c.id_client WHERE c.id = ?');
$stmt->execute([$id]);
$account = $stmt->fetch();

if (!$account) {
    flash('error', 'Compte introuvable.');
    header('Location: accounts.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = floatval($_POST['montant'] ?? 0);
    if ($montant <= 0) {
        $error = 'Le montant doit être supérieur à zéro.';
    } else {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('UPDATE compte SET solde = solde + ? WHERE id = ?');
        $stmt->execute([$montant, $id]);
        $stmt = $pdo->prepare('INSERT INTO transaction (`type`, montant, date, id_compte) VALUES (?, ?, NOW(), ?)');
        $stmt->execute(['Dépôt', $montant, $id]);
        $pdo->commit();
        flash('success', 'Dépôt enregistré.');
        header('Location: accounts.php');
        exit;
    }
}

page_header('Dépôt');
?>
<?php if ($error): ?><div class="alert"><?php echo sanitize($error); ?></div><?php endif; ?>
<p>Compte <?php echo sanitize($account['numero']); ?> - Client <?php echo sanitize($account['client_nom'] . ' ' . $account['client_prenom']); ?></p>
<form method="post" action="deposit.php?id=<?php echo $id; ?>">
    <label for="montant">Montant</label>
    <input type="number" step="0.01" min="0.01" id="montant" name="montant" required>
    <button type="submit">Valider dépôt</button>
</form>
<?php page_footer();
