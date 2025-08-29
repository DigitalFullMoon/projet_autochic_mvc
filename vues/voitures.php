<?php
// voitures.php
// Page affichant la galerie des voitures

require_once __DIR__ . '/../modeles/connect.php'; // Connexion à la base

// Récupération de toutes les voitures via la fonction centralisée
$voitures = getAllVoitures();
?>

<div class="container main">

    <!-- Titre principal et sous-titre -->
    <h1 class="text-center">Bienvenue sur le site du club</h1>
    <div class="subtitle">Auto Sport de Prestige</div>

    <!-- Galerie des voitures -->
    <h2 class="section-title my-4">La galerie des voitures</h2>
    <div class="cars d-flex flex-wrap justify-content-center gap-4">
        <?php foreach ($voitures as $car): ?>
            <div class="text-center">
                <a href="?page=voiture&id=<?= $car['id_voiture'] ?>">
                    <img src="assets/img/<?= pathinfo(htmlspecialchars($car['img_voiture']), PATHINFO_FILENAME) ?>.webp"
                        alt="<?= htmlspecialchars($car['modele_voiture']) ?>"
                        class="img-fluid" style="max-width:250px;">
                </a>
                <div class="mt-2">
                    <strong><?= htmlspecialchars($car['modele_voiture']) ?></strong>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>