<?php
require_once('connexion.php');
session_start();

if (empty($_SESSION['utilisateur_id'])) {
    header("Location: index.html");
    exit();
}
$userId = $_SESSION['utilisateur_id'];

// Suppression d'une de ses propres entrées
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del = $bdd->prepare("DELETE FROM seance WHERE id = ? AND utilisateur_id = ?");
    $del->execute([(int)$_POST['delete_id'], $userId]);
    header("Location: progression.php");
    exit();
}

// 1. Records de l'utilisateur connecté
$reqRecords = $bdd->prepare("
    SELECT groupe, exercice, MAX(poids_exo) AS poids_max, MAX(reps) AS reps_max
    FROM seance
    WHERE utilisateur_id = ?
    GROUP BY exercice, groupe
    ORDER BY poids_max DESC
");
$reqRecords->execute([$userId]);
$records = $reqRecords->fetchAll();

// 2. Ses 15 dernières entrées
$reqHisto = $bdd->prepare("
    SELECT id, groupe, exercice, series, reps, poids_exo, date_enregistrement
    FROM seance
    WHERE utilisateur_id = ?
    ORDER BY date_enregistrement DESC, id DESC
    LIMIT 15
");
$reqHisto->execute([$userId]);
$historique = $reqHisto->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymApp - Mes Records & Historique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-top">

    <nav class="navbar">
        <div class="logo">⚡ GYMAPP</div>
        <div class="nav-links">
            <a href="seance.html">🏋️‍♂️ Ma Séance</a>
            <a href="progression.php" class="active">🏆 Mes Records</a>
            <a href="logout.php">🚪 Déconnexion</a>
        </div>
    </nav>

    <div class="container">
        <h1>🏆 Mes Records (PR)</h1>
        <p class="subtitle">Tes meilleures performances par exercice</p>

        <?php if (empty($records)): ?>
            <p style="text-align: center; color: #64748b; margin: 20px 0;">Aucun record enregistré pour le moment.</p>
        <?php else: ?>
            <?php foreach ($records as $record): ?>
                <div class="exercice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="color: #38bdf8; font-size: 1.1rem;"><?php echo htmlspecialchars($record['exercice']); ?></h3>
                        <small style="color: #94a3b8;"><?php echo htmlspecialchars($record['groupe']); ?></small>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 1.4rem; font-weight: 700; color: #fff;">
                            <?php echo htmlspecialchars((string)(float)$record['poids_max']); ?> kg
                        </span><br>
                        <small style="color: #38bdf8;"><?php echo (int)$record['reps_max']; ?> réps max</small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <hr style="border: 0; border-top: 1px solid #334155; margin: 30px 0;">

        <h2 style="font-size: 1.3rem; margin-bottom: 15px; text-align: center;">📅 Historique des séances</h2>

        <?php if (!empty($historique)): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #334155; color: #94a3b8;">
                            <th style="padding: 10px;">Exercice</th>
                            <th style="padding: 10px;">Séries × Réps</th>
                            <th style="padding: 10px;">Poids</th>
                            <th style="padding: 10px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historique as $ligne): ?>
                            <tr style="border-bottom: 1px solid #334155;">
                                <td style="padding: 10px;">
                                    <strong><?php echo htmlspecialchars($ligne['exercice']); ?></strong><br>
                                    <small style="color: #64748b;"><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($ligne['date_enregistrement']))); ?></small>
                                </td>
                                <td style="padding: 10px;"><?php echo (int)$ligne['series'] . ' × ' . (int)$ligne['reps']; ?></td>
                                <td style="padding: 10px; color: #38bdf8; font-weight: 600;"><?php echo htmlspecialchars((string)(float)$ligne['poids_exo']); ?> kg</td>
                                <td style="padding: 10px;">
                                    <form method="POST" action="progression.php" onsubmit="return confirm('Supprimer cette ligne ?');" style="display: inline;">
                                        <input type="hidden" name="delete_id" value="<?php echo (int)$ligne['id']; ?>">
                                        <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-weight: bold; font-size: 1rem;">✕</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #64748b; margin: 15px 0;">Aucune séance dans l'historique.</p>
        <?php endif; ?>
    </div>

</body>
</html>