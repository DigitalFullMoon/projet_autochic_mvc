# Tuto avancé pour grand débutant : Créer un projet web organisé comme AutoChic

## 1. Comprendre l’arborescence du projet

```
projet_autochic/
│
├─ assets/
│   ├─ css/           ← Fichiers CSS (style, Bootstrap)
│   ├─ js/            ← Fichiers JS (scripts, Bootstrap)
│   └─ img/           ← Images et logos
│
├─ controleurs/       ← Contrôleurs (logique métier, routage)
├─ modeles/           ← Modèles (connexion, fonctions SQL)
├─ prive/
│   ├─ danger/        ← .env (identifiants sensibles)
│   └─ bdd/           ← autochic.sql (dump de la base)
│
├─ templates/         ← baselayout.php (template principal)
├─ vues/              ← home.php, voitures.php, etc. (affichage)
├─ .gitignore         ← Ignore le dossier prive/
├─ index.php          ← Routeur principal
```

- **assets/** : tout ce qui concerne l’apparence (images, styles, scripts)
- **controleurs/** : fichiers qui reçoivent les actions de l’utilisateur, appellent les modèles et choisissent la vue
- **modeles/** : accès à la base de données, fonctions de récupération/ajout/modification
- **prive/** : tout ce qui ne doit pas être public (identifiants, base)
- **templates/** : structure HTML commune à toutes les pages
- **vues/** : affichage des données (HTML + PHP)
- **index.php** : point d’entrée, oriente vers la bonne vue

## 2. Les liens entre chaque fichier

- `index.php` : reçoit la requête, choisit le contrôleur ou la vue à afficher
- Les vues (dans `vues/`) incluent le modèle via `require_once '../modeles/connect.php'`
- Les modèles (dans `modeles/`) accèdent à la base grâce à `.env` dans `prive/danger/`
- Le template (`templates/baselayout.php`) reçoit le contenu de la vue et l’affiche dans une structure HTML commune
- Les fichiers CSS/JS/images sont appelés dans le template ou les vues via le dossier `assets/`

## 3. Refaire la même chose avec un autre sujet : la méthodologie pas à pas

### Étape 1 : Préparer le sujet
- Choisir le thème (ex : gestion de bibliothèque, recettes de cuisine, etc.)
- Lister les entités principales (ex : livres, auteurs, catégories)

### Étape 2 : Créer l’arborescence
- Créer les dossiers : `assets/`, `controleurs/`, `modeles/`, `prive/`, `templates/`, `vues/`
- Dans `assets/`, créer `css/`, `js/`, `img/`
- Dans `prive/`, créer `danger/` (pour `.env`) et `bdd/` (pour le dump SQL)


### Étape 3 : Préparer la base de données
- Concevoir le schéma (tables, relations) sur papier ou avec un outil (ex : dbdiagram.io)
- Créer le fichier SQL dans `prive/bdd/` (ex : `bibliotheque.sql`)
- Importer la base dans phpMyAdmin
- Ajouter quelques données de test pour vérifier l’affichage

### Étape 4 : Créer le modèle (accès aux données)
- Créer `modeles/connect.php` pour la connexion PDO (utiliser un fichier `.env` pour les identifiants, jamais en clair dans le code)
- Ajouter une fonction PHP par opération sur la base (ex : `getAllLivres()`, `getLivreById($id)`, etc.)
- Toujours utiliser des requêtes préparées pour la sécurité

### Étape 5 : Créer les vues (affichage)
- Créer un fichier par page principale dans `vues/` (ex : `vues/livres.php`, `vues/livre_detail.php`)
- Dans chaque vue, inclure le modèle avec `require_once '../modeles/connect.php'`
- Utiliser les fonctions du modèle pour récupérer les données et les afficher en HTML
- Toujours protéger l’affichage avec `htmlspecialchars()`

### Étape 6 : Créer le template (structure commune)
- Créer `templates/baselayout.php` pour la structure HTML commune (header, menu, footer)
- Inclure les CSS/JS du dossier `assets/` dans le `<head>`
- Utiliser une variable `$content` pour injecter le contenu de chaque vue

### Étape 7 : Créer le contrôleur principal (routeur)
- Créer `index.php` à la racine : il reçoit la requête, choisit la vue à afficher selon l’URL (ex : `?page=livres`)
- Utiliser un `switch` ou une logique de routage pour inclure la bonne vue
- (Optionnel) Créer des contrôleurs dédiés dans `controleurs/` pour des traitements plus complexes (ex : gestion de formulaires, validation, etc.)

### Étape 8 : Ajouter les ressources statiques
- Placer les images dans `assets/img/`, les styles dans `assets/css/`, les scripts dans `assets/js/`
- Adapter les chemins dans le template et les vues

### Étape 9 : Tester et améliorer
- Tester chaque page, chaque fonctionnalité (navigation, affichage, formulaires)
- Vérifier la connexion à la base, l’affichage des images, la sécurité (htmlspecialchars, .gitignore sur prive/)
- Adapter le design dans `assets/css/` (utiliser Bootstrap pour le responsive)
- Corriger les bugs au fur et à mesure

### Étape 10 : Finaliser et documenter
- Ajouter un fichier `README.md` pour expliquer l’installation, l’arborescence, la configuration
- Versionner le projet avec Git, ignorer le dossier `prive/`
- Sauvegarder régulièrement et tester sur un autre poste si possible

### Astuces pour bien s’organiser et coder proprement
- Toujours séparer logique (PHP), présentation (HTML/CSS) et données (SQL)
- Utiliser des noms clairs et cohérents pour les fichiers, fonctions, variables
- Commenter le code pour expliquer les parties importantes ou complexes
- Factoriser le code commun (ex : menu, footer, fonctions réutilisables)
- Protéger les accès sensibles (dossier `prive/`, variables d’environnement, etc.)
- Penser à la sécurité (requêtes préparées, validation des entrées, protection XSS)
- Relire et tester chaque modification avant de passer à l’étape suivante

---

Ce tuto peut être adapté à n’importe quel sujet : il suffit de changer les entités, les vues et les modèles, la structure reste la même pour un projet web PHP moderne, propre, maintenable et évolutif.
