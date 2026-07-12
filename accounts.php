<?php
require_once __DIR__ . '/functions.php';
require_login();

$search = trim($_GET['search'] ?? '');
$query = 'SELECT c.*, cl.nom AS client_nom, cl.prenom AS client_prenom FROM compte c JOIN client cl ON cl.id = c.id_client';
$params = [];

if ($search !== '') {
    $query .= ' WHERE c.numero LIKE ? OR c.type LIKE ? OR cl.nom LIKE ? OR cl.prenom LIKE ?';
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$accounts = $stmt->fetchAll();

page_header('Comptes');
?>
<div class="actions">
    <a href="account_form.php" class="button">Ouvrir un compte</a>
</div>
<form method="get" class="search-bar" action="accounts.php">
    <input type="text" name="search" placeholder="Rechercher un compte" value="<?php echo sanitize($search); ?>">
    <button type="submit">Rechercher</button>
</form>

<table>
    <thead>
        <tr><th>Numéro</th><th>Type</th><th>Solde</th><th>Client</th><th>Date création</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($accounts as $account): ?>
            <tr>
                <td><?php echo sanitize($account['numero']); ?></td>
                <td><?php echo sanitize($account['type']); ?></td>
                <td><?php echo number_format($account['solde'], 2, ',', ' '); ?> FCFA</td>
                <td><?php echo sanitize($account['client_nom'] . ' ' . $account['client_prenom']); ?></td>
                <td><?php echo sanitize($account['date_creation']); ?></td>
                <td>
                    <a href="deposit.php?id=<?php echo sanitize($account['id']); ?>">Dépôt</a>
                    <a href="withdraw.php?id=<?php echo sanitize($account['id']); ?>">Retrait</a>
                    <a href="account_form.php?id=<?php echo sanitize($account['id']); ?>">Modifier</a>
                    <a href="account_delete.php?id=<?php echo sanitize($account['id']); ?>" onclick="return confirm('Supprimer ce compte ?');">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php page_footer();
