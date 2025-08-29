<?php
// home.php
// Page d'accueil du site

require_once __DIR__ . '/../modeles/connect.php'; // Connexion à la base
?>

<div class="container main">

    <!-- Titre principal et sous-titre -->
    <h1 class="text-center">Bienvenue sur le site du club</h1>
    <div class="subtitle">Auto Sport de Prestige</div>

    <!-- Texte d'introduction -->
    <p class="introduction">
        Vous rêvez de posséder votre propre Super Voiture de Prestige ?
        Que ce soit pour votre plaisir ou pour améliorer votre confort lors de longues distances,
        les voitures de luxe font rêver des passionnés du monde entier.<br>
        Admirez-les dans plusieurs salons automobiles ou sur la Place du Casino à Monaco par exemple.
        Alors simple plaisir des yeux pour commencer ... et il n'est jamais interdit de rêver en grand format.
    </p>

    <!-- Les derniers modèles -->
    <h2 class="section-title">Les derniers modèles...</h2>
    <div class="cars my-4 d-flex flex-wrap justify-content-center gap-4">
        <?php
    $lastCars = getLastVoitures(3);
    foreach ($lastCars as $car): ?>
            <div class="text-center">
                <a href="?page=voiture&id=<?= $car['id_voiture'] ?>">
                    <img src="assets/img/<?= pathinfo(htmlspecialchars($car['img_voiture']), PATHINFO_FILENAME) ?>.webp"
                        alt="<?= htmlspecialchars($car['modele_voiture']) ?>"
                        class="img-fluid" style="max-width:250px;">
                </a>
                <!-- <div class="mt-2">
                    <strong><?= htmlspecialchars($car['modele_voiture']) ?></strong>
                </div> -->
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Constructeur mis en avant -->
    <?php
    $sql = "SELECT * FROM t_construct ORDER BY RAND() LIMIT 1";
    $randConstruct = $pdo->query($sql)->fetch();
    ?>
    <h2 class="section-title">Un constructeur, une marque, une histoire...</h2>
    <div class="text-center my-4">
        <a href="?page=constructeur&id=<?= $randConstruct['id_construct'] ?>" class="highlight-link">
            <?= htmlspecialchars($randConstruct['nom_construct']) ?>
        </a><br>
        <a href="?page=constructeur&id=<?= $randConstruct['id_construct'] ?>">
            <img src="assets/img/<?= pathinfo(htmlspecialchars($randConstruct['logo_construct']), PATHINFO_FILENAME) ?>.webp"
                alt="<?= htmlspecialchars($randConstruct['nom_construct']) ?>"
                class="img-fluid" style="max-width:250px;">
        </a>
    </div>

</div>