<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$account = ['numero' => '', 'type' => '', 'solde' => 0, 'id_client' => 0];
$clients = $pdo->query('SELECT id, nom, prenom FROM client ORDER BY nom, prenom')->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM compte WHERE id = ?');
    $stmt->execute([$id]);
    $account = $stmt->fetch();
    if (!$account) {
        flash('error', 'Compte introuvable.');
        header('Location: accounts.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = trim($_POST['numero'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $solde = floatval($_POST['solde'] ?? 0);
    $id_client = (int)($_POST['id_client'] ?? 0);

    if ($numero === '' || $type === '' || $id_client <= 0) {
        flash('error', 'Veuillez remplir tous les champs obligatoires.');
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE compte SET numero = ?, type = ?, solde = ?, id_client = ? WHERE id = ?');
            $stmt->execute([$numero, $type, $solde, $id_client, $id]);
            flash('success', 'Compte mis à jour.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO compte (numero, type, solde, date_creation, id_client) VALUES (?, ?, ?, NOW(), ?)');
            $stmt->execute([$numero, $type, $solde, $id_client]);
            flash('success', 'Compte ouvert.');
        }
        header('Location: accounts.php');
        exit;
    }
}

page_header($id > 0 ? 'Modifier compte' : 'Ouvrir un compte');
?>
<?php flash('error'); flash('success'); ?>
<form method="post" action="account_form.php<?php echo $id > 0 ? '?id=' . $id : ''; ?>">
    <label for="numero">Numéro de compte</label>
    <input type="text" id="numero" name="numero" value="<?php echo sanitize($account['numero']); ?>" required>

    <label for="type">Type de compte</label>
    <select id="type" name="type" required>
        <option value="">Sélectionner</option>
        <option value="Épargne" <?php echo $account['type'] === 'Épargne' ? 'selected' : ''; ?>>Épargne</option>
        <option value="Courant" <?php echo $account['type'] === 'Courant' ? 'selected' : ''; ?>>Courant</option>
        <option value="Agence" <?php echo $account['type'] === 'Agence' ? 'selected' : ''; ?>>Agence</option>
    </select>

    <label for="solde">Solde initial</label>
    <input type="number" id="solde" name="solde" value="<?php echo sanitize((string)$account['solde']); ?>" step="0.01" min="0">

    <label for="id_client">Client</label>
    <select id="id_client" name="id_client" required>
        <option value="">Sélectionner un client</option>
        <?php foreach ($clients as $client): ?>
            <option value="<?php echo sanitize($client['id']); ?>" <?php echo $client['id'] === (int)$account['id_client'] ? 'selected' : ''; ?>>
                <?php echo sanitize($client['nom'] . ' ' . $client['prenom']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit"><?php echo $id > 0 ? 'Enregistrer' : 'Ouvrir'; ?></button>
</form>
<?php page_footer();
