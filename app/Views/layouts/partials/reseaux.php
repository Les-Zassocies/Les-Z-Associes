<?php
/**
 * Liens vers les réseaux sociaux (footer et page contact) : logo + nom.
 *
 * Variables : $association (Config\Association), $classe (classe CSS de la liste).
 */
?>
<ul class="<?= esc($classe ?? 'socials', 'attr') ?>">
    <?php foreach ($association->reseaux as $nom => $url) : ?>
        <?php $logo = $association->logosReseaux[$nom] ?? ''; ?>
        <li>
            <?php if ($url !== '') : ?>
                <a class="social-card" href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener noreferrer">
                    <?php if ($logo !== '') : ?>
                        <img src="<?= esc(base_url($logo), 'attr') ?>" alt="" width="40" height="40" loading="lazy">
                    <?php endif ?>
                    <span><?= esc($nom) ?><span class="sr-only"> (nouvel onglet)</span></span>
                </a>
            <?php else : ?>
                <span class="social-card is-inactive">
                    <?php if ($logo !== '') : ?>
                        <img src="<?= esc(base_url($logo), 'attr') ?>" alt="" width="40" height="40" loading="lazy">
                    <?php endif ?>
                    <span><?= esc($nom) ?></span>
                </span>
            <?php endif ?>
        </li>
    <?php endforeach ?>
</ul>
