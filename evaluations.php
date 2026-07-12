<?php
require_once __DIR__ . '/functions.php';
require_login();

// Restreindre l'accès aux évaluateurs
if ($_SESSION['user_role'] !== 'evaluator' && $_SESSION['user_role'] !== 'admin') {
    flash('error', 'Accès non autorisé.');
    header('Location: dashboard.php');
    exit;
}

$search = trim($_GET['search'] ?? '');

// Récupérer les évaluations avec filtrage
$query = 'SELECT e.*, cl.nom, cl.prenom, cl.email, cl.telephone 
          FROM evaluations e 
          JOIN client cl ON cl.id = e.id_client 
          JOIN utilisateur u ON u.id = e.id_evaluateur';
$params = [];

if ($_SESSION['user_role'] === 'evaluator') {
    $query .= ' WHERE e.id_evaluateur = ?';
    $params[] = $_SESSION['user_id'];
}

if ($search !== '') {
    $query .= ($_SESSION['user_role'] === 'evaluator' ? ' AND' : ' WHERE') . ' (cl.nom LIKE ? OR cl.prenom LIKE ? OR cl.email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= ' ORDER BY e.date_evaluation DESC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$evaluations = $stmt->fetchAll();

page_header('Évaluations des clients');
?>

<div class="search-box">
    <form method="get" action="evaluations.php" style="display: flex; gap: 10px;">
        <input type="text" name="search" placeholder="Rechercher un client..." value="<?php echo sanitize($_GET['search'] ?? ''); ?>">
        <button type="submit">Rechercher</button>
    </form>
</div>

<div class="actions">
    <a href="evaluation_form.php" class="btn-primary">+ Nouvelle évaluation</a>
</div>

<?php flash('success'); ?>
<?php flash('error'); ?>

<table>
    <thead>
        <tr>
            <th>Client</th>
            <th>Email</th>
            <th>Note</th>
            <th>Statut</th>
            <th>Recommandation</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($evaluations)): ?>
            <tr><td colspan="7">Aucune évaluation trouvée.</td></tr>
        <?php else: ?>
            <?php foreach ($evaluations as $eval): ?>
                <tr>
                    <td><?php echo sanitize($eval['prenom'] . ' ' . $eval['nom']); ?></td>
                    <td><?php echo sanitize($eval['email'] ?? '-'); ?></td>
                    <td>
                        <span class="note-badge" style="background-color: <?php 
                            $note = (int)$eval['note'];
                            if ($note >= 8) echo '#28a745';
                            elseif ($note >= 6) echo '#ffc107';
                            else echo '#dc3545';
                        ?>;">
                            <?php echo $note; ?>/10
                        </span>
                    </td>
                    <td>
                        <span class="status-badge <?php echo sanitize($eval['statut']); ?>">
                            <?php echo ucfirst($eval['statut']); ?>
                        </span>
                    </td>
                    <td><?php echo sanitize(substr($eval['recommandation'] ?? '', 0, 50)); ?><?php if (strlen($eval['recommandation'] ?? '') > 50) echo '...'; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($eval['date_evaluation'])); ?></td>
                    <td>
                        <a href="evaluation_form.php?id=<?php echo $eval['id']; ?>" class="btn-small">Modifier</a>
                        <a href="evaluation_delete.php?id=<?php echo $eval['id']; ?>" class="btn-small btn-danger" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php page_footer(); ?>
