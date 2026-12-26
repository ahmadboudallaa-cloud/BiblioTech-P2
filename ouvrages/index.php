<?php
session_start();

require_once "../config/db.php";
require_once "../config/functions.php";


try{
    
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php');
    exit;
}
if (isset($_GET['supprimer'])) {

    $id = $_GET['supprimer'];

    try {
        $sql = "DELETE FROM ouvrages WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$id]);

        $_SESSION['message'] = "Ouvrage supprimé avec succès.";
        $_SESSION['type'] = "success";

    } catch (PDOException $e) {

        enregistrerErreur($e);

        $_SESSION['message'] = "Impossible de supprimer cet ouvrage.";
        $_SESSION['type'] = "error";
    }

    header('Location: index.php');
    exit;
}

$sql = "SELECT * FROM categories";
$stmt = $conn->prepare($sql);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ouvrageAModifier = null;

if (isset($_GET['modifier'])) {

    $id = $_GET['modifier'];

    $sql = "SELECT * FROM ouvrages WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$id]);

    $ouvrageAModifier = $stmt->fetch(PDO::FETCH_ASSOC);

    $sql = "SELECT id_categorie
            FROM ouvrage_categorie
            WHERE id_ouvrage = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$id]);

    $categoriesSelectionnees = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $isbn = $_POST['isbn'];
    $anneePublication = $_POST['annee_publication'];
    $nbrExemplaire = $_POST['nbr_exemplaire'];


    if (isset($_POST['modifier'])) {

    $id = $_POST['id'];

    $sql = "UPDATE ouvrages
            SET titre = ?, auteur = ?, isbn = ?,
                annee_publication = ?, nbr_exemplaire = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $titre,
        $auteur,
        $isbn,
        $anneePublication,
        $nbrExemplaire,
        $id
    ]);


       $sql = "DELETE FROM ouvrage_categorie WHERE id_ouvrage = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    $categoriesSelectionnees = $_POST['categories'] ?? [];

    $sql = "INSERT INTO ouvrage_categorie (id_ouvrage, id_categorie)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);

    foreach ($categoriesSelectionnees as $idCategorie) {

        $stmt->execute([$id, $idCategorie]);

    }
 $_SESSION['message'] = "Ouvrage modifier avec succès.";
$_SESSION['type'] = "success";
    header("Location: index.php");
    exit;

} else {

 $sql = "INSERT INTO ouvrages
            (titre, auteur, isbn, annee_publication, nbr_exemplaire)
            VALUES (:titre, :auteur, :isbn, :anneePublication, :nbrExemplaire)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':titre' => $titre,
        ':auteur' => $auteur,
        ':isbn' => $isbn,
        ':anneePublication' => $anneePublication,
        ':nbrExemplaire' => $nbrExemplaire
    ]);

    $idOuvrage = $conn->lastInsertId();

    $categoriesSelectionnees = $_POST['categories'] ?? [];

    $sql = "INSERT INTO ouvrage_categorie (id_ouvrage, id_categorie)
            VALUES (:idOuvrage, :idCategorie)";

    $stmt = $conn->prepare($sql);

    foreach ($categoriesSelectionnees as $idCategorie) {

        $stmt->execute([
            ':idOuvrage' => $idOuvrage,
            ':idCategorie' => $idCategorie
        ]);

    }

    $_SESSION['message'] = "Ouvrage ajouter avec succès.";
$_SESSION['type'] = "success";

header("Location: index.php");
exit;
   
}

   
}


$motRecherche = $_GET['recherche'] ?? '';

if ($motRecherche !== '') {

    $sql = "SELECT * FROM ouvrages
            WHERE titre LIKE ? OR auteur LIKE ?";

    $stmt = $conn->prepare($sql);

    $recherche = '%' . $motRecherche . '%';

    $stmt->execute([$recherche, $recherche]);

} else {

    $sql = "SELECT * FROM ouvrages";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

}

$ouvrages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = $_SESSION['message'] ?? '';
$type = $_SESSION['type'] ?? '';

unset($_SESSION['message']);
unset($_SESSION['type']);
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
    <title>Ouvrages - MediTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #080F1E;
        }

        input, button, a {
            transition: all 0.2s ease;
        }

        input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        ::selection {
            background: #2563EB;
            color: white;
        }
    </style>
</head>

<body class="bg-[#080F1E] text-white h-screen overflow-hidden">

<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 w-64 h-screen bg-[#111C30] border-r border-slate-800/80 p-6 hidden md:flex flex-col z-50 shadow-xl shadow-black/10">

        <div class="px-6 py-7 border-b border-slate-800/80">
            <h1 class="text-2xl font-extrabold tracking-tight">Medi<span class="text-blue-500">Tech</span></h1>
            <p class="text-xs text-slate-400 mt-2">Gestion de médiathèque</p>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2">
            <p class="text-xs uppercase tracking-wider text-slate-500 font-semibold px-3 mb-4">Menu principal</p>

            <a href="../dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                ▦ Dashboard
            </a>

            <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600/10 text-blue-400 border border-blue-500/20 font-semibold">
                ▤ Ouvrages
            </a>

            <a href="../adherents/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                ♙ Adhérents
            </a>

            <a href="../prets/index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/60 hover:text-white transition">
                ⇄ Prêts
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800/80">
            <a href="../logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                ↪ Déconnexion
            </a>
        </div>
    </aside>

    <!-- Main -->
    <main class="ml-64 w-[calc(100%-16rem)] h-screen overflow-y-auto p-6 md:p-10">

        <!-- Header -->
        <header class="mb-10">
            <p class="text-sm text-blue-400 font-semibold mb-2">Gestion de la collection</p>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Ouvrages</h2>
            <p class="text-slate-400 mt-2">Ajoutez et consultez les ouvrages de votre médiathèque.</p>
        </header>

        <!-- Message -->
        <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-xl border <?= $type === 'success' ? 'bg-green-500/10 text-green-400 border-green-500/20' : 'bg-red-500/10 text-red-400 border-red-500/20' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <section class="bg-[#111C30] border border-slate-800/80 rounded-2xl p-7 mb-8 shadow-lg shadow-black/10">

            <div class="mb-7">
                <h3 class="text-lg font-bold text-white">Ajouter un ouvrage</h3>
                <p class="text-sm text-slate-400 mt-1">Remplissez les informations du nouvel ouvrage.</p>
            </div>

            <form action="index.php" method="POST">

                <?php if ($ouvrageAModifier): ?>
                    <input type="hidden" name="id" value="<?= $ouvrageAModifier['id'] ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Titre</label>
                        <input type="text" name="titre" value="<?= htmlspecialchars($ouvrageAModifier['titre'] ?? '') ?>" placeholder="Titre de l'ouvrage" class="w-full bg-[#0B1425] border border-slate-700/80 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Auteur</label>
                        <input type="text" name="auteur" value="<?= htmlspecialchars($ouvrageAModifier['auteur'] ?? '') ?>" placeholder="Nom de l'auteur" class="w-full bg-[#0B1425] border border-slate-700/80 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">ISBN</label>
                        <input type="text" name="isbn" value="<?= htmlspecialchars($ouvrageAModifier['isbn'] ?? '') ?>" placeholder="ISBN" class="w-full bg-[#0B1425] border border-slate-700/80 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Année de publication</label>
                        <input type="number" name="annee_publication" value="<?= htmlspecialchars($ouvrageAModifier['annee_publication'] ?? '') ?>" placeholder="Ex : 2024" class="w-full bg-[#0B1425] border border-slate-700/80 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Nombre d'exemplaires</label>
                        <input type="number" name="nbr_exemplaire" value="<?= htmlspecialchars($ouvrageAModifier['nbr_exemplaire'] ?? '') ?>" placeholder="Nombre d'exemplaires" class="w-full bg-[#0B1425] border border-slate-700/80 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                </div>

                <!-- Catégories -->
                <div class="mt-7">
                    <h4 class="text-sm font-semibold text-slate-300 mb-3">Sélectionner les catégories</h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">

                        <?php foreach ($categories as $categorie): ?>

                        <label class="flex items-center gap-3 bg-[#0B1425] border border-slate-700/80 rounded-xl p-4 cursor-pointer hover:border-blue-500 hover:bg-blue-500/5 transition duration-200">
                            <input type="checkbox" name="categories[]" value="<?= $categorie['id_categorie'] ?>" <?= in_array($categorie['id_categorie'], $categoriesSelectionnees ?? []) ? 'checked' : '' ?> class="w-4 h-4 accent-blue-600">
                            <span class="text-sm text-slate-300"><?= htmlspecialchars($categorie['libelle']) ?></span>
                        </label>

                        <?php endforeach; ?>

                    </div>

                    <?php if (count($categories) === 0): ?>
                    <p class="text-sm text-amber-400 mt-3">Aucune catégorie disponible dans la base de données.</p>
                    <?php endif; ?>
                </div>

                <!-- Bouton -->
                <div class="mt-7">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 shadow-lg shadow-blue-600/20 text-white font-semibold px-6 py-3 rounded-xl transition duration-200 flex items-center gap-2" name="<?= $ouvrageAModifier ? 'modifier' : 'ajouter' ?>">
                        <?= $ouvrageAModifier ? 'Modifier l’ouvrage' : 'Ajouter l’ouvrage' ?>
                    </button>
                </div>

            </form>
        </section>

        <!-- Recherche -->
        <form action="index.php" method="GET" class="mb-7 flex gap-3">

            <input type="text" name="recherche" value="<?= htmlspecialchars($motRecherche) ?>" placeholder="Rechercher par titre ou auteur..." class="flex-1 bg-[#111C30] border border-slate-700/80 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">

            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-3 rounded-xl shadow-lg shadow-blue-600/10">
                Rechercher
            </button>

            <a href="index.php" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 px-6 py-3 rounded-xl flex items-center">
                Réinitialiser
            </a>

        </form>

        <!-- Liste des ouvrages -->
        <section>

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-xl font-bold text-white">Liste des ouvrages</h3>
                    <p class="text-sm text-slate-400 mt-1">Consultez les ouvrages disponibles dans la médiathèque.</p>
                </div>

                <span class="bg-blue-500/10 border border-blue-500/20 text-blue-400 px-4 py-2 rounded-xl text-sm font-semibold">
                    <?= count($ouvrages) ?> ouvrages
                </span>
            </div>

            <?php if (count($ouvrages) > 0): ?>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                <?php foreach ($ouvrages as $ouvrage): ?>

                <?php
                $sql = "SELECT c.libelle
                        FROM categories c
                        JOIN ouvrage_categorie oc
                        ON c.id_categorie = oc.id_categorie
                        WHERE oc.id_ouvrage = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$ouvrage['id']]);
                $categoriesOuvrage = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <div class="bg-[#111C30] border border-slate-800/80 rounded-2xl p-6 hover:border-blue-500/50 hover:shadow-xl hover:shadow-blue-950/20 transition duration-200">

                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 text-xl">
                            ▤
                        </div>

                        <span class="bg-slate-800/80 text-slate-400 px-3 py-1 rounded-full text-xs font-medium">
                            Ouvrage
                        </span>
                    </div>

                    <h4 class="text-lg font-bold text-white mb-2 break-words">
                        <?= htmlspecialchars($ouvrage['titre']) ?>
                    </h4>

                    <p class="text-sm text-slate-400 mb-5">
                        <?= htmlspecialchars($ouvrage['auteur']) ?>
                    </p>

                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between gap-3">
                            <span class="text-slate-500">ISBN</span>
                            <span class="text-slate-300 text-right"><?= htmlspecialchars($ouvrage['isbn']) ?></span>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-slate-500">Année</span>
                            <span class="text-slate-300"><?= htmlspecialchars($ouvrage['annee_publication']) ?></span>
                        </div>

                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-800">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Catégories</p>

                        <div class="flex flex-wrap gap-2">

                            <?php if (count($categoriesOuvrage) > 0): ?>

                                <?php foreach ($categoriesOuvrage as $categorie): ?>

                                    <span class="bg-blue-500/10 border border-blue-500/20 text-blue-400 px-3 py-1 rounded-full text-xs">
                                        <?= htmlspecialchars($categorie['libelle']) ?>
                                    </span>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <span class="text-slate-500 text-xs">Aucune catégorie</span>

                            <?php endif; ?>

                        </div>
                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-800 flex items-center justify-between">
                        <span class="text-sm text-slate-400">Stock disponible</span>
                        <span class="text-lg font-bold text-white">
                            <?= htmlspecialchars($ouvrage['nbr_exemplaire']) ?>
                        </span>
                    </div>

                    <div class="flex gap-3 mt-6">

                        <a href="index.php?modifier=<?= $ouvrage['id'] ?>" class="flex-1 text-center bg-amber-500/10 border border-amber-500/20 text-amber-400 hover:bg-amber-500 hover:text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition">
                            Modifier
                        </a>

                        <a href="index.php?supprimer=<?= $ouvrage['id'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cet ouvrage ?')" class="flex-1 text-center bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500 hover:text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition">
                            Supprimer
                        </a>

                    </div>

                </div>

                <?php endforeach; ?>

            </div>

            <?php else: ?>

            <div class="bg-[#111C30] border border-slate-800/80 rounded-2xl p-10 text-center">
                <p class="text-slate-400">
                    <?php if ($motRecherche !== ''): ?>
                        Aucun ouvrage trouvé pour :
                        <?= htmlspecialchars($motRecherche) ?>
                    <?php else: ?>
                        Aucun ouvrage disponible.
                    <?php endif; ?>
                </p>
            </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
