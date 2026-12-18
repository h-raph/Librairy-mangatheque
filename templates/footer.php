<?php
/** @var string[] $scripts */
?>
    </main>

    <footer class="l-footer footer">
        <div class="l-container footer__inner">
            <svg class="footer__chat" aria-hidden="true"><use href="#chat"/></svg>
            <p class="footer__mot">bonne lecture&nbsp;!</p>
            <p class="footer__texte">Résumés, covers et genres fournis par <a class="footer__lien" href="https://anilist.co" target="_blank" rel="noopener">AniList</a>.</p>
        </div>
        <p class="footer__copy">MangaThèque · Raphaël Banquetti</p>
    </footer>

    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="<?= e(asset($script)) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
