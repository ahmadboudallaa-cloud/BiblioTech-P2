<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: index.php'); 
    exit;                          
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="ouvrages/index.php">Ouvrages</a>
<a href="adherents/index.php">Adhérents</a>
<a href="prets/index.php">Prêts</a>
<a href="logout.php">Déconnexion</a>
</body>
</html>