<?php
session_start();
require_once('connexion.php');

if (
    isset(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['email'],
        $_POST['mot_de_passe'],
        $_POST['date_naissance'],
        $_POST['taille'],
        $_POST['poids'],
        $_POST['genre']
    )
) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mot_de_passe_hash = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $date_naissance = $_POST['date_naissance'];
    $taille = intval($_POST['taille']);
    $poids = floatval($_POST['poids']);
    $genre = $_POST['genre'];

    if ($nom !== '' && $prenom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $req = $bdd->prepare("
            INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, date_naissance, taille, poids, genre)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
               try {
            $req->execute([
                $nom, $prenom, $email, $mot_de_passe_hash,
                $date_naissance, $taille, $poids, $genre
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                                die('<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymApp - E-mail déjà utilisé</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="text-align: center;">
        <h1>Oups ! 😅</h1>
        <p class="subtitle">Cet e-mail est déjà utilisé.</p>
        <a href="login.php" style="text-decoration: none;">
            <button type="button" class="btn-submit">Se connecter</button>
        </a>
        <p style="margin-top: 15px;">
            <a href="index.html" style="color: #94a3b8;">Utiliser un autre e-mail</a>
        </p>
    </div>
</body>
</html>');
            }
            throw $e;
        }

               session_regenerate_id(true);
        $_SESSION['utilisateur_id'] = (int)$bdd->lastInsertId();

        header('Location: seance.html');
        exit();
    }
}

header('Location: index.html');
exit();
?>