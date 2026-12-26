<?php
session_start();
require_once "../config/db.php";
require_once "../config/functions.php";

try{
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
$stmt = $conn->prepare($sql);
$stmt->execute();
$adherents = $stmt->fetchAll(PDO::FETCH_ASSOC);
}catch (PDOException $e) {

    enregistrerErreur($e);

    $message = "Une erreur est survenue. Veuillez réessayer.";

}


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Liste des adhérents</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #080F1E;
        }
    </style>
</head>
<body class="bg-[#080F1E] text-white h-screen overflow-hidden">
<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
     <aside class="fixed top-0 left-0 w-64 h-screen bg-[#111C30] border-r border-slate-800 p-6 hidden md:flex flex-col z-50">
        <div class="px-6 py-7 border-b border-slate-800">
            <h1 class="text-2xl font-extrabold">
                Medi<span class="text-blue-500">Tech</span>
            </h1>
            <p class="text-xs text-slate-400 mt-2">Gestion de médiathèque</p>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2">

            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold px-3 mb-4">
                Menu principal
            </p>

            <a href="../dashboard.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>▦</span> Dashboard
            </a>

            <a href="../ouvrages/index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>▤</span> Ouvrages
            </a>

            <a href="index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-medium">
                <span>♙</span> Adhérents
            </a>

            <a href="../prets/index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>⇄</span> Prêts
            </a>

        </nav>

        <div class="p-4 border-t border-slate-800">
            <a href="../logout.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                <span>↪</span> Déconnexion
            </a>
        </div>

    </aside>

    <!-- Main content -->
<main class="ml-64 w-[calc(100%-16rem)] h-screen overflow-y-auto p-6 md:p-10">
    <!-- Header -->
        <header class="mb-10">
            <p class="text-sm text-slate-400 mb-2">Gestion des membres</p>
            <h2 class="text-3xl font-bold">Adhérents</h2>
            <p class="text-slate-400 mt-2">
                Ajouter et consulter les adhérents de votre médiathèque.
            </p>
        </header>

        <!-- Formulaire -->
        <section class="bg-[#111C30] border border-slate-800 rounded-2xl p-7 mb-8">

            <div class="mb-6">
                <h3 class="text-xl font-bold">Ajouter un adhérent</h3>
                <p class="text-sm text-slate-400 mt-1">
                    Remplissez les informations du nouvel adhérent.
                </p>
            </div>

            <form action="index.php" method="POST">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="nom" class="block text-sm font-medium text-slate-300 mb-2">
                            Nom
                        </label>
                        <input type="text" id="nom" name="nom" required
                               placeholder="Nom de famille"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label for="prenom" class="block text-sm font-medium text-slate-300 mb-2">
                            Prénom
                        </label>
                        <input type="text" id="prenom" name="prenom" required
                               placeholder="Prénom"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300 mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" required
                               placeholder="exemple@email.com"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label for="tel" class="block text-sm font-medium text-slate-300 mb-2">
                            Téléphone
                        </label>
                        <input type="text" id="tel" name="tel"
                               placeholder="06XXXXXXXX"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                </div>

                <div class="mt-6">
                    <button type="submit" name="ajouter"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition shadow-lg shadow-blue-600/20">
                        + Ajouter l'adhérent
                    </button>
                </div>

            </form>
        </section>

        <!-- Liste des adhérents -->
        <section>

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold">Liste des adhérents</h3>
                    <p class="text-sm text-slate-400 mt-1">
                        Consultez les informations des membres inscrits.
                    </p>
                </div>

                <span class="bg-blue-500/10 text-blue-400 px-4 py-2 rounded-xl text-sm font-medium">
                    <?= count($adherents) ?> adhérents
                </span>
            </div>

            <?php if (count($adherents) > 0): ?>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    <?php foreach ($adherents as $adherent): ?>

                        <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-6 hover:border-blue-500/50 transition">

                            <div class="flex items-center gap-4 mb-5">

                                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-xl font-bold">
                                    <?= strtoupper(substr($adherent['prenom'], 0, 1)) ?>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-lg">
                                        <?= htmlspecialchars($adherent['nom'] . " " . $adherent['prenom']) ?>
                                    </h3>

                                    <span class="text-xs text-slate-400">
                                        Adhérent
                                    </span>
                                </div>

                            </div>

                            <div class="space-y-3 text-sm">

                                <p class="text-slate-400 break-all">
                                    <span class="text-slate-500">Email :</span>
                                    <?= htmlspecialchars($adherent['email']) ?>
                                </p>

                                <p class="text-slate-400">
                                    <span class="text-slate-500">Téléphone :</span>
                                    <?= htmlspecialchars($adherent['tel']) ?>
                                </p>

                                <p class="text-slate-400">
                                    <span class="text-slate-500">Inscription :</span>
                                    <?= htmlspecialchars((string) $adherent['date_inscription']) ?>
                                </p>

                            </div>

                            <div class="border-t border-slate-800 mt-5 pt-4 flex items-center justify-between">

                                <span class="text-xs text-slate-400">Statut</span>

                                <?php if ($adherent['statut'] === 'actif'): ?>
                                    <span class="bg-green-500/10 text-green-400 px-3 py-1 rounded-full text-xs font-medium">
                                        Actif
                                    </span>
                                <?php else: ?>
                                    <span class="bg-red-500/10 text-red-400 px-3 py-1 rounded-full text-xs font-medium">
                                        Suspendu
                                    </span>
                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-10 text-center">
                    <p class="text-slate-400">Aucun adhérent disponible.</p>
                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>