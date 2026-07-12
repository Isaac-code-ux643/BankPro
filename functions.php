<?php
require_once __DIR__ . '/config.php';

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user(): string
{
    return $_SESSION['user_name'] ?? 'Utilisateur';
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function flash(string $name, string $message = ''): void
{
    if ($message === '') {
        if (!empty($_SESSION[$name])) {
            echo '<div class="flash">' . htmlspecialchars($_SESSION[$name]) . '</div>';
            unset($_SESSION[$name]);
        }
        return;
    }

    $_SESSION[$name] = $message;
}

function sanitize(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function page_header(string $title = 'BankPro'): void
{
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?> - BankPro</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
    <header>
        <div class="brand">BankPro - <?php echo ucfirst($_SESSION['user_role'] ?? 'user'); ?></div>
        <nav>
            <?php if (is_logged_in()): ?>
                <a href="dashboard.php">Tableau de bord</a>
                
                <?php if ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'agent'): ?>
                    <a href="clients.php">Clients</a>
                    <a href="accounts.php">Comptes</a>
                    <a href="transactions.php">Opérations</a>
                    <a href="history.php">Historique</a>
                <?php endif; ?>
                
                <?php if ($_SESSION['user_role'] === 'evaluator'): ?>
                    <a href="evaluations.php">Évaluations</a>
                    <a href="clients.php">Liste des clients</a>
                <?php endif; ?>
                
                <span style="margin-left: auto; color: #666;">Connecté: <?php echo sanitize(current_user()); ?></span>
                <a href="logout.php" class="logout">Déconnexion</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
    <section class="page-title"><h1><?php echo htmlspecialchars($title); ?></h1></section>
    <?php
}

function page_footer(): void
{
    ?>
    </main>
    <footer>
        <small>BankPro &copy; 2026 - Application pédagogique de gestion bancaire.</small>
    </footer>
    </body>
    </html>
    <?php
}
