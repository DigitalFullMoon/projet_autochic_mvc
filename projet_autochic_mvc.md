# Déploiement de l’application web AutoChic (version réorganisée)

## 1. Informations générales
- **Nom de l’application** : AutoChic
- **Type** : Site web dynamique PHP/MySQL (MVC simplifié)
- **Environnement cible** : Serveur local WAMP ou serveur Apache
- **Versions utilisées** :
  - Apache : 2.4.62.1
  - PHP : 8.3.14
  - phpMyAdmin : 5.2.1

## 2. Pré-requis côté serveur
1. Serveur web Apache 2.4+ installé et opérationnel
2. PHP 8.3+ avec extensions PDO et MySQL activées
3. MySQL pour la base de données
4. phpMyAdmin pour administration de la base
5. Dossier du projet accessible par le serveur web (ex. `C:/wamp64/www/projet_autochic/`)

## 3. Déploiement de la base de données
1. Ouvrir phpMyAdmin
2. Créer une base de données `autochic` avec le jeu de caractères `utf8mb4`
3. Importer le fichier SQL fourni :  
   `prive/bdd/autochic.sql`  
   (contient les tables `t_construct` et `t_voiture`)
4. Vérifier que les tables sont correctement créées et contiennent les données de test

## 4. Déploiement des fichiers du projet
1. Copier le dossier `projet_autochic/` dans le répertoire du serveur web (ex. `C:/wamp64/www/`)
2. Structure du projet :

```
projet_autochic/
│
├─ assets/
│   ├─ css/           ← Fichiers CSS (style.css, bootstrap.css)
│   ├─ js/            ← Fichiers JS (bootstrap.bundle.js)
│   └─ img/           ← Images et logos
│
├─ controleurs/       ← Contrôleurs (ex : index.php, à compléter selon besoins)
├─ modeles/           ← Modèles (connect.php, autres modèles si besoin)
├─ prive/
│   ├─ danger/        ← .env (variables sensibles de connexion)
│   └─ bdd/           ← autochic.sql (dump de la base)
│
├─ templates/         ← baselayout.php (template principal)
├─ vues/              ← home.php, voitures.php, constructeur_detail.php, constructeurs.php, voiture_detail.php
├─ .gitignore         ← Ignore le dossier prive/
├─ index.php          ← Routeur principal
```

## 5. Configuration PHP et serveur
1. Vérifier dans `php.ini` :
   - `extension=pdo_mysql` activée
   - `display_errors=On` pour tests (à désactiver en production)
2. Vérifier que le serveur Apache pointe sur le bon dossier `DocumentRoot`
3. S’assurer que le fichier `.env` dans `prive/danger/` contient les bons identifiants de connexion à la base

## 6. Test de l’application
1. Accéder via navigateur à :  
   `http://localhost/projet_autochic/`
2. Vérifier que les pages principales fonctionnent :
   - Accueil (`/accueil`)
   - Liste des constructeurs (`/constructeurs`)
   - Détail constructeur (`/constructeur?id=X`)
   - Liste des voitures (`/voitures`)
   - Détail voiture (`/voiture?id=X`)
3. Vérifier la connexion à la base et l’affichage des images

## 7. Notes supplémentaires
- **Sécurité** : Les données sensibles sont dans `prive/danger/.env` (non versionné grâce à `.gitignore`)
- **Responsive** : Tout le site utilise Bootstrap pour s’adapter aux mobiles et tablettes
- **Maintenance** : Les modifications du menu ou footer se font uniquement dans `templates/baselayout.php`
- **Structure MVC** : Les modèles sont dans `modeles/`, les vues dans `vues/`, les contrôleurs dans `controleurs/`
