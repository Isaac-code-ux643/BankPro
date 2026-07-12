<?php
require_once __DIR__ . '/functions.php';
require_login();

$search = trim($_GET['search'] ?? '');
$query = 'SELECT t.*, c.numero AS compte_numero, cl.nom AS client_nom, cl.prenom AS client_prenom FROM transactions t JOIN compte c ON c.id = t.id_compte JOIN client cl ON cl.id = c.id_client';
$params = [];

if ($search !== '') {
    $query .= ' WHERE t.`type` LIKE ? OR c.numero LIKE ? OR cl.nom LIKE ? OR cl.prenom LIKE ?';
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$query .= ' ORDER BY t.date DESC';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

page_header('Opérations');
?>
<form method="get" class="search-bar" action="transactions.php">
    <input type="text" name="search" placeholder="Rechercher une opération" value="<?php echo sanitize($search); ?>">
    <button type="submit">Rechercher</button>
</form>

<table>
    <thead>
        <tr><th>ID</th><th>Type</th><th>Montant</th><th>Compte</th><th>Client</th><th>Date</th></tr>
    </thead>
    <tbody>
        <?php foreach ($transactions as $tx): ?>
            <tr>
                <td><?php echo sanitize($tx['id']); ?></td>
                <td><?php echo sanitize($tx['type']); ?></td>
                <td><?php echo number_format($tx['montant'], 2, ',', ' '); ?> FCFA</td>
                <td><?php echo sanitize($tx['compte_numero']); ?></td>
                <td><?php echo sanitize($tx['client_nom'] . ' ' . $tx['client_prenom']); ?></td>
                <td><?php echo sanitize($tx['date']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php page_footer();
