<?php
require_once __DIR__ . '/functions.php';
require_login();

$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;
$total = $pdo->query('SELECT COUNT(*) FROM transactions')->fetchColumn();
$pages = max(1, ceil($total / $limit));

$stmt = $pdo->prepare('SELECT t.*, c.numero AS compte_numero, cl.nom AS client_nom, cl.prenom AS client_prenom FROM transactions t JOIN compte c ON c.id = t.id_compte JOIN client cl ON cl.id = c.id_client ORDER BY t.date DESC LIMIT ? OFFSET ?');
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$transactions = $stmt->fetchAll();

page_header('Historique');
?>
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

<?php if ($pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="history.php?page=<?php echo $i; ?>" class="button" style="margin-right:8px; <?php echo $i === $page ? 'opacity:0.7;' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php page_footer();
