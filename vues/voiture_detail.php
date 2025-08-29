<?php
// voiture_detail.php
// Page affichant le détail d'une voiture

require_once __DIR__ . '/../modeles/connect.php'; // Connexion à la base

// Vérification de l'ID dans l'URL
if (!isset($_GET['id'])) {
    echo '<p>Voiture non trouvée.</p>';
    return;
}

$id = (int)$_GET['id'];

// Récupération de la voiture via la fonction centralisée
$voiture = getVoitureById($id);
if (!$voiture) {
    echo '<p>Voiture non trouvée.</p>';
    return;
}

// Récupération du constructeur associé via la fonction centralisée
$construct = getConstructeurById($voiture['id_construct_voiture']);
?>

<div class="container main">

    <!-- Nom et constructeur de la voiture -->
    <h1 class="text-center"><?= htmlspecialchars($voiture['modele_voiture']) ?></h1>
    <h2 class="text-center"><?= htmlspecialchars($construct['nom_construct']) ?> <?= htmlspecialchars($voiture['dmc_voiture']) ?></h2>

    <!-- Image de la voiture -->
    <div class="text-center my-4">
        <img src="assets/img/<?= pathinfo(htmlspecialchars($voiture['img_voiture']), PATHINFO_FILENAME) ?>.webp"
            alt="<?= htmlspecialchars($voiture['modele_voiture']) ?>"
            class="img-fluid voiture-img">
    </div>


    <!-- Description -->
    <div class="mx-auto" style="max-width:600px; color:#333;">
        <?= nl2br(htmlspecialchars($voiture['text_voiture'])) ?>
    </div>

    <!-- Lien retour -->
    <div class="text-center my-4">
        <a href="javascript:history.back()" class="highlight-link">&#8592; Retour à la liste</a>
    </div>

</div>