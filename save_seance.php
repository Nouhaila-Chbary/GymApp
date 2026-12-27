<?php
require_once('connexion.php');
session_start();

if (empty($_SESSION['utilisateur_id'])) {
    header("Location: index.html");
    exit();
}

if (
    !empty($_POST['groupe']) && is_array($_POST['groupe']) &&
    !empty($_POST['exercice']) && is_array($_POST['exercice']) &&
    !empty($_POST['series']) && is_array($_POST['series']) &&
    !empty($_POST['reps']) && is_array($_POST['reps']) &&
    isset($_POST['poids_exo']) && is_array($_POST['poids_exo'])
) {
    $groupes = $_POST['groupe'];
    $exercices = $_POST['exercice'];
    $series = $_POST['series'];
    $reps = $_POST['reps'];
    $poids = $_POST['poids_exo'];

    $count = min(
        count($groupes),
        count($exercices),
        count($series),
        count($reps),
        count($poids)
    );

       $req = $bdd->prepare("
        INSERT INTO seance (groupe, exercice, series, reps, poids_exo, utilisateur_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    for ($i = 0; $i < $count; $i++) {
        $grp = trim((string)$groupes[$i]);
        $exo = trim((string)$exercices[$i]);
        $nbSeries = (int)$series[$i];
        $nbReps = (int)$reps[$i];
        $poidsExo = (float)$poids[$i];

        if ($grp !== '' && $exo !== '' && $nbSeries > 0 && $nbReps > 0 && $poidsExo >= 0) {
            $req->execute([
                $grp,
                $exo,
                $nbSeries,
                $nbReps,
                $poidsExo,
                $_SESSION['utilisateur_id']
            ]);
        }
    }
}

header("Location: progression.php");
exit();
?>