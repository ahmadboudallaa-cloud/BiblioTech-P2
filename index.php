<?php


session_start();
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: dashboard.php');
    exit;
}

require_once "config/db.php";
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $email =trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('select id_utilisateur,nom , prenom, mot_de_passe from utilisateurs where email =  ?');

    $stmt->execute([$email]);

    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify($password, $utilisateur['mot_de_passe'])) {

        session_regenerate_id(true);

        $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
        

        header("Location: dashboard.php");
        exit;

    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}



?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Médiathèque</title>
</head>
<body>

    <h1>Connexion à la Médiathèque</h1>

   <?php if ($erreur !== ''): ?>
            <!-- htmlspecialchars() protège contre les failles XSS -->
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>
    <form action="index.php" method="POST">

        <div>
            <label for="email">Email :</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Entrez votre email"
                required
            >
        </div>

        <br>
    

        <div>
            <label for="password">Mot de passe :</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Entrez votre mot de passe"
                required
            >
        </div>

        <br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>
