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

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#080F1E] text-white flex items-center justify-center px-4 py-10"
      style="font-family: 'Inter', sans-serif;">

    <!-- Background decoration -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl"></div>
    </div>

    <main class="relative w-full max-w-md">

        <!-- Logo and heading -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-blue-600 flex items-center justify-center shadow-xl shadow-blue-600/20">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                </svg>
            </div>

            <h1 class="text-3xl font-extrabold tracking-tight">
                Médiathèque
            </h1>

            <p class="text-slate-400 mt-2 text-sm">
                Votre espace de gestion documentaire
            </p>

        </div>

        <!-- Login card -->
        <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-7 sm:p-8 shadow-2xl">

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-white">
                    Bienvenue !
                </h2>

                <p class="text-slate-400 text-sm mt-2">
                    Connectez-vous pour accéder à votre espace.
                </p>
            </div>

            <?php if ($erreur !== ''): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-xl mb-5 text-sm">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST" class="space-y-5">

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Entrez votre email"
                        required
                        class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3.5 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition duration-200"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Entrez votre mot de passe"
                        required
                        class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3.5 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition duration-200"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white font-semibold py-3.5 rounded-xl transition duration-200 shadow-lg shadow-blue-600/20 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-[#111C30]"
                >
                    Se connecter
                </button>

            </form>

        </div>

        <!-- Footer -->
        <footer class="text-center mt-7">
            <p class="text-slate-500 text-xs">
                © <?= date('Y') ?> Médiathèque. Tous droits réservés.
            </p>
        </footer>

    </main>

</body>
</html>
