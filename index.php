<?php
// index.php
// Point d'entrée du site

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Dossier vues renommé en 'vues'
$vuesPath = __DIR__ . '/vues/';

// Titre par défaut
$title = "Auto Sport de Prestige";

// Démarrage du buffer pour injecter dans le template
ob_start();

switch ($page) {
    case 'home':
    case 'accueil':
        require $vuesPath . 'home.php';
        $title = "Accueil - Auto Sport de Prestige";
        break;
    case 'constructeurs':
        require $vuesPath . 'constructeurs.php';
        $title = "Constructeurs - Auto Sport de Prestige";
        break;
    case 'constructeur':
        require $vuesPath . 'constructeur_detail.php';
        $title = "Détail Constructeur - Auto Sport de Prestige";
        break;
    case 'voitures':
        require $vuesPath . 'voitures.php';
        $title = "Galerie Voitures - Auto Sport de Prestige";
        break;
    case 'voiture':
        require $vuesPath . 'voiture_detail.php';
        $title = "Détail Voiture - Auto Sport de Prestige";
        break;
    default:
        require $vuesPath . 'home.php';
        $title = "Accueil - Auto Sport de Prestige";
        break;
}

// Contenu injecté
$content = ob_get_clean();

// Inclusion du template principal
require __DIR__ . '/templates/baselayout.php';
