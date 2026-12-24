<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php'); 
    exit;                          
}
require_once "../config/db.php";

$sql = "select ouvrages.titre , adherents.nom , adherents.prenom , date_sortie , date_retour_prevue from prets 
inner join ouvrages on ouvrages.id = prets.id_ouvrage 
inner join adherents on adherents.id_adherent = prets.id_adherent;";
$stmt = $conn->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des prêts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-[#080F1E] text-white h-screen overflow-hidden">

<div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
     <aside class="fixed top-0 left-0 w-64 h-screen bg-[#111C30] border-r border-slate-800 p-6 hidden md:flex flex-col z-50">
            <h1 class="text-2xl font-extrabold mb-10">
                <span class="text-blue-500">Medi</span>Tech
            </h1>

            <p class="text-xs uppercase tracking-widest text-slate-500 mb-4">Menu principal</p>

            <nav class="space-y-2">
                <a href="../dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white">
                    <span>⌂</span> Dashboard
                </a>
                <a href="../ouvrages/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white">
                    <span>▤</span> Ouvrages
                </a>
                <a href="../adherents/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white">
                    <span>♙</span> Adhérents
                </a>
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold">
                    <span>⇄</span> Prêts
                </a>
            </nav>

            <div class="mt-auto pt-6 border-t border-slate-800">
                <a href="../logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10">
                    <span>↪</span> Déconnexion
                </a>
            </div>
        </aside>

        <!-- Main content -->


        <main class="ml-64 w-[calc(100%-16rem)] h-screen overflow-y-auto p-6 md:p-10">

            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
                <div>
                    <p class="text-blue-400 text-sm font-semibold mb-2">GESTION DE LA MÉDIATHÈQUE</p>
                    <h2 class="text-3xl font-bold">Liste des prêts</h2>
                    <p class="text-slate-400 mt-2">Consultez les emprunts des adhérents.</p>
                </div>

                <div class="bg-[#111C30] border border-slate-800 rounded-xl px-5 py-3">
                    <span class="text-slate-400 text-sm">Total des prêts</span>
                    <p class="text-2xl font-bold text-blue-400">
                        <?= count($prets) ?>
                    </p>
                </div>
            </header>

            <section class="bg-[#111C30] border border-slate-800 rounded-2xl overflow-hidden">

                <div class="p-6 border-b border-slate-800">
                    <h3 class="text-lg font-semibold">Tous les prêts</h3>
                    <p class="text-sm text-slate-400 mt-1">Détails des ouvrages empruntés et des adhérents.</p>
                </div>

                <?php if (count($prets) > 0): ?>

                    <div class="divide-y divide-slate-800">

                        <?php foreach ($prets as $pret): ?>

                            <div class="p-6 hover:bg-[#17243A] transition">

                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                                    <div>
                                        <h3 class="text-lg font-semibold text-white mb-2">
                                            <?= htmlspecialchars($pret['titre']) ?>
                                        </h3>

                                        <p class="text-sm text-slate-400">
                                            Adhérent :
                                            <span class="text-slate-200 font-medium">
                                                <?= htmlspecialchars($pret['nom'] . " " . $pret['prenom']) ?>
                                            </span>
                                        </p>
                                    </div>

                                    <div class="flex flex-wrap gap-8">

                                        <div>
                                            <p class="text-xs text-slate-500 mb-1">Date de sortie</p>
                                            <p class="text-sm font-medium text-slate-200">
                                                <?= htmlspecialchars($pret['date_sortie']) ?>
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-slate-500 mb-1">Retour prévu</p>
                                            <p class="text-sm font-medium text-blue-400">
                                                <?= htmlspecialchars((string) $pret['date_retour_prevue']) ?>
                                            </p>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="py-16 text-center">
                        <div class="text-4xl mb-4">📚</div>
                        <h3 class="text-lg font-semibold text-white">Aucun prêt disponible</h3>
                        <p class="text-sm text-slate-400 mt-2">Les prêts apparaîtront ici une fois enregistrés.</p>
                    </div>

                <?php endif; ?>

            </section>

            <p class="text-center text-slate-600 text-xs mt-8">
                MediTech © 2026 — Gestion de médiathèque
            </p>

        </main>
    </div>

</body>
</html>
