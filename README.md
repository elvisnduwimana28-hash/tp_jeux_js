# ⚡ Cyber Reflex

Jeu d'adresse et de réflexes visuels développé en **JavaScript natif**, **PHP** et **MySQL**, sans framework backend ni bibliothèque JavaScript. L'interface utilise une feuille de style CSS simple et responsive.

## 🎮 Règles du jeu
* **Durée :** 30 secondes par manche.
* **Cible Cyan (`⚡`) :** `+10 points`. Se déplace automatiquement si le joueur tarde trop.
* **Piège Rouge (`✖`) :** `-15 points` en cas de clic. Disparaît automatiquement après 1,1s.
* **Case vide :** `-5 points` (pénalité anti-spam).
* **Accélération :** À partir de 10 secondes restantes, la cadence augmente.

## 🛠️ Installation locale (XAMPP)
1. Placer le dossier `cyber-reflex` dans `C:\xampp\htdocs\`.
2. Démarrer **Apache** et **MySQL** dans le panneau de contrôle XAMPP.
3. Ouvrir `http://localhost/phpmyadmin` et importer le fichier `database.sql`.
4. Accéder au jeu via `http://localhost/cyber-reflex`.

## Organisation des fichiers
* `auth.php` gère la création de compte et la connexion.
* `db.php` centralise la connexion à MySQL.
* `index.php` affiche la grille, les règles et le classement.
* `game.js` contient les règles et le déroulement du jeu dans le navigateur.
* `save_score.php` vérifie et enregistre le score reçu en JSON, puis renvoie le classement.
* `logout.php` ferme la session de l'utilisateur.
* `styles.css` regroupe les styles de la page de connexion et du jeu.
* `database.sql` crée les tables des utilisateurs et des scores.

## Fonctionnement d'une partie
Le joueur commence une partie dans le navigateur. À la fin du compte à rebours, `game.js` envoie le score à `save_score.php` avec `fetch`. PHP l'enregistre en base de données et renvoie le classement, que JavaScript actualise sans recharger la page.