<?php
session_start();


require_once "../config/db.php";
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php'); 
    exit;                          
}
require_once "../config/db.php";
$sql = "SELECT * FROM ouvrages";
$stmt = $conn->query($sql);
$ouvrages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des ouvrages</title>
</head>

<body>

    <h1>Liste des ouvrages</h1>
<a href="../logout.php">Déconnexion</a>
    <?php if (count($ouvrages) > 0): ?>

        <?php foreach ($ouvrages as $ouvrage): ?>

            <div>

                <h3>
                    <?= htmlspecialchars($ouvrage['titre']) ?>
                </h3>

                <p>
                    Auteur :
                    <?= htmlspecialchars($ouvrage['auteur']) ?>
                </p>

                <p>
                    ISBN :
                    <?= htmlspecialchars($ouvrage['isbn']) ?>
                </p>

                <p>
                    Nombre d'exemplaires :
                    <?= htmlspecialchars((string) $ouvrage['nbr_exemplaire']) ?>
                </p>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun ouvrage disponible.</p>

    <?php endif; ?>

</body>

</html>