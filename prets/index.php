<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php'); 
    exit;                          
}
require_once "../config/db.php";

$sql = "SELECT * FROM prets";
$stmt = $conn->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des prets</title>
</head>

<body>

    <h1>Liste des prets</h1>
<a href="../logout.php">Déconnexion</a>
    <?php if (count($prets) > 0): ?>

        <?php foreach ($prets as $pret): ?>

            <div>

                <h3>
                    <?= htmlspecialchars($pret['titre']) ?>
                </h3>

                <p>
                    Auteur :
                    <?= htmlspecialchars($pret['auteur']) ?>
                </p>

                <p>
                    ISBN :
                    <?= htmlspecialchars($pret['isbn']) ?>
                </p>

                <p>
                    Nombre d'exemplaires :
                    <?= htmlspecialchars((string) $pret['nbr_exemplaire']) ?>
                </p>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Aucun ouvrage disponible.</p>

    <?php endif; ?>

</body>

</html>