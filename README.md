# ⚡ GymApp

Application web de suivi de musculation : chaque utilisateur enregistre ses séances et consulte ses records personnels.

## Objectif

Offrir un moyen simple de noter ses entraînements et de suivre sa progression. Ce projet personnel m'a permis de pratiquer PHP, MySQL et la gestion des sessions.

## Fonctionnalités

- Inscription en deux étapes, connexion et déconnexion
- Enregistrement de plusieurs exercices par séance
- Records par exercice (poids et répétitions maximaux)
- Historique des 15 dernières entrées, avec suppression
- Données séparées pour chaque utilisateur
- Mots de passe hachés et requêtes préparées (PDO)

## Technologies

PHP · MySQL / MariaDB · HTML · CSS · JavaScript · XAMPP

## Installation

1. Installer [XAMPP](https://www.apachefriends.org/) (PHP 8 ou plus).
2. Cloner le projet dans le dossier `htdocs` :
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Nouhaila-Chbary/GymApp.git
   ```
3. Démarrer Apache et MySQL.
4. Dans phpMyAdmin, créer une base `gymapp`, puis y importer `database.sql`.
5. Ouvrir http://localhost/GymApp/index.html

La configuration dans `connexion.php` (utilisateur `root` sans mot de passe) est prévue uniquement pour un usage local.

## Captures d'écran

### Inscription
![Inscription, étape 1](screenshots/inscription.png)
![Inscription, étape 2](screenshots/profil.png)

### Connexion
![Connexion](screenshots/connexion.png)

### Menu
![Menu](screenshots/menu.png)

### Nouvelle séance
![Nouvelle séance](screenshots/seance.png)

### Records et historique
![Records](screenshots/records.png)

## Améliorations possibles

- Protéger aussi les pages `menu.html` et `seance.html`
- Ajouter une protection CSRF aux formulaires
- Afficher des graphiques de progression

## Auteure

**Nouhaila Chbary**, étudiante en 3ème année de génie informatique à l'EMSI