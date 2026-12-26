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

        * {
            scrollbar-width: thin;
            scrollbar-color: #334155 #080F1E;
        }
    </style>
</head>

<body class="bg-[#080F1E] text-white min-h-screen">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 w-64 h-screen bg-[#0D1729] border-r border-slate-800/80 p-5 hidden md:flex flex-col z-50">

        <!-- Logo -->
        <div class="px-3 py-6 border-b border-slate-800/80">
            <h1 class="text-2xl font-extrabold tracking-tight">
                Medi<span class="text-blue-500">Tech</span>
            </h1>
            <p class="text-xs text-slate-500 mt-2 tracking-wide">
                Gestion de médiathèque
            </p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-2 py-8 space-y-2">

            <p class="text-[10px] uppercase tracking-[2px] text-slate-500 font-bold px-3 mb-5">
                Menu principal
            </p>

            <a href="../dashboard.php"
               class="flex items-center gap-3 px-4 py-3.5 rounded-xl bg-blue-600/15 border border-blue-500/20 text-blue-400 font-semibold transition">
                <span class="text-xl">▦</span>
                Dashboard
            </a>

            <a href="ouvrages/index.php"
               class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                <span class="text-xl">▤</span>
                Ouvrages
            </a>

            <a href="adherents/index.php"
               class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                <span class="text-xl">♙</span>
                Adhérents
            </a>

            <a href="prets/index.php"
               class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                <span class="text-xl">⇄</span>
                Prêts
            </a>

        </nav>

        <!-- Déconnexion -->
        <div class="p-2 border-t border-slate-800/80 pt-5">
            <a href="logout.php"
               class="flex items-center gap-3 px-4 py-3.5 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                <span class="text-xl">↪</span>
                Déconnexion
            </a>
        </div>

    </aside>

    <!-- Main content -->
    <main class="md:ml-64 w-full md:w-[calc(100%-16rem)] min-h-screen p-5 md:p-10 lg:p-12">

        <!-- Header -->
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 mb-12">

            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <p class="text-xs font-semibold uppercase tracking-widest text-blue-400">
                        Espace de gestion
                    </p>
                </div>

                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                    Dashboard
                </h2>

                <p class="text-slate-400 mt-3 text-sm md:text-base">
                    Bienvenue dans votre espace. Voici un aperçu de votre médiathèque.
                </p>
            </div>

            <div class="bg-[#111C30] border border-slate-800 rounded-2xl px-5 py-4 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-xl">
                    ♙
                </div>
                <div>
                    <p class="text-xs text-slate-500">Espace administrateur</p>
                    <p class="font-semibold text-white mt-1">Administration</p>
                </div>
            </div>

        </header>

        <!-- Statistics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-14">

            <!-- Ouvrages -->
            <div class="bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-blue-500/40 transition duration-300">
                <div class="flex items-center justify-between mb-7">
                    <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-400 text-2xl">
                        ▤
                    </div>
                    <span class="text-[11px] font-semibold text-blue-400 bg-blue-500/10 px-3 py-1.5 rounded-full">
                        Collection
                    </span>
                </div>

                <p class="text-slate-400 text-sm font-medium">Total des ouvrages</p>
                <h3 class="text-4xl font-bold mt-3 tracking-tight">—</h3>
                <p class="text-xs text-slate-500 mt-3">Ouvrages enregistrés</p>
            </div>

            <!-- Adhérents -->
            <div class="bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-purple-500/40 transition duration-300">
                <div class="flex items-center justify-between mb-7">
                    <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center text-purple-400 text-2xl">
                        ♙
                    </div>
                    <span class="text-[11px] font-semibold text-purple-400 bg-purple-500/10 px-3 py-1.5 rounded-full">
                        Membres
                    </span>
                </div>

                <p class="text-slate-400 text-sm font-medium">Total des adhérents</p>
                <h3 class="text-4xl font-bold mt-3 tracking-tight">—</h3>
                <p class="text-xs text-slate-500 mt-3">Membres inscrits</p>
            </div>

            <!-- Prêts -->
            <div class="bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-amber-500/40 transition duration-300 sm:col-span-2 xl:col-span-1">
                <div class="flex items-center justify-between mb-7">
                    <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center text-amber-400 text-2xl">
                        ⇄
                    </div>
                    <span class="text-[11px] font-semibold text-amber-400 bg-amber-500/10 px-3 py-1.5 rounded-full">
                        Activité
                    </span>
                </div>

                <p class="text-slate-400 text-sm font-medium">Total des prêts</p>
                <h3 class="text-4xl font-bold mt-3 tracking-tight">—</h3>
                <p class="text-xs text-slate-500 mt-3">Emprunts enregistrés</p>
            </div>

        </section>

        <!-- Quick access -->
        <section>

            <div class="mb-7">
                <p class="text-xs text-blue-400 uppercase tracking-widest font-bold mb-2">
                    Navigation
                </p>
                <h3 class="text-2xl font-bold">Accès rapide</h3>
                <p class="text-sm text-slate-400 mt-2">
                    Gérez facilement les différentes parties de votre médiathèque.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                <!-- Ouvrages -->
                <a href="ouvrages/index.php"
                   class="group bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-blue-500/50 hover:bg-[#14223A] transition duration-300">

                    <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-400 text-2xl mb-6 group-hover:bg-blue-500/20 transition">
                        ▤
                    </div>

                    <h4 class="text-lg font-bold group-hover:text-blue-400 transition">
                        Gérer les ouvrages
                    </h4>

                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        Ajouter, consulter et modifier les ouvrages.
                    </p>

                    <div class="flex items-center justify-between mt-7">
                        <span class="text-sm text-blue-400 font-semibold">Accéder</span>
                        <span class="text-blue-400 group-hover:translate-x-1 transition">→</span>
                    </div>
                </a>

                <!-- Adhérents -->
                <a href="adherents/index.php"
                   class="group bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-purple-500/50 hover:bg-[#191C38] transition duration-300">

                    <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center text-purple-400 text-2xl mb-6 group-hover:bg-purple-500/20 transition">
                        ♙
                    </div>

                    <h4 class="text-lg font-bold group-hover:text-purple-400 transition">
                        Gérer les adhérents
                    </h4>

                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        Consulter et gérer les membres inscrits.
                    </p>

                    <div class="flex items-center justify-between mt-7">
                        <span class="text-sm text-purple-400 font-semibold">Accéder</span>
                        <span class="text-purple-400 group-hover:translate-x-1 transition">→</span>
                    </div>
                </a>

                <!-- Prêts -->
                <a href="prets/index.php"
                   class="group bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-amber-500/50 hover:bg-[#292317] transition duration-300">

                    <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center text-amber-400 text-2xl mb-6 group-hover:bg-amber-500/20 transition">
                        ⇄
                    </div>

                    <h4 class="text-lg font-bold group-hover:text-amber-400 transition">
                        Gérer les prêts
                    </h4>

                    <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                        Suivre les emprunts et les retours.
                    </p>

                    <div class="flex items-center justify-between mt-7">
                        <span class="text-sm text-amber-400 font-semibold">Accéder</span>
                        <span class="text-amber-400 group-hover:translate-x-1 transition">→</span>
                    </div>
                </a>

            </div>
        </section>

        <footer class="border-t border-slate-800/70 mt-16 pt-6 pb-3">
            <p class="text-xs text-slate-500 text-center">
                MediTech — Gestion de médiathèque
            </p>
        </footer>

    </main>
</div>

</body>
</html>
