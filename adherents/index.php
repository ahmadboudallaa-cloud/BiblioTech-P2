<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php'); 
    exit;                          
}
$sql = "SELECT * FROM adherents";
$stmt = $conn->query($sql);
$adherents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
 
    <title>Liste des adherents</title>
</head>

<body>

    <h1>Liste des adherents</h1>
<a href="../logout.php">Déconnexion</a>
    <?php if (count($adherents) > 0): ?>

        <?php foreach ($adherents as $adherent): ?>

            <div>

                <h3 class="text-red-500">  
                   Nom complet : <?= htmlspecialchars($adherent['nom'] . " " . $adherent['prenom']) ?>
                </h3>

                <p>
                    email :
                    <?= htmlspecialchars($adherent['email']) ?>
                </p>

                <p>
                    tel :
                    <?= htmlspecialchars($adherent['tel']) ?>
                </p>

                <p>
                    date_inscription :
                    <?= htmlspecialchars((string) $adherent['date_inscription']) ?>
                </p>
                
 <p>
                    status :
                    <?= htmlspecialchars((string) $adherent['statut']) ?>
                </p>
                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun adherents disponible.</p>

    <?php endif; ?>
    

</body>

</html>