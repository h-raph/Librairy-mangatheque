# MangaThèque

Suivi des mangas, manhwas et manhuas lus en ligne. PHP 8 + MySQL, données récupérées depuis l'API AniList et mises en cache en base.

## Installation (MAMP)

1. Lancer MAMP (MySQL sur le port 8889, `root` / `root`).
2. Importer `sql/schema.sql` dans phpMyAdmin (onglet *Importer*), ou : `/Applications/MAMP/Library/bin/mysql80/bin/mysql -uroot -proot -h127.0.0.1 -P8889 < sql/schema.sql`
3. Servir le dossier :
   - soit en le plaçant dans `/Applications/MAMP/htdocs/` (les `.htaccess` renvoient tout vers `public/`),
   - soit avec le serveur intégré de PHP, en servant `public/` :
     ```bash
     /Applications/MAMP/bin/php/php8.4.15/bin/php -S localhost:8000 -t public public/index.php
     ```
     puis ouvrir http://localhost:8000
4. Si les identifiants MySQL diffèrent, modifier `config/config.php`.
5. Base déjà existante ? Exécuter les scripts de `sql/migrations/` qui n'ont pas encore été lancés (dans l'ordre).

Le dossier `public/assets/covers/` doit être accessible en écriture (les covers y sont téléchargées).

## Organisation (MVC)

Toutes les requêtes passent par `public/index.php`, qui demande au routeur quel contrôleur appeler.

```
.htaccess              renvoie tout vers public/
public/                seul dossier visible depuis le navigateur
├── index.php          contrôleur frontal : liste des routes
├── .htaccess          tout ce qui n'est pas un fichier → index.php
└── assets/            css, js, img, covers
app/
├── bootstrap.php      constantes, autoload des classes App\…, session
├── helpers.php        listes (TYPES, STATUTS…) et fonctions des vues (e, url, asset, cover…)
├── Core/              Router, Controller (render/json), Database (PDO), Session (flash, CSRF)
├── Controllers/       un contrôleur par page
├── Models/            OeuvreModel (œuvres + genres), CacheModel (cache AniList)
├── Services/          AniList (API GraphQL + téléchargement des covers)
└── Views/             layout/, partials/, et une vue par page
config/                identifiants MySQL (local, alwaysdata)
resources/scss/        sources SCSS (non envoyées en ligne)
sql/                   schéma et migrations
```

| Adresse | Contrôleur | Rôle |
| --- | --- | --- |
| `/` | `BibliothequeController::index` | Bibliothèque : grille + filtres (recherche, genres, type, statut, favoris, physique, tri) |
| `/ajouter` | `AjoutController` | Ajout : recherche AniList avec pré-remplissage, ou saisie manuelle |
| `/manga/{id}` | `OeuvreController` | Fiche : résumé, genres, progression, physique, +1, modification, actualisation, suppression |
| `/favori` | `FavoriController::basculer` | Ajoute / retire des favoris (JSON avec JS, redirection sans) |
| `/api/recherche?q=` | `ApiController::recherche` | Endpoint JSON utilisé par la recherche |

Les anciennes adresses (`index.php`, `ajouter.php`, `manga.php?id=`) redirigent vers les nouvelles.

## Mise en ligne sur alwaysdata

Depuis le dossier du projet, sur le Mac (les covers déjà en ligne sont conservées) :

```bash
rsync -av --delete \
  --exclude '.git' --exclude 'node_modules' --exclude '.vscode' --exclude '.claude' \
  --exclude '.DS_Store' --exclude 'resources' --exclude 'sql' --exclude 'public/assets/covers' \
  ./ mangatheque@ssh-mangatheque.alwaysdata.net:www/
```

Les identifiants MySQL en ligne sont dans `config/config.alwaysdata.php` (non versionné), chargé automatiquement sur `*.alwaysdata.net`.

## Cache AniList

- Table `anilist_cache` : recherches (1 jour) et fiches (7 jours), durées réglables dans `config/config.php`.
- Une fois l'œuvre ajoutée, résumé, genres, statut et cover sont stockés dans `oeuvres` : l'affichage ne fait plus aucun appel à l'API.
- Le bouton « Actualiser » d'une fiche force un nouvel appel.

## Styles (SCSS · SMACSS + BEM)

Les sources sont dans `resources/scss/`, compilées vers `public/assets/css/main.css` (seul fichier chargé par les pages).

```bash
npm install          # une seule fois
npm run build:css    # compile (minifié + source map)
npm run watch:css    # recompile à chaque modification
```

```
resources/scss/
├── main.scss         point d'entrée (@use dans l'ordre SMACSS)
├── abstracts/        variables Sass et mixins (breakpoints, line-clamp, champ…)
├── theme/            variables CSS (couleurs générées depuis une map Sass)
├── base/             reset et éléments HTML
├── layout/           zones de page, préfixe .l-   (.l-bibliotheque, .l-grille…)
├── module/           un partial par bloc BEM, imbriqué avec &__ / &--
└── state/            états, préfixe .is-           (.is-active, .is-hidden, .is-loading)
```

Le JavaScript cible des attributs `data-*` et non les classes, pour que le style et le comportement restent indépendants.
