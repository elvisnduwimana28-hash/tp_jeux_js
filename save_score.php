<?php
// La session identifie le joueur auquel le résultat sera attribué.
session_start();
require 'db.php';

// Ce fichier renvoie des données JSON au JavaScript, pas une page HTML.
header('Content-Type: application/json');

// Seul un joueur connecté peut envoyer un score avec une requête POST.
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}

// Récupération du corps JSON envoyé par fetch()
$input = json_decode(file_get_contents('php://input'), true);
$score = isset($input['score']) ? (int)$input['score'] : 0;

// Cette limite écarte les valeurs manifestement hors plage, sans empêcher une triche avancée.
if ($score >= 0 && $score <= 2000) {
    // La requête préparée associe le score au compte de la session.
    $stmt = $pdo->prepare("INSERT INTO scores (user_id, score) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $score]);

    // Après l'insertion, récupérer le meilleur score de chaque joueur pour actualiser le Top 10.
    $topStmt = $pdo->query("
        SELECT u.username, MAX(s.score) as best_score 
        FROM scores s 
        JOIN users u ON s.user_id = u.id 
        GROUP BY u.id, u.username 
        ORDER BY best_score DESC 
        LIMIT 10
    ");
    $leaderboard = $topStmt->fetchAll();

    // Le navigateur utilise cette réponse pour confirmer l'enregistrement et redessiner le classement.
    echo json_encode([
        'success' => true,
        'leaderboard' => $leaderboard
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Score hors limites']);
}