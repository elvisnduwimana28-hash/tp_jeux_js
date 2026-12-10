<?php
// La session sert à rediriger les joueurs déjà connectés.
session_start();
require 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Le formulaire envoie une requête POST pour l'inscription ou la connexion.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // On applique la même longueur minimale aux deux actions.
    if (strlen($username) < 3 || strlen($password) < 4) {
        $error = "Le pseudo doit contenir au moins 3 caractères et le mot de passe au moins 4.";
    } elseif ($action === 'register') {
        // Le pseudo doit être disponible avant de créer le compte.
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Ce pseudo est déjà pris.";
        } else {
            // Seul le hash du mot de passe est conservé dans la base.
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);
            $success = "Compte créé ! Tu peux maintenant te connecter.";
        }
    } elseif ($action === 'login') {
        // On récupère le hash enregistré pour vérifier le mot de passe saisi.
        $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Ces données resteront disponibles sur les pages protégées.
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Identifiants incorrects.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Reflex - Connexion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-page">
    <main class="auth-card">
        <h1>Cyber Reflex</h1>
        <p class="auth-description">Connecte-toi ou crée un compte pour enregistrer tes scores.</p>

        <?php if ($error): ?>
            <div class="form-message error-message" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="form-message success-message" role="status"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- Le même formulaire propose deux actions, distinguées par la valeur du bouton choisi. -->
        <form method="POST" class="auth-form">
            <div class="form-field">
                <label for="username">Pseudo</label>
                <input id="username" type="text" name="username" autocomplete="username" required>
            </div>
            <div class="form-field">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <div class="form-actions">
                <button type="submit" name="action" value="login" class="button button-primary">Se connecter</button>
                <button type="submit" name="action" value="register" class="button button-secondary">S'inscrire</button>
            </div>
        </form>
    </main>
</body>
</html>