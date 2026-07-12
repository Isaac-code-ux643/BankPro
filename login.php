<?php
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($login === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM utilisateur WHERE login = ? LIMIT 1');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['motdepasse'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Identifiant ou mot de passe incorrect.';
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - BankPro</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .login-header h1 {
            color: #1a3a52;
            margin: 0;
            font-size: 2rem;
        }
        .login-header p {
            color: #7a8fa3;
            margin: 8px 0 0;
            font-size: 0.9rem;
        }
        .login-container form {
            box-shadow: none;
            padding: 0;
        }
        .login-container label {
            color: #1a3a52;
            margin-top: 16px;
        }
        .login-container input {
            margin-bottom: 0;
        }
        .login-container button {
            width: 100%;
            margin-top: 24px;
            padding: 12px;
            font-size: 1rem;
        }
        .alert {
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>BankPro</h1>
            <p>Gestion Bancaire Professionnelle</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert"><?php echo sanitize($error); ?></div>
        <?php endif; ?>
        
        <form method="post" action="login.php">
            <label for="login">Identifiant</label>
            <input type="text" id="login" name="login" value="<?php echo sanitize($_POST['login'] ?? ''); ?>" required autofocus>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Se connecter</button>
        </form>
        
        <div style="text-align: center; margin-top: 24px; font-size: 0.85rem; color: #7a8fa3;">
            <p>Identifiants de démonstration :</p>
            <p><strong>admin</strong> / admin123</p>
            <p><strong>agent</strong> / admin123</p>
        </div>
    </div>
</body>
</html>
