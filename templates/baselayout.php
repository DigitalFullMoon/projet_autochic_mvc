<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?= $title ?></title>

    <link rel="icon" type="image/x-icon" href="assets/img/<?= pathinfo('favicon.png', PATHINFO_FILENAME) ?>.webp">

    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Smooch&display=swap" rel="stylesheet">
    <script src="assets/js/bootstrap.bundle.js" defer></script>

</head>
<!-- Body en flex vertical, hauteur 100% de l'écran pour le footer collé en bas-->

<body class="d-flex flex-column min-vh-100">

    <!-- HEADER COMMUN -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">

            <!-- Logo cliquable -->
            <a href="accueil" class="d-flex align-items-center text-decoration-none">
                <img src="assets/img/<?= pathinfo('logo.jpeg', PATHINFO_FILENAME) ?>.webp" alt="Logo" class="logo-header me-2">
                <!-- Nom du site avec police Smooch, aussi cliquable -->
                <span class="navbar-brand mb-0 h1">Auto Sport de Prestige</span>
            </a>

            <!-- Bouton burger pour mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu juste après le titre -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-3"> <!-- ms-3 pour un petit espace à gauche -->
                    <li class="nav-item"><a href="accueil" class="nav-link">ACCUEIL</a></li>
                    <li class="nav-item"><a href="constructeurs" class="nav-link">LES CONSTRUCTEURS</a></li>
                    <li class="nav-item"><a href="voitures" class="nav-link">LES VOITURES</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENU PRINCIPAL qui prend tout l'espace restant -->
    <main class="flex-grow-1">
        <?= $content ?>
    </main>

    <!-- FOOTER COMMUN -->
    <footer class="footer">
        <!-- juste une bande noire -->
    </footer>

</body>

</html>