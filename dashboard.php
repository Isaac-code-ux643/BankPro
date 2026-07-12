<?php
require_once __DIR__ . '/functions.php';
require_login();

$totalClients = $pdo->query('SELECT COUNT(*) FROM client')->fetchColumn();
$totalAccounts = $pdo->query('SELECT COUNT(*) FROM compte')->fetchColumn();
$totalTransactions = $pdo->query('SELECT COUNT(*) FROM transactions')->fetchColumn();
$totalBalance = $pdo->query('SELECT COALESCE(SUM(solde),0) FROM compte')->fetchColumn();

// Obtenir les statistiques supplémentaires
$activeAccounts = $pdo->query('SELECT COUNT(*) FROM compte WHERE solde > 0')->fetchColumn();
$totalDeposits = $pdo->query('SELECT COALESCE(SUM(montant),0) FROM transactions WHERE `type` = "dépôt"')->fetchColumn();
$totalWithdrawals = $pdo->query('SELECT COALESCE(SUM(montant),0) FROM transactions WHERE `type` = "retrait"')->fetchColumn();

$latestTransactions = $pdo->query('SELECT t.id, t.`type`, t.montant, t.date, c.numero AS compte_numero, cl.nom AS client_nom, cl.prenom AS client_prenom
    FROM transactions t
    JOIN compte c ON c.id = t.id_compte
    JOIN client cl ON cl.id = c.id_client
    ORDER BY t.date DESC
    LIMIT 6')->fetchAll();

page_header('Tableau de bord');
?>
<div class="card-grid">
    <div class="card">
        <h2>Clients enregistrés</h2>
        <p><?php echo (int)$totalClients; ?></p>
    </div>
    <div class="card">
        <h2>Comptes actifs</h2>
        <p><?php echo (int)$activeAccounts; ?></p>
    </div>
    <div class="card">
        <h2>Encours total</h2>
        <p><?php echo number_format($totalBalance, 2, ',', ' '); ?> FCFA</p>
    </div>
    <div class="card">
        <h2>Opérations</h2>
        <p><?php echo (int)$totalTransactions; ?></p>
    </div>
    <div class="card">
        <h2>Dépôts</h2>
        <p><?php echo number_format($totalDeposits, 2, ',', ' '); ?> FCFA</p>
    </div>
    <div class="card">
        <h2>Retraits</h2>
        <p><?php echo number_format($totalWithdrawals, 2, ',', ' '); ?> FCFA</p>
    </div>
</div>

<div class="card" style="margin-top: 28px;">
    <h2>Dernières opérations</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Montant</th>
                <th>Compte</th>
                <th>Client</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($latestTransactions as $tx): ?>
                <tr>
                    <td><?php echo date('d/m/Y H:i', strtotime($tx['date'])); ?></td>
                    <td>
                        <strong style="color: <?php echo $tx['type'] === 'dépôt' ? '#2e7d32' : '#c62828'; ?>;">
                            <?php echo ucfirst(sanitize($tx['type'])); ?>
                        </strong>
                    </td>
                    <td style="font-weight: 600; color: <?php echo $tx['type'] === 'dépôt' ? '#2e7d32' : '#c62828'; ?>;">
                        <?php echo number_format($tx['montant'], 2, ',', ' '); ?> FCFA
                    </td>
                    <td><?php echo sanitize($tx['compte_numero']); ?></td>
                    <td><?php echo sanitize($tx['client_prenom'] . ' ' . $tx['client_nom']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php page_footer();
