<a class="lien-retour" href="<?= e(url('/')) ?>">← Retour à la bibliothèque</a>

<article class="fiche">
    <div class="fiche__couverture">
        <div class="fiche__cadre">
            <img class="fiche__image" src="<?= e(cover($oeuvre)) ?>" alt="Cover de <?= e($oeuvre['titre']) ?>">
        </div>
        <?php $classeFavori = 'favori--fiche'; require vue('partials/bouton-favori'); ?>
        <form method="post" class="fiche__action">
            <?= csrf_champ() ?>
            <input type="hidden" name="action" value="basculer_physique">
            <button class="bouton bouton--secondaire bouton--large <?= $oeuvre['physique'] ? 'is-active' : '' ?>" type="submit" aria-pressed="<?= $oeuvre['physique'] ? 'true' : 'false' ?>">
                <?= $oeuvre['physique'] ? '✓ En physique' : 'Je l\'ai en physique' ?>
            </button>
        </form>
        <?php if ($oeuvre['lien']): ?>
            <a class="bouton bouton--principal bouton--large" href="<?= e($oeuvre['lien']) ?>" target="_blank" rel="noopener">
                <?= $oeuvre['physique'] ? 'Lire en ligne' : 'Lire le chapitre ' . ((int) $oeuvre['chapitre_actuel'] + 1) ?>
            </a>
        <?php endif; ?>
        <form method="post" class="fiche__action">
            <?= csrf_champ() ?>
            <input type="hidden" name="action" value="progression_suivante">
            <button class="bouton bouton--secondaire bouton--large" type="submit"><?= $oeuvre['physique'] ? '+1 volume lu' : '+1 chapitre lu' ?></button>
        </form>
    </div>

    <div class="fiche__infos">
        <div class="fiche__badges">
            <span class="badge badge--<?= e($oeuvre['type']) ?>"><?= e(libelle(TYPES, $oeuvre['type'])) ?></span>
            <span class="badge badge--statut badge--<?= e(modificateur($oeuvre['statut_lecture'])) ?>"><?= e(libelle(STATUTS_LECTURE, $oeuvre['statut_lecture'])) ?></span>
            <?php if ($oeuvre['physique']): ?>
                <span class="badge badge--neutre">Physique</span>
            <?php endif; ?>
        </div>

        <h1 class="fiche__titre"><?= e($oeuvre['titre']) ?></h1>
        <?php if ($oeuvre['titre_alternatif']): ?>
            <p class="fiche__titre-alt"><?= e($oeuvre['titre_alternatif']) ?></p>
        <?php endif; ?>

        <dl class="fiche__details">
            <div class="fiche__detail">
                <dt class="fiche__detail-label">Progression</dt>
                <dd class="fiche__detail-valeur"><?= e(progression($oeuvre)) ?></dd>
            </div>
            <?php if ($oeuvre['statut_publication']): ?>
                <div class="fiche__detail">
                    <dt class="fiche__detail-label">Publication</dt>
                    <dd class="fiche__detail-valeur"><?= e(libelle(STATUTS_PUBLICATION, $oeuvre['statut_publication'])) ?></dd>
                </div>
            <?php endif; ?>
            <?php if ($oeuvre['annee']): ?>
                <div class="fiche__detail">
                    <dt class="fiche__detail-label">Année</dt>
                    <dd class="fiche__detail-valeur"><?= (int) $oeuvre['annee'] ?></dd>
                </div>
            <?php endif; ?>
            <div class="fiche__detail">
                <dt class="fiche__detail-label">Ajouté le</dt>
                <dd class="fiche__detail-valeur"><?= e(date('d/m/Y', strtotime($oeuvre['cree_le']))) ?></dd>
            </div>
        </dl>

        <?php if ($oeuvre['genres']): ?>
            <ul class="fiche__genres">
                <?php foreach ($oeuvre['genres'] as $genre): ?>
                    <li class="fiche__genre"><a class="fiche__genre-lien" href="<?= e(url('/')) ?>?genres[]=<?= urlencode($genre) ?>"><?= e(genre_fr($genre)) ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($oeuvre['resume']): ?>
            <h2 class="fiche__sous-titre"><span class="fiche__mot" aria-hidden="true">l'histoire</span>Résumé</h2>
            <p class="fiche__resume"><?= nl2br(e($oeuvre['resume'])) ?></p>
        <?php endif; ?>

        <?php if ($oeuvre['anilist_id']): ?>
            <form method="post" class="fiche__synchro">
                <?= csrf_champ() ?>
                <input type="hidden" name="action" value="synchroniser">
                <span class="fiche__synchro-texte">
                    Données AniList du <?= e(date('d/m/Y', strtotime($oeuvre['anilist_synchro_le'] ?? $oeuvre['cree_le']))) ?>
                    · <a class="fiche__synchro-lien" href="https://anilist.co/manga/<?= (int) $oeuvre['anilist_id'] ?>" target="_blank" rel="noopener">voir sur AniList</a>
                </span>
                <button class="bouton bouton--petit bouton--secondaire" type="submit">Actualiser</button>
            </form>
        <?php endif; ?>
    </div>
</article>

<section class="panneau">
    <h2 class="panneau__titre"><span class="panneau__mot" aria-hidden="true">où j'en suis</span>Ma lecture</h2>
    <form class="formulaire" method="post">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="modifier">

        <div class="formulaire__groupe">
            <label class="formulaire__label" for="titre">Titre</label>
            <input class="formulaire__champ" type="text" id="titre" name="titre" value="<?= e($oeuvre['titre']) ?>" required>
        </div>

        <div class="formulaire__groupe">
            <label class="formulaire__label" for="type">Type</label>
            <select class="formulaire__champ" id="type" name="type">
                <?php foreach (TYPES as $valeur => $libelle): ?>
                    <option value="<?= e($valeur) ?>" <?= $oeuvre['type'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="formulaire__ligne">
            <div class="formulaire__groupe">
                <label class="formulaire__label" for="statut_lecture">Statut de lecture</label>
                <select class="formulaire__champ" id="statut_lecture" name="statut_lecture">
                    <?php foreach (STATUTS_LECTURE as $valeur => $libelle): ?>
                        <option value="<?= e($valeur) ?>" <?= $oeuvre['statut_lecture'] === $valeur ? 'selected' : '' ?>><?= e($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="formulaire__groupe">
                <?php if ($oeuvre['physique']): ?>
                    <label class="formulaire__label" for="volume_actuel">Volume actuel</label>
                    <input class="formulaire__champ" type="number" min="0" id="volume_actuel" name="volume_actuel" value="<?= (int) $oeuvre['volume_actuel'] ?>">
                <?php else: ?>
                    <label class="formulaire__label" for="chapitre_actuel">Chapitre actuel</label>
                    <input class="formulaire__champ" type="number" min="0" id="chapitre_actuel" name="chapitre_actuel" value="<?= (int) $oeuvre['chapitre_actuel'] ?>">
                <?php endif; ?>
            </div>
        </div>

        <div class="formulaire__groupe">
            <label class="formulaire__label" for="lien">Lien de lecture</label>
            <input class="formulaire__champ" type="url" id="lien" name="lien" value="<?= e($oeuvre['lien']) ?>" placeholder="https://…">
        </div>

        <div class="formulaire__actions">
            <button class="bouton bouton--principal" type="submit">Enregistrer</button>
        </div>
    </form>

    <form class="panneau__danger" method="post" onsubmit="return confirm('Supprimer cette œuvre de ta bibliothèque ?');">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="supprimer">
        <button class="bouton bouton--danger" type="submit">Supprimer de la bibliothèque</button>
    </form>
</section>
