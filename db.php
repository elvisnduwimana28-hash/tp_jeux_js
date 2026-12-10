<?php
// Paramètres de connexion utilisés en local avec XAMPP.
// En hébergement, remplacer ces valeurs par celles fournies par le serveur.
$host = 'localhost';
$dbname = 'cyber_reflex';
$user = 'root';
$pass = '';

try {
    // PDO fournit la connexion utilisée par les requêtes des autres fichiers PHP.
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        // Une erreur SQL déclenche une exception plutôt que de rester silencieuse.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Les résultats sont accessibles par le nom de leurs colonnes.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    // Arrêter l'exécution si la base de données est inaccessible.
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}