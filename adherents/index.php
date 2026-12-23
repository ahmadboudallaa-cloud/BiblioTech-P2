<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php'); 
    exit;                          
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $sql = "INSERT INTO adherents (nom, prenom, email, tel, date_inscription)
        VALUES (:nom, :prenom, :email, :tel, CURDATE())";
          $stmt = $conn->prepare($sql);
        $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':tel' => $tel
    ]);
    header("Location: index.php");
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

<h2>Ajouter un adhérent</h2>

<form action="index.php" method="POST">

    <div>
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required>
    </div>

    <div>
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required>
    </div>

    <div>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div>
        <label for="tel">Téléphone :</label>
        <input type="text" id="tel" name="tel">
    </div>

    <button type="submit" name="ajouter">Ajouter</button>

</form>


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