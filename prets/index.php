<?php
session_start();

require_once "../config/db.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php');
    exit;
}


$sql = "SELECT id, titre FROM ouvrages";
$stmt = $conn->query($sql);
$ouvrages = $stmt->fetchAll(PDO::FETCH_ASSOC);


$sql = "SELECT id_adherent, nom, prenom FROM adherents";
$stmt = $conn->query($sql);
$adherents = $stmt->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_pret'])) {

    $idOuvrage = $_POST['id_ouvrage'];
    $idAdherent = $_POST['id_adherent'];
    $dateSortie = $_POST['date_sortie'];

    $dateRetourPrevue = date('Y-m-d', strtotime($dateSortie . ' +10 days'));

    $conn->beginTransaction();

    // Diminuer le nombre d'exemplaires
    $sql = "UPDATE ouvrages
            SET nbr_exemplaire = nbr_exemplaire - 1
            WHERE id = ? AND nbr_exemplaire > 0";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$idOuvrage]);

    if ($stmt->rowCount() > 0) {

        // Ajouter le prêt
        $sql = "INSERT INTO prets
                (id_ouvrage, id_adherent, date_sortie, date_retour_prevue)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $idOuvrage,
            $idAdherent,
            $dateSortie,
            $dateRetourPrevue
        ]);

        $conn->commit();

          $_SESSION['message'] = "Prêt ajouter avec succès.";
$_SESSION['type'] = "success";

        header("Location: index.php");
        exit;

    } else {

     $conn->rollBack();

$_SESSION['message'] = "Aucun exemplaire disponible.";
$_SESSION['type'] = "error";

header("Location: index.php");
exit;;
    }
}


// NOUVEAU : ENREGISTRER LE RETOUR

if (isset($_POST['confirmer_retour'])) {

    $idPret = $_POST['id_pret'];

    $conn->beginTransaction();

    // Récupérer l'ouvrage concerné
    $sql = "SELECT id_ouvrage FROM prets
            WHERE id_pret = ?
            AND date_retour_reelle IS NULL";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$idPret]);

    $pret = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($pret) {

        // Enregistrer la date du retour
        $sql = "UPDATE prets
                SET date_retour_reelle = ?
                WHERE id_pret = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([date('Y-m-d'), $idPret]);

        // Augmenter le nombre d'exemplaires
        $sql = "UPDATE ouvrages
                SET nbr_exemplaire = nbr_exemplaire + 1
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$pret['id_ouvrage']]);

    }

    $conn->commit();
    

$_SESSION['message'] = "la date de retour et confirmer";
$_SESSION['type'] = "success";



    header("Location: index.php");
    exit;
}

// SUPPRIMER UN PRÊT

if (isset($_POST['supprimer_pret'])) {

    $idPret = $_POST['id_pret'];

    $conn->beginTransaction();

    // Récupérer les informations du prêt
    $sql = "SELECT id_ouvrage, date_retour_reelle
            FROM prets
            WHERE id_pret = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$idPret]);

    $pret = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($pret) {

        // Si le prêt n'est pas encore retourné
        if ($pret['date_retour_reelle'] === null) {

            // Augmenter le stock
            $sql = "UPDATE ouvrages
                    SET nbr_exemplaire = nbr_exemplaire + 1
                    WHERE id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->execute([$pret['id_ouvrage']]);
        }

        // Supprimer le prêt
        $sql = "DELETE FROM prets WHERE id_pret = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$idPret]);
    }

    $conn->commit();

    $_SESSION['message'] = "Prêt supprimé avec succès.";
$_SESSION['type'] = "success";

header("Location: index.php");
exit;

    header("Location: index.php");
    exit;
}

// AFFICHER LES PRÊTS

$sql = "SELECT
            prets.id_pret,
            ouvrages.titre,
            adherents.nom,
            adherents.prenom,
            date_sortie,
            date_retour_prevue,
            date_retour_reelle
        FROM prets
        INNER JOIN ouvrages ON ouvrages.id = prets.id_ouvrage
        INNER JOIN adherents ON adherents.id_adherent = prets.id_adherent";

$stmt = $conn->query($sql);
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);


$message = $_SESSION['message'] ?? '';
$type = $_SESSION['type'] ?? '';

unset($_SESSION['message']);
unset($_SESSION['type']);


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
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#080F1E] text-white h-screen overflow-hidden">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="fixed top-0 left-0 w-64 h-screen bg-[#111C30] border-r border-slate-800 p-6 hidden md:flex flex-col z-50">

            <h1 class="text-2xl font-extrabold mb-10">
                <span class="text-blue-500">Medi</span>Tech
            </h1>

            <p class="text-xs uppercase tracking-widest text-slate-500 mb-4">
                Menu principal
            </p>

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

            <!-- Formulaire nouveau prêt -->
            <section class="bg-[#111C30] border border-slate-800 rounded-2xl p-6 mb-8">

                <h3 class="text-lg font-semibold mb-5">
                    Nouveau prêt
                </h3>
<?php if ($message): ?>

    <div class="mb-6 p-4 rounded-xl
        <?= $type === 'success' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' ?>">

        <?= htmlspecialchars($message) ?>

    </div>

