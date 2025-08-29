<?php
// constructeurs.php
// Page affichant la liste des constructeurs

require_once __DIR__ . '/../modeles/connect.php'; // Connexion à la base

// Récupération de tous les constructeurs via la fonction centralisée
$constructeurs = getAllConstructeurs();
?>

<div class="container main">

    <!-- Titre principal et sous-titre -->
    <h1 class="text-center">Bienvenue sur le site du club</h1>
    <div class="subtitle">Auto Sport de Prestige</div>

    <!-- Liste des constructeurs -->
    <h2 class="constructeur section-title my-4">La liste des constructeurs</h2>
    <div class="constructeurs d-flex flex-wrap justify-content-center gap-4">
        <?php foreach ($constructeurs as $construct): ?>
            <div class="text-center">
                <a href="?page=constructeur&id=<?= $construct['id_construct'] ?>">
                    <img src="assets/img/<?= pathinfo(htmlspecialchars($construct['logo_construct']), PATHINFO_FILENAME) ?>.webp"

                        class="img-fluid" style="max-width:220px;">
                </a>
                <div class="mt-2">
                    <strong><?= htmlspecialchars($construct['nom_construct']) ?></strong>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>