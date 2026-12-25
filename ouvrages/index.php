<?php
session_start();

require_once "../config/db.php";

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: ../index.php');
    exit;
}
if (isset($_GET['supprimer'])) {

    $id = $_GET['supprimer'];

    $sql = "DELETE FROM ouvrages WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$id]);
 $_SESSION['message'] = "Ouvrage supprimer avec succès.";
$_SESSION['type'] = "success";
    header('Location: index.php');
    exit;
}

$sql = "SELECT * FROM categories";
$stmt = $conn->query($sql);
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
    </style>
</head>

<body class="bg-[#080F1E] text-white h-screen overflow-hidden">

<div class="flex h-screen overflow-hidden">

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

            <a href="index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-medium">
                <span>▤</span> Ouvrages
            </a>

            <a href="../adherents/index.php"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800 hover:text-white transition">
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
            <p class="text-sm text-slate-400 mb-2">Gestion de la collection</p>

            <h2 class="text-3xl font-bold">Ouvrages</h2>

            <p class="text-slate-400 mt-2">
                Ajoutez et consultez les ouvrages de votre médiathèque.
            </p>
        </header>

<?php if ($message): ?>

    <div class="mb-6 p-4 rounded-xl
        <?= $type === 'success' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' ?>">

        <?= htmlspecialchars($message) ?>

    </div>

<?php endif; ?>
        <!-- Formulaire -->
        <section class="bg-[#111C30] border border-slate-800 rounded-2xl p-7 mb-8">

            <div class="mb-6">
                <h3 class="text-xl font-bold">Ajouter un ouvrage</h3>

                <p class="text-sm text-slate-400 mt-1">
                    Remplissez les informations du nouvel ouvrage.
                </p>
            </div>

            <form action="index.php" method="POST">
<?php if ($ouvrageAModifier): ?>
    <input type="hidden" name="id"
           value="<?= $ouvrageAModifier['id'] ?>">
<?php endif; ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- Titre -->
                    <div>
                        <label for="titre" class="block text-sm font-medium text-slate-300 mb-2">
                            Titre
                        </label>

                        <input type="text" id="titre" name="titre" required
                        value="<?= htmlspecialchars($ouvrageAModifier['titre'] ?? '') ?>"
                               placeholder="Titre de l'ouvrage"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <!-- Auteur -->
                    <div>
                        <label for="auteur" class="block text-sm font-medium text-slate-300 mb-2">
                            Auteur
                        </label>

                        <input type="text" id="auteur" name="auteur" required
                        value="<?= htmlspecialchars($ouvrageAModifier['auteur'] ?? '') ?>"
                               placeholder="Nom de l'auteur"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <!-- ISBN -->
                    <div>
                        <label for="isbn" class="block text-sm font-medium text-slate-300 mb-2">
                            ISBN
                        </label>

                        <input type="text" id="isbn" name="isbn" required
                        value="<?= htmlspecialchars($ouvrageAModifier['isbn'] ?? '') ?>"
                               placeholder="ISBN de l'ouvrage"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <!-- Année -->
                    <div>
                        <label for="annee_publication" class="block text-sm font-medium text-slate-300 mb-2">
                            Année de publication
                        </label>

                        <input type="number" id="annee_publication" name="annee_publication"
                        value="<?= htmlspecialchars($ouvrageAModifier['annee_publication'] ?? '') ?>"
                               placeholder="Ex : 2024"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <!-- Nombre d'exemplaires -->
                    <div>
                        <label for="nbr_exemplaire" class="block text-sm font-medium text-slate-300 mb-2">
                            Nombre d'exemplaires
                        </label>

                        <input type="number" id="nbr_exemplaire" name="nbr_exemplaire"
                        value="<?= htmlspecialchars($ouvrageAModifier['nbr_exemplaire'] ?? '') ?>"
                               placeholder="Ex : 10"
                               class="w-full bg-[#0B1425] border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    </div>

                </div>


                <!-- Catégories -->
                <div class="mt-7">

                    <h4 class="text-sm font-semibold text-slate-300 mb-3">
                        Sélectionner les catégories
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">

                        <?php foreach ($categories as $categorie): ?>

                            <label class="flex items-center gap-3 bg-[#0B1425] border border-slate-700 rounded-xl p-4 cursor-pointer hover:border-blue-500 transition">

                                <input
    type="checkbox"
    name="categories[]"
    value="<?= $categorie['id_categorie'] ?>"
    <?= in_array($categorie['id_categorie'], $categoriesSelectionnees ?? []) ? 'checked' : '' ?>
    class="w-4 h-4 accent-blue-600"
>

                                <span class="text-sm text-slate-300">
                                    <?= htmlspecialchars($categorie['libelle']) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <?php if (count($categories) === 0): ?>
                        <p class="text-sm text-amber-400 mt-3">
                            Aucune catégorie disponible dans la base de données.
                        </p>
                    <?php endif; ?>

                </div>


                <!-- Bouton -->
                <div class="mt-6">

                   <button type="submit"
                   class="bg-blue-600 hover:bg-blue-700 shadow-blue-600/20
                text-white font-semibold px-6 py-3 rounded-xl
                transition duration-200 shadow-lg flex items-center gap-2"
        name="<?= $ouvrageAModifier ? 'modifier' : 'ajouter' ?>">
    <?= $ouvrageAModifier ? 'Modifier l’ouvrage' : 'Ajouter l’ouvrage' ?>
</button>

                </div>

            </form>

        </section>



        <form action="index.php" method="GET" class="mb-6 flex gap-3">

    <input
        type="text"
        name="recherche"
        value="<?= htmlspecialchars($motRecherche) ?>"
        placeholder="Rechercher par titre ou auteur..."
        class="flex-1 bg-[#111C30] border border-slate-700 rounded-xl px-4 py-3 text-white"
    >

    <button
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl">
        Rechercher
    </button>

    <a href="index.php"
       class="bg-slate-700 hover:bg-slate-600 px-6 py-3 rounded-xl">
        Réinitialiser
    </a>

</form>

        <section>

            <div class="flex items-center justify-between mb-6">

                <div>
                    <h3 class="text-xl font-bold">Liste des ouvrages</h3>

                    <p class="text-sm text-slate-400 mt-1">
                        Consultez les ouvrages disponibles dans la médiathèque.
                    </p>
                </div>

                <span class="bg-blue-500/10 text-blue-400 px-4 py-2 rounded-xl text-sm font-medium">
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


                        <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-6 hover:border-blue-500/50 transition">

                            <div class="flex items-start justify-between gap-3 mb-5">

                                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-400 text-2xl">
                                    ▤
                                </div>

                                <span class="text-xs bg-blue-500/10 text-blue-400 px-3 py-1 rounded-full">
                                    Ouvrage
                                </span>

                            </div>


                            <h3 class="text-lg font-bold mb-4">
                                <?= htmlspecialchars($ouvrage['titre']) ?>
                            </h3>


                            <div class="space-y-3 text-sm">

                                <p class="text-slate-400">
                                    <span class="text-slate-500">Auteur :</span>
                                    <?= htmlspecialchars($ouvrage['auteur']) ?>
                                </p>

                                <p class="text-slate-400">
                                    <span class="text-slate-500">ISBN :</span>
                                    <?= htmlspecialchars($ouvrage['isbn']) ?>
                                </p>

                                <p class="text-slate-400">
                                    <span class="text-slate-500">Année :</span>
                                    <?= htmlspecialchars((string) $ouvrage['annee_publication']) ?>
                                </p>

                            </div>


                            <div class="mt-5">

                                <p class="text-sm text-slate-500 mb-3">
                                    Catégories :
                                </p>

                                <div class="flex flex-wrap gap-2">

                                    <?php if (count($categoriesOuvrage) > 0): ?>

                                        <?php foreach ($categoriesOuvrage as $categorie): ?>

                                            <span class="bg-blue-500/10 text-blue-400 px-3 py-1 rounded-full text-xs">
                                                <?= htmlspecialchars($categorie['libelle']) ?>
                                            </span>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <span class="text-xs text-slate-500">
                                            Aucune catégorie
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>


                            <div class="border-t border-slate-800 mt-5 pt-4 flex items-center justify-between">

                                <span class="text-sm text-slate-400">
                                    Nombre d'exemplaires
                                </span>

                                <span class="text-lg font-bold text-blue-400">
                                    <?= htmlspecialchars((string) $ouvrage['nbr_exemplaire']) ?>
                                </span>

                            </div>
<a href="index.php?modifier=<?= $ouvrage['id'] ?>"
   class="bg-yellow-600 text-white px-4 py-2 rounded-lg">
    Modifier
</a>

<a href="index.php?supprimer=<?= $ouvrage['id'] ?>"
   onclick="return confirm('Voulez-vous vraiment supprimer cet ouvrage ?')">
    Supprimer
</a>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="bg-[#111C30] border border-slate-800 rounded-2xl p-10 text-center">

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
