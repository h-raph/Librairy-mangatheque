# Ce qui a été fait sur la MangaThèque

Un résumé de tout le travail réalisé depuis le début, étape par étape, sans entrer dans chaque ligne de code.

---

## 1. Le site de base (PHP + MySQL)

**Objectif :** enregistrer les mangas, manhwas et manhuas lus en ligne, les filtrer et les afficher.

### Les pages
| Fichier | Ce qu'il fait |
| --- | --- |
| `index.php` | La **bibliothèque** : toutes les œuvres en grille, avec les filtres à gauche |
| `ajouter.php` | L'**ajout** d'une lecture (recherche AniList ou saisie à la main) |
| `manga.php?id=…` | La **fiche** d'une œuvre : résumé, genres, progression, modification, suppression |
| `api/recherche.php` | Petit service appelé en JavaScript pendant que tu tapes dans la recherche |

### Les filtres
Recherche par titre, **genres** (plusieurs à la fois), type (manga / manhwa / manhua), statut de lecture, **favoris**, et **tri** : A → Z (par défaut), Z → A, plus récent, plus ancien.

### Comment le code est rangé
- `config/config.php` : les réglages (accès à la base, durée du cache).
- `src/` : la logique, séparée de l'affichage.
  - `db.php` : connexion à la base.
  - `anilist.php` : tout ce qui parle à l'API AniList.
  - `oeuvres.php` : lire, ajouter, modifier ou supprimer des œuvres en base.
  - `helpers.php` : petits outils (traductions des libellés, sécurité, messages).
