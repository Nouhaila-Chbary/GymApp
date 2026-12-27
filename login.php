<?php
require_once('connexion.php');
session_start();
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req = $bdd->prepare("SELECT id, mot_de_passe FROM utilisateur WHERE email = ?");
    $req->execute([trim($_POST['email'] ?? '')]);
    $user = $req->fetch();

    if ($user && password_verify($_POST['mot_de_passe'] ?? '', $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['utilisateur_id'] = (int)$user['id'];
        header('Location: menu.html');
        exit();
    }
    $erreur = 'E-mail ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymApp - Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Connexion</h1>
        <p class="subtitle"><?php echo $erreur; ?></p>

        <form method="POST">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>

            <label for="mot_de_passe">Mot de passe :</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>

            <button type="submit" class="btn-submit">Se connecter</button>
        </form>
    </div>
</body>
</html>