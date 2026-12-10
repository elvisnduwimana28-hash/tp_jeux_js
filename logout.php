<?php
// La déconnexion invalide la session courante.
session_start();
session_destroy();

// Retour à la page d'authentification après la fermeture de session.
header('Location: auth.php');
exit;