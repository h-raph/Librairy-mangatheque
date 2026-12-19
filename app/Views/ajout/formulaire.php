<header class="entete-page">
    <p class="entete-page__mot" aria-hidden="true">nouvelle trouvaille</p>
    <div class="entete-page__textes">
        <h1 class="entete-page__titre">Ajouter une lecture</h1>
        <p class="entete-page__compteur">Cherche l'œuvre sur AniList pour récupérer automatiquement le résumé, la cover, les genres et le statut.</p>
    </div>
</header>

<?php foreach ($erreurs as $erreur): ?>
    <p class="alerte alerte--erreur" role="alert"><?= e($erreur) ?></p>
<?php endforeach; ?>

<div class="l-ajout">
    <section class="recherche" data-recherche>
        <label class="recherche__label" for="recherche">Rechercher sur AniList</label>
        <div class="recherche__barre">
            <input class="recherche__champ" type="search" id="recherche" placeholder="Ex. Solo Leveling, One Piece…" autocomplete="off" data-recherche-champ>
            <span class="recherche__chargement" aria-hidden="true"></span>
        </div>
        <p class="recherche__message is-hidden" data-recherche-message></p>
        <ul class="recherche__resultats" data-recherche-resultats></ul>
    </section>

    <form class="formulaire" method="post" action="<?= e(url('ajouter')) ?>">
        <?= csrf_champ() ?>
        <input type="hidden" name="anilist_id" value="<?= e((string) $valeurs['anilist_id']) ?>" data-champ-anilist>

        <div class="apercu is-hidden" data-apercu>
            <img class="apercu__image" src="" alt="" data-apercu-image>
            <div class="apercu__infos">
                <p class="apercu__titre" data-apercu-titre></p>
                <p class="apercu__meta" data-apercu-meta></p>
                <p class="apercu__resume" data-apercu-resume></p>
            </div>
            <button class="bouton bouton--petit bouton--secondaire apercu__retirer" type="button" data-apercu-retirer>Retirer</button>
        </div>

        <div class="formulaire__groupe">
            <label class="formulaire__label" for="titre">Titre</label>
            <input class="formulaire__champ" type="text" id="titre" name="titre" value="<?= e($valeurs['titre']) ?>" data-champ-titre>
            <p class="formulaire__aide">Rempli automatiquement depuis AniList, modifiable.</p>
        </div>

        <div class="formulaire__groupe">
            <label class="formulaire__label" for="type">Type</label>
            <select class="formulaire__champ" id="type" name="type" data-champ-type>
                <?php foreach (TYPES as $valeur => $libelle): ?>
                    <option value="<?= e($valeur) ?>" <?= $valeurs['type'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="formulaire__ligne">
            <div class="formulaire__groupe">
                <label class="formulaire__label" for="statut_lecture">Statut de lecture</label>
                <select class="formulaire__champ" id="statut_lecture" name="statut_lecture">
                    <?php foreach (STATUTS_LECTURE as $valeur => $libelle): ?>
                        <option value="<?= e($valeur) ?>" <?= $valeurs['statut_lecture'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="formulaire__groupe <?= $valeurs['physique'] ? 'is-hidden' : '' ?>" data-progression-chapitre>
                <label class="formulaire__label" for="chapitre_actuel">Chapitre actuel</label>
                <input class="formulaire__champ" type="number" min="0" id="chapitre_actuel" name="chapitre_actuel" value="<?= (int) $valeurs['chapitre_actuel'] ?>">
            </div>
            <div class="formulaire__groupe <?= $valeurs['physique'] ? '' : 'is-hidden' ?>" data-progression-volume>
                <label class="formulaire__label" for="volume_actuel">Volume actuel</label>
                <input class="formulaire__champ" type="number" min="0" id="volume_actuel" name="volume_actuel" value="<?= (int) $valeurs['volume_actuel'] ?>">
            </div>
        </div>

        <label class="formulaire__option">
            <input class="formulaire__case" type="checkbox" name="physique" value="1" <?= $valeurs['physique'] ? 'checked' : '' ?> data-champ-physique>
            Je l'ai en physique (suivi par volume)
        </label>

        <div class="formulaire__groupe">
            <label class="formulaire__label" for="lien">Lien de lecture</label>
            <input class="formulaire__champ" type="url" id="lien" name="lien" value="<?= e($valeurs['lien']) ?>" placeholder="https://…">
        </div>

        <details class="formulaire__manuel" <?= $valeurs['resume'] || $valeurs['cover_url'] ? 'open' : '' ?>>
            <summary class="formulaire__manuel-titre">Saisie manuelle (si l'œuvre n'est pas sur AniList)</summary>
            <div class="formulaire__groupe">
                <label class="formulaire__label" for="cover_url">URL de la cover</label>
                <input class="formulaire__champ" type="url" id="cover_url" name="cover_url" value="<?= e($valeurs['cover_url']) ?>">
            </div>
            <div class="formulaire__groupe">
                <label class="formulaire__label" for="resume">Résumé</label>
                <textarea class="formulaire__champ formulaire__champ--texte" id="resume" name="resume" rows="5"><?= e($valeurs['resume']) ?></textarea>
            </div>
        </details>

        <div class="formulaire__actions">
            <button class="bouton bouton--principal" type="submit">Enregistrer</button>
            <a class="bouton bouton--secondaire" href="<?= e(url('/')) ?>">Annuler</a>
        </div>
    </form>
</div>
