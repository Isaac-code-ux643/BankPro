<?php
require_once __DIR__ . '/functions.php';
require_login();

$search = trim($_GET['search'] ?? '');
$query = 'SELECT * FROM client';
$params = [];

if ($search !== '') {
    $query .= ' WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?';
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$clients = $pdo->prepare($query);
$clients->execute($params);
$clients = $clients->fetchAll();

page_header('Clients');
?>
<div class="actions">
    <a href="client_form.php" class="button">Ajouter un client</a>
</div>
<form method="get" class="search-bar" action="clients.php">
    <input type="text" name="search" placeholder="Rechercher client" value="<?php echo sanitize($search); ?>">
    <button type="submit">Rechercher</button>
</form>

<table>
    <thead>
        <tr><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Email</th><th>Adresse</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?php echo sanitize($client['nom']); ?></td>
                <td><?php echo sanitize($client['prenom']); ?></td>
                <td><?php echo sanitize($client['telephone']); ?></td>
                <td><?php echo sanitize($client['email']); ?></td>
                <td><?php echo sanitize($client['adresse']); ?></td>
                <td>
                    <a href="client_form.php?id=<?php echo sanitize($client['id']); ?>">Modifier</a>
                    <a href="client_delete.php?id=<?php echo sanitize($client['id']); ?>" onclick="return confirm('Supprimer ce client ?');">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php
page_footer();
