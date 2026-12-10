// Variables qui décrivent l'état courant de la partie.
let score = 0;
let timeLeft = 30;
let isPlaying = false;
let activeIndex = -1;
let isTrap = false;

// Les identifiants permettent d'arrêter les minuteries à la fin de la partie.
let gameTimer = null;
let autoMoveTimer = null;

// Références aux éléments HTML que le jeu doit mettre à jour.
const cells = document.querySelectorAll('.cell');
const scoreDisplay = document.getElementById('score');
const timeDisplay = document.getElementById('time');
const startBtn = document.getElementById('start-btn');
const statusMsg = document.getElementById('status-msg');
const leaderboardBody = document.getElementById('leaderboard-body');

// Éléments utilisés pour afficher et fermer la fenêtre des règles.
const rulesBtn = document.getElementById('rules-btn');
const rulesModal = document.getElementById('rules-modal');
const closeRulesBtn = document.getElementById('close-rules-btn');
const startFromModalBtn = document.getElementById('start-from-modal-btn');

// Initialise une partie et lance son compte à rebours.
function startGame() {
    // Évite de démarrer plusieurs comptes à rebours en cas de clics répétés.
    if (isPlaying) return;

    score = 0;
    timeLeft = 30;
    isPlaying = true;
    scoreDisplay.textContent = score;
    timeDisplay.textContent = `${timeLeft}s`;
    startBtn.disabled = true;
    startBtn.classList.add('is-disabled');
    startBtn.textContent = 'Partie en cours...';
    statusMsg.textContent = 'Concentre-toi !';

    // La première cible apparaît immédiatement, sans attendre le premier délai.
    spawnNextTarget();

    gameTimer = setInterval(() => {
        timeLeft--;
        timeDisplay.textContent = `${timeLeft}s`;

        if (timeLeft <= 0) {
            endGame();
        }
    }, 1000);
}

// Choisit une case et y place soit une cible, soit un piège.
function spawnNextTarget() {
    if (!isPlaying) return;

    // L'ancienne minuterie et les anciens symboles ne doivent pas rester actifs.
    clearTimeout(autoMoveTimer);
    cells.forEach(cell => {
        cell.classList.remove('target', 'trap');
        cell.textContent = '';
    });

    // Choisit un index aléatoire différent de celui de l'élément précédent.
    let nextIndex;
    do {
        nextIndex = Math.floor(Math.random() * cells.length);
    } while (nextIndex === activeIndex);

    activeIndex = nextIndex;
    isTrap = Math.random() < 0.25;

    if (isTrap) {
        cells[activeIndex].classList.add('trap');
        cells[activeIndex].textContent = '✖';
        autoMoveTimer = setTimeout(spawnNextTarget, 1100);
    } else {
        cells[activeIndex].classList.add('target');
        cells[activeIndex].textContent = '⚡';

        // Les cibles changent plus vite lorsque la partie approche de sa fin.
        const speed = timeLeft < 10 ? 900 : 1400;
        autoMoveTimer = setTimeout(spawnNextTarget, speed);
    }
}

// Applique la règle correspondant à la case sur laquelle le joueur a cliqué.
function handleCellClick(index) {
    if (!isPlaying) return;

    if (index === activeIndex) {
        if (isTrap) {
            score = Math.max(0, score - 15);
            statusMsg.textContent = 'Aïe ! Piège (-15 pts)';
        } else {
            score += 10;
            statusMsg.textContent = 'Bien joué ! (+10 pts)';
        }

        scoreDisplay.textContent = score;
        // Un clic sur la case active déclenche l'apparition de l'élément suivant.
        spawnNextTarget();
    } else {
        // Le score est plafonné à zéro pour ne jamais devenir négatif.
        score = Math.max(0, score - 5);
        scoreDisplay.textContent = score;
        statusMsg.textContent = 'Raté ! (-5 pts)';
    }
}

// Arrête les minuteries, nettoie la grille et demande l'enregistrement du score.
function endGame() {
    isPlaying = false;
    clearInterval(gameTimer);
    clearTimeout(autoMoveTimer);

    cells.forEach(cell => {
        cell.classList.remove('target', 'trap');
        cell.textContent = '';
    });

    startBtn.disabled = false;
    startBtn.classList.remove('is-disabled');
    startBtn.textContent = 'Rejouer';
    statusMsg.textContent = `Temps écoulé ! Score final : ${score} pts. Sauvegarde...`;

    saveScore(score);
}

// Envoie le résultat à PHP et traite la réponse sans recharger la page.
function saveScore(finalScore) {
    fetch('save_score.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ score: finalScore })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusMsg.textContent = `Score de ${finalScore} pts enregistré !`;
            updateLeaderboardUI(data.leaderboard);
        } else {
            statusMsg.textContent = 'Erreur lors de la sauvegarde du score.';
        }
    })
    .catch(err => {
        console.error('Erreur réseau :', err);
        statusMsg.textContent = 'Impossible de contacter le serveur.';
    });
}

// Reconstruit le tableau avec les données de classement reçues du serveur.
function updateLeaderboardUI(leaderboard) {
    leaderboardBody.innerHTML = '';

    leaderboard.forEach((entry, index) => {
        const tr = document.createElement('tr');

        const tdRank = document.createElement('td');
        tdRank.textContent = index + 1;

        const tdUser = document.createElement('td');
        tdUser.textContent = entry.username;

        const tdScore = document.createElement('td');
        tdScore.className = 'score-column';
        tdScore.textContent = entry.best_score;

        tr.appendChild(tdRank);
        tr.appendChild(tdUser);
        tr.appendChild(tdScore);
        leaderboardBody.appendChild(tr);
    });
}

// Affiche les règles en retirant la classe qui masque la fenêtre.
function openRulesModal() {
    rulesModal.classList.remove('hidden');
}

// Masque la fenêtre des règles.
function closeRulesModal() {
    rulesModal.classList.add('hidden');
}

// La fenêtre peut se fermer avec ses boutons, le fond ou la touche Échap.
rulesBtn.addEventListener('click', openRulesModal);
closeRulesBtn.addEventListener('click', closeRulesModal);

rulesModal.addEventListener('click', (event) => {
    if (event.target === rulesModal) {
        closeRulesModal();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !rulesModal.classList.contains('hidden')) {
        closeRulesModal();
    }
});

// Ce bouton ferme les règles avant de lancer une nouvelle partie.
startFromModalBtn.addEventListener('click', () => {
    closeRulesModal();
    if (!isPlaying) {
        startGame();
    }
});

// Relie le bouton de départ et chaque case aux fonctions de jeu correspondantes.
startBtn.addEventListener('click', startGame);

cells.forEach((cell, index) => {
    cell.addEventListener('click', () => handleCellClick(index));
});
