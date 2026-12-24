<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: index.php'); 
    exit;                          
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Médiathèque</title>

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

        <!-- Logo -->
        <div class="px-6 py-7 border-b border-slate-800">
            <h1 class="text-2xl font-extrabold text-white">
                Medi<span class="text-blue-500">Tech</span>
            </h1>
            <p class="text-xs text-slate-400 mt-2">Gestion de médiathèque</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-8 space-y-2">

            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold px-3 mb-4">
                Menu principal
            </p>

            <a href="../dashboard.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-medium">
                <span>▦</span>
                Dashboard
            </a>

            <a href="ouvrages/index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>▤</span>
                Ouvrages
            </a>

            <a href="adherents/index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>♙</span>
                Adhérents
            </a>

            <a href="prets/index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <span>⇄</span>
                Prêts
            </a>

        </nav>

        <!-- Déconnexion -->
        <div class="p-4 border-t border-slate-800">
            <a href="logout.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                <span>↪</span>
                Déconnexion
            </a>
        </div>

    </aside>


    <!-- Main content -->
<main class="ml-64 w-[calc(100%-16rem)] h-screen overflow-y-auto p-6 md:p-10">

        <!-- Header -->
        <header class="flex items-center justify-between mb-10">
            <div>
                <p class="text-sm text-slate-400 mb-2">Bienvenue dans votre espace</p>
                <h2 class="text-3xl font-bold">Dashboard</h2>
                <p class="text-slate-400 mt-2">
                    Voici un aperçu de votre médiathèque.
                </p>
            </div>

            <div class="bg-[#111C30] border border-slate-800 rounded-xl px-5 py-3">
                <p class="text-sm text-slate-400">Espace administrateur</p>
                <p class="font-semibold text-white">Administration</p>
            </div>
        </header>


        <!-- Statistics -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            <!-- Ouvrages -->
            <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-400 text-2xl">
                        ▤
                    </div>
                    <span class="text-xs text-blue-400 bg-blue-500/10 px-3 py-1 rounded-full">
                        Collection
                    </span>
                </div>
                <p class="text-slate-400 text-sm">Total des ouvrages</p>
                <h3 class="text-3xl font-bold mt-2">—</h3>
            </div>

            <!-- Adhérents -->
            <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center text-purple-400 text-2xl">
                        ♙
                    </div>
                    <span class="text-xs text-purple-400 bg-purple-500/10 px-3 py-1 rounded-full">
                        Membres
                    </span>
                </div>
                <p class="text-slate-400 text-sm">Total des adhérents</p>
                <h3 class="text-3xl font-bold mt-2">—</h3>
            </div>

            <!-- Prêts -->
            <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center text-amber-400 text-2xl">
                        ⇄
                    </div>
                    <span class="text-xs text-amber-400 bg-amber-500/10 px-3 py-1 rounded-full">
                        Activité
                    </span>
                </div>
                <p class="text-slate-400 text-sm">Total des prêts</p>
                <h3 class="text-3xl font-bold mt-2">—</h3>
            </div>

        </section>


        <!-- Quick access -->
        <section>
            <div class="mb-6">
                <h3 class="text-xl font-bold">Accès rapide</h3>
                <p class="text-sm text-slate-400 mt-1">
                    Gérez facilement les différentes parties de votre médiathèque.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <a href="ouvrages/index.php"
                   class="bg-[#111C30] border border-slate-800 rounded-2xl p-6 hover:border-blue-500 transition group">
                    <h4 class="text-lg font-semibold group-hover:text-blue-400 transition">
                        Gérer les ouvrages
                    </h4>
                    <p class="text-sm text-slate-400 mt-2">
                        Ajouter, consulter et modifier les ouvrages.
                    </p>
                    <p class="text-blue-400 text-sm mt-5">Accéder →</p>
                </a>

                <a href="adherents/index.php"
                   class="bg-[#111C30] border border-slate-800 rounded-2xl p-6 hover:border-blue-500 transition group">
                    <h4 class="text-lg font-semibold group-hover:text-blue-400 transition">
                        Gérer les adhérents
                    </h4>
                    <p class="text-sm text-slate-400 mt-2">
                        Consulter et gérer les membres inscrits.
                    </p>
                    <p class="text-blue-400 text-sm mt-5">Accéder →</p>
                </a>

                <a href="prets/index.php"
                   class="bg-[#111C30] border border-slate-800 rounded-2xl p-6 hover:border-blue-500 transition group">
                    <h4 class="text-lg font-semibold group-hover:text-blue-400 transition">
                        Gérer les prêts
                    </h4>
                    <p class="text-sm text-slate-400 mt-2">
                        Suivre les emprunts et les retours.
                    </p>
                    <p class="text-blue-400 text-sm mt-5">Accéder →</p>
                </a>

            </div>
        </section>

    </main>
</div>

</body>
</html>