<?php
// La session permet de vérifier que le joueur est connecté et d'afficher son pseudo.
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

// Le classement affiche le meilleur résultat de chaque joueur, du plus élevé au plus faible.
$stmt = $pdo->query("
    SELECT u.username, MAX(s.score) as best_score
    FROM scores s
    JOIN users u ON s.user_id = u.id
    GROUP BY u.id, u.username
    ORDER BY best_score DESC
    LIMIT 10
");
$leaderboard = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Reflex - Le jeu</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="game-page">
    <!-- L'en-tête donne accès aux règles et à la déconnexion. -->
    <header class="page-header">
        <h1>Cyber Reflex</h1>
        <nav class="header-actions" aria-label="Navigation principale">
            <button id="rules-btn" class="button button-secondary" type="button">Règles du jeu</button>
            <span class="player-name">
                Joueur : <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
            </span>
            <a href="logout.php" class="button button-secondary">Déconnexion</a>
        </nav>
    </header>

    <main class="main-layout">
        <!-- La zone de jeu contient le score, le temps, la grille et le bouton de départ. -->
        <section class="panel game-panel" aria-label="Zone de jeu">
            <div class="game-stats">
                <div>
                    <span class="stat-label">Score</span>
                    <span id="score" class="stat-value">0</span>
                </div>
                <div>
                    <span class="stat-label">Temps restant</span>
                    <span id="time" class="stat-value">30s</span>
                </div>
            </div>

            <!-- PHP génère les neuf cases de la grille, indexées de 0 à 8. -->
            <div id="grid" class="game-grid" aria-label="Grille de jeu">
                <?php for ($i = 0; $i < 9; $i++): ?>
                    <button class="cell" type="button" data-index="<?= $i ?>" aria-label="Case <?= $i + 1 ?>"></button>
                <?php endfor; ?>
            </div>

            <button id="start-btn" class="button button-primary start-button" type="button">
                Démarrer la partie
            </button>
            <p id="status-msg" class="status-message" aria-live="polite">
                Clique sur la cible bleue (+10), évite le piège rouge (-15).
            </p>
        </section>

        <!-- Le classement est d'abord rendu par PHP, puis actualisé par JavaScript après une partie. -->
        <section class="panel leaderboard-panel">
            <h2>Meilleurs scores</h2>
            <div class="table-container">
                <table class="score-table">
                    <thead>
                        <tr>
                            <th scope="col">Rang</th>
                            <th scope="col">Joueur</th>
                            <th scope="col" class="score-column">Score</th>
                        </tr>
                    </thead>
                    <tbody id="leaderboard-body">
                        <?php if (empty($leaderboard)): ?>
                            <tr>
                                <td colspan="3" class="empty-message">Aucun score enregistré.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($leaderboard as $rank => $row): ?>
                                <tr class="<?= $row['username'] === $_SESSION['username'] ? 'current-player' : '' ?>">
                                    <td><?= $rank + 1 ?></td>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td class="score-column"><?= (int) $row['best_score'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Cette fenêtre rappelle les règles sans quitter la page de jeu. -->
    <div id="rules-modal" class="rules-modal hidden" role="dialog" aria-modal="true" aria-labelledby="rules-title">
        <section class="rules-card">
            <div class="rules-heading">
                <h2 id="rules-title">Règles du jeu</h2>
                <button id="close-rules-btn" class="close-button" type="button" aria-label="Fermer les règles">
                    &times;
                </button>
            </div>

            <p class="rules-intro">
                Marque le plus de points possible pendant une partie de 30 secondes.
            </p>
            <ul class="rules-list">
                <li><strong class="target-text">Cible bleue :</strong> clique dessus pour gagner 10 points.</li>
                <li><strong class="trap-text">Piège rouge :</strong> évite-le, car il fait perdre 15 points.</li>
                <li><strong>Case vide :</strong> un clic fait perdre 5 points.</li>
                <li>Les cibles changent de place et s'accélèrent pendant les 10 dernières secondes.</li>
            </ul>

            <button id="start-from-modal-btn" class="button button-primary modal-start-button" type="button">
                J'ai compris, commencer
            </button>
        </section>
    </div>

    <script src="game.js"></script>
</body>
</html>