<?php endif; ?>
                <form action="index.php" method="POST">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Choisir un ouvrage -->
                        <div>

                            <label class="block text-sm text-slate-300 mb-2">
                                Ouvrage
                            </label>

                            <select name="id_ouvrage" required
                                class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white">

                                <option value="">Choisir un ouvrage</option>

                                <?php foreach ($ouvrages as $ouvrage): ?>

                                    <option value="<?= htmlspecialchars($ouvrage['id']) ?>">
                                        <?= htmlspecialchars($ouvrage['titre']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Choisir un adhérent -->
                        <div>

                            <label class="block text-sm text-slate-300 mb-2">
                                Adhérent
                            </label>

                            <select name="id_adherent" required
                                class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white">

                                <option value="">Choisir un adhérent</option>

                                <?php foreach ($adherents as $adherent): ?>

                                    <option value="<?= htmlspecialchars($adherent['id_adherent']) ?>">
                                        <?= htmlspecialchars($adherent['nom'] . ' ' . $adherent['prenom']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Date de sortie -->
                        <div>

                            <label class="block text-sm text-slate-300 mb-2">
                                Date de sortie
                            </label>

                            <input type="date" name="date_sortie" required
                                class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white">

                        </div>

                        <!-- Date de retour prévue -->
                       <div>
    <label class="block text-sm text-slate-300 mb-2">
        Durée du prêt
    </label>

    <p class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white">
        10 jours
    </p>
</div>

                    </div>

                    <button type="submit" name="ajouter_pret"
                        class="mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition">

                        Ajouter le prêt

                    </button>

                </form>

            </section>


            <!-- Header -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">

                <div>

                    <p class="text-blue-400 text-sm font-semibold mb-2">
                        GESTION DE LA MÉDIATHÈQUE
                    </p>

                    <h2 class="text-3xl font-bold">
                        Liste des prêts
                    </h2>

                    <p class="text-slate-400 mt-2">
                        Consultez les emprunts des adhérents.
                    </p>

                </div>

                <div class="bg-[#111C30] border border-slate-800 rounded-xl px-5 py-3">

                    <span class="text-slate-400 text-sm">
                        Total des prêts
                    </span>

                    <p class="text-2xl font-bold text-blue-400">
                        <?= count($prets) ?>
                    </p>

                </div>

            </header>


            <!-- Liste des prêts -->
            <section class="bg-[#111C30] border border-slate-800 rounded-2xl overflow-hidden">

                <div class="p-6 border-b border-slate-800">

                    <h3 class="text-lg font-semibold">
                        Tous les prêts
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        Détails des ouvrages empruntés et des adhérents.
                    </p>

                </div>


                <?php if (count($prets) > 0): ?>

                    <div class="divide-y divide-slate-800">

                        <?php foreach ($prets as $pret): ?>

                            <div class="p-6 hover:bg-[#17243A] transition">

                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                                    <!-- Informations ouvrage et adhérent -->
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


                                    <!-- Dates -->
                                    <div class="flex flex-wrap gap-8">

                                        <div>

                                            <p class="text-xs text-slate-500 mb-1">
                                                Date de sortie
                                            </p>

                                            <p class="text-sm font-medium text-slate-200">
                                                <?= htmlspecialchars($pret['date_sortie']) ?>
                                            </p>

                                        </div>


                                        <div>

                                            <p class="text-xs text-slate-500 mb-1">
                                                Retour prévu
                                            </p>

                                            <p class="text-sm font-medium text-blue-400">
                                                <?= htmlspecialchars($pret['date_retour_prevue']) ?>
                                            </p>

                                        </div>

                                    </div>

                                </div>


                                <!-- Enregistrement du retour -->
                                <div class="mt-5">

                                    <?php if ($pret['date_retour_reelle'] === null): ?>

                                        <form action="index.php" method="POST">

                                            <input
                                                type="hidden"
                                                name="id_pret"
                                                value="<?= htmlspecialchars($pret['id_pret']) ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="confirmer_retour"
                                                onclick="return confirm('Confirmer le retour de cet ouvrage ?')"
                                                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-xl transition">

                                                Confirmer le retour

                                            </button>

                                        </form>

                                        <form action="index.php" method="POST">

    <input
        type="hidden"
        name="id_pret"
        value="<?= htmlspecialchars($pret['id_pret']) ?>"
    >

    <button
        type="submit"
        name="supprimer_pret"
        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-xl"
    >
        Supprimer
    </button>

</form>

                                    <?php else: ?>

                                        <div class="flex items-center gap-2">

                                            <span class="text-green-400 font-medium">
                                                ✓ Ouvrage retourné
                                            </span>

                                            <span class="text-sm text-slate-400">
                                                Le <?= htmlspecialchars($pret['date_retour_reelle']) ?>
                                            </span>

                                        </div>

                                        <form action="index.php" method="POST">

    <input
        type="hidden"
        name="id_pret"
        value="<?= htmlspecialchars($pret['id_pret']) ?>"
    >

    <button
        type="submit"
        name="supprimer_pret"
        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-xl"
    >
        Supprimer
    </button>

</form>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="py-16 text-center">

                        <div class="text-4xl mb-4">
                            📚
                        </div>

                        <h3 class="text-lg font-semibold text-white">
                            Aucun prêt disponible
                        </h3>

                        <p class="text-sm text-slate-400 mt-2">
                            Les prêts apparaîtront ici une fois enregistrés.
                        </p>

                    </div>

                <?php endif; ?>

            </section>


            <!-- Footer -->
            <p class="text-center text-slate-600 text-xs mt-8">
                MediTech © 2026 — Gestion de médiathèque
            </p>

        </main>

    </div>

</body>

</html>
