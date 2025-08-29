<?php
// constructeur_detail.php
// Page affichant le détail d'un constructeur

require_once __DIR__ . '/../modeles/connect.php'; // Connexion à la base

// Vérification de l'ID dans l'URL
if (!isset($_GET['id'])) {
    echo '<p>Constructeur non trouvé.</p>';
    return;
}

$id = (int)$_GET['id'];

// Récupération du constructeur via la fonction centralisée
$construct = getConstructeurById($id);
if (!$construct) {
    echo '<p>Constructeur non trouvé.</p>';
    return;
}
?>

<div class="container main">

    <!-- Nom du constructeur -->
    <h1 class="text-center"><?= htmlspecialchars($construct['nom_construct']) ?></h1>

    <!-- Logo du constructeur -->
    <div class="text-center my-4">
        <img src="assets/img/<?= pathinfo(htmlspecialchars($construct['logo_construct']), PATHINFO_FILENAME) ?>.webp"
            alt="<?= htmlspecialchars($construct['nom_construct']) ?>"
            class="img-fluid" style="max-width:220px;">
    </div>

    <!-- Image et description -->
    <div class="d-flex flex-column flex-md-row justify-content-center align-items-start gap-4 my-4">
        <div>
            <img src="assets/img/<?= pathinfo(htmlspecialchars($construct['img_construct']), PATHINFO_FILENAME) ?>.webp"
                class="img-fluid" style="max-width:250px;">
        </div>
        <div style="max-width:600px; color:#333;">
            <?= nl2br(htmlspecialchars($construct['text_construct'])) ?>
        </div>
    </div>

    <!-- Lien retour -->
    <div class="text-center my-4">
        <a href="javascript:history.back()" class="highlight-link">&#8592; Retour à la liste</a>
    </div>

</div>