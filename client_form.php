<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$client = ['nom' => '', 'prenom' => '', 'telephone' => '', 'email' => '', 'adresse' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM client WHERE id = ?');
    $stmt->execute([$id]);
    $client = $stmt->fetch();
    if (!$client) {
        flash('error', 'Client introuvable.');
        header('Location: clients.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');

    if ($nom === '' || $prenom === '') {
        flash('error', 'Le nom et le prénom sont obligatoires.');
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE client SET nom = ?, prenom = ?, telephone = ?, email = ?, adresse = ? WHERE id = ?');
            $stmt->execute([$nom, $prenom, $telephone, $email, $adresse, $id]);
            flash('success', 'Client mis à jour.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO client (nom, prenom, telephone, email, adresse) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nom, $prenom, $telephone, $email, $adresse]);
            flash('success', 'Client ajouté.');
        }
        header('Location: clients.php');
        exit;
    }
}

page_header($id > 0 ? 'Modifier client' : 'Ajouter client');
?>
<?php flash('error'); flash('success'); ?>
<form method="post" action="client_form.php<?php echo $id > 0 ? '?id=' . $id : ''; ?>">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?php echo sanitize($client['nom']); ?>" required>

    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" value="<?php echo sanitize($client['prenom']); ?>" required>

    <label for="telephone">Téléphone</label>
    <input type="text" id="telephone" name="telephone" value="<?php echo sanitize($client['telephone']); ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?php echo sanitize($client['email']); ?>">

    <label for="adresse">Adresse</label>
    <textarea id="adresse" name="adresse"><?php echo sanitize($client['adresse']); ?></textarea>

    <button type="submit"><?php echo $id > 0 ? 'Enregistrer' : 'Ajouter'; ?></button>
</form>
<?php page_footer();