- `templates/` : les morceaux de HTML communs (en-tête, pied de page, carte d'une œuvre).

### Sécurité, en bref
- Requêtes SQL **préparées** : pas d'injection SQL possible.
- Tout ce qui est affiché est **échappé** : pas de faille XSS.
- Les formulaires ont un **jeton CSRF** : un autre site ne peut pas envoyer de formulaire à ta place.

---

## 2. L'API AniList et le cache

- Quand tu cherches un titre, le site interroge **AniList** et récupère le titre, le **résumé**, la **cover**, les **genres** et le **statut de publication**.
- Le type est deviné tout seul selon le pays d'origine : Japon → manga, Corée → manhwa, Chine → manhua.
- **Pour ne pas appeler l'API à chaque fois :**
  - les réponses sont gardées dans la table `anilist_cache` (1 jour pour une recherche, 7 jours pour une fiche) ;
  - une fois l'œuvre ajoutée, ses infos sont enregistrées dans la table `oeuvres` et sa **cover est téléchargée** dans `assets/covers/`. L'affichage ne dépend plus du tout d'AniList.
- Sur une fiche, le bouton **« Actualiser »** va rechercher les infos à jour quand tu le veux.

---

## 3. La base de données

Le fichier `sql/schema.sql` crée la base `manga_tracker` avec 4 tables :

| Table | Contenu |
| --- | --- |
| `oeuvres` | Tes lectures (titre, type, chapitre, favori, lien, résumé, cover…) |
| `genres` | La liste des genres |
| `oeuvre_genre` | Le lien entre une œuvre et ses genres (une œuvre peut avoir plusieurs genres) |
| `anilist_cache` | Les réponses d'AniList mises de côté |

Ce script **a été exécuté** dans le MySQL de MAMP (port 8889). La base est prête.

---

## 4. Le passage au SCSS

Le CSS a été réécrit en **SCSS** dans `assets/scss/`, puis compilé avec Sass dans un seul fichier, `assets/css/main.css`. C'est le seul fichier que les pages chargent.

```bash
npm run build:css    # compile une fois
npm run watch:css    # recompile à chaque sauvegarde
```

### Organisation SMACSS
| Dossier | Rôle |
| --- | --- |
| `abstracts/` | Variables Sass et **mixins** (morceaux de style réutilisables) |
| `theme/` | Les couleurs, typos et arrondis du site |
| `base/` | Le style par défaut des balises HTML |
| `layout/` | Les grandes zones de la page (classes `.l-…`) |
| `module/` | Un fichier par composant : carte, bouton, filtres, fiche… |
| `state/` | Les états temporaires (classes `.is-active`, `.is-hidden`…) |

### Nommage BEM
Chaque composant suit le schéma `bloc__element--modificateur`, par exemple `.carte__titre` ou `.badge--manhwa`. En SCSS, ça s'écrit de façon imbriquée avec `&__` et `&--`.

Le JavaScript s'appuie sur des attributs `data-…` plutôt que sur les classes : on peut renommer une classe CSS sans casser le JS.

---

## 5. La nouvelle DA : celle du portfolio

Le site reprend la DA de l'accueil de mon portfolio (dépôt `h-raph/Portfolio`) : un **lo-fi d'automne**, avec des feuilles, un chat et deux ambiances.

- **Deux thèmes :** **nuit** (bleu nuit, par défaut) et **clair** (beige d'automne). Le bouton **soleil / lune** de l'en-tête bascule de l'un à l'autre ; le choix est gardé dans `localStorage` (`public/assets/js/theme.js`, chargé dans le `<head>` pour éviter un flash de la mauvaise couleur). Toutes les couleurs sont des variables CSS (`--couleur-…`) générées depuis deux maps Sass (`$nuit` et `$clair`) dans `resources/scss/theme/_theme.scss`.
- **Ciel étoilé :** en thème nuit, le ciel du hero du portfolio est en fond fixe derrière tout le site : trois couches d'étoiles qui scintillent et deux étoiles filantes de temps en temps (`resources/scss/module/_ciel.scss`). Les étoiles sont placées au hasard par Sass à chaque compilation. Elles disparaissent en thème clair.
- **Couleurs :** orange d'automne en accent, crème, rouille (manga), bleu du soir (manhwa), mousse (manhua), or pour les favoris. Une lueur de lune (ou de soleil) éclaire le fond en haut à droite, et un léger **grain de pellicule** anime toute la page.
- **Typographies** (Google Fonts) : *Fraunces* pour les titres, *Nunito* pour le texte, *Caveat* pour les petits mots écrits à la main (« mes lectures », « l'histoire », « où j'en suis »…).
- **Logo :** une feuille qui tourne au survol, suivie de « MangaThèque. ».
- **En-tête :** transparent en haut de page, puis flouté avec une ombre dès qu'on défile. Les liens se soulignent d'une petite vague.
- **Boutons :** pilules arrondies en relief (ombre pleine dessous), avec une feuille qui pivote sur le bouton principal.
- **Cartes :** chaque œuvre est une photo-carte arrondie tenue par un **morceau de scotch**, qui penche un peu au survol. La cover de la fiche est montée de la même façon.
- **Bibliothèque vide et page 404 :** le chat du portfolio (qui remue la queue et cligne des yeux).
- **Pied de page :** le **crépuscule** du portfolio (nuit étoilée ou coucher de soleil selon le thème), sous une frise de feuilles.
- **Formes :** coins bien arrondis, pastilles pour les badges et les genres.

---

## 6. Version téléphone

- **Filtres repliables :** sur un écran étroit, le panneau des filtres est replié et il suffit de toucher « Filtres » pour l'ouvrir. Une petite pastille orange indique combien de filtres sont actifs. Le panneau reste ouvert d'une page à l'autre pendant la session, pour ne pas devoir le rouvrir à chaque filtre appliqué. Sur ordinateur, rien ne change.
- **Header :** sur téléphone, seule la feuille est affichée à la place du nom complet, pour que le menu et le bouton de thème tiennent sans déborder.
- **Utiliser le site depuis le téléphone (même Wi-Fi) :** lancer le serveur avec `php -S 0.0.0.0:8000` (le chemin complet est plus bas), puis ouvrir `http://192.168.1.73:8000` sur le téléphone. L'IP du Mac peut changer.

---

## 7. Tri A → Z, langue retirée, favoris

- **Tri par défaut :** la bibliothèque est maintenant classée de A à Z.
- **Langue de lecture supprimée :** le champ a disparu des formulaires, des cartes, de la fiche et des filtres, et la colonne a été retirée de la base.
- **Favoris :** une étoile sur chaque carte et un bouton sous la cover de la fiche. Elle devient dorée quand l'œuvre est en favori. Le clic s'enregistre sans recharger la page. Un filtre « ★ Favoris uniquement » permet de n'afficher que tes favoris.
- **Base de données :** le changement a été fait avec le script `sql/migrations/001_favoris_sans_langue.sql`, déjà exécuté sur ta base MAMP. Tes œuvres ont été conservées. Ce script ne sert que pour une base créée avant ce changement : une nouvelle installation n'a besoin que de `schema.sql`.

---

## 8. Possession en physique et suivi par volume

- **Bouton « Je l'ai en physique » :** sur la fiche d'une œuvre, et sous forme de case à cocher dans le formulaire d'ajout.
- **Suivi par volume :** en physique, le volume remplace le chapitre sur la carte (`Vol. 3 / 15`), la fiche, le formulaire et le bouton « +1 volume lu ». Le total vient d'AniList quand il est connu.
- **Filtre :** « Physique uniquement » n'affiche que les œuvres que tu possèdes.
- **Rien n'est perdu :** chapitre et volume sont enregistrés séparément. Si tu décoches le physique, tu retrouves ton chapitre.
- **Base de données :** script `sql/migrations/002_physique_volumes.sql`, à lancer une fois sur chaque base (MAMP et alwaysdata). Tes œuvres sont conservées.

---

## Pour lancer le site

1. Démarrer **MAMP**.
2. Dans le dossier du projet :
   ```bash
   /Applications/MAMP/bin/php/php8.4.15/bin/php -S localhost:8000
   ```
3. Ouvrir http://localhost:8000
4. Après une modification du SCSS : `npm run build:css`, ou laisser tourner `npm run watch:css`.
