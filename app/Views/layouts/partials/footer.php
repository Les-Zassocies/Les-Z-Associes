<?php
$colonnes = [
    'Découvrir' => [
        'association' => 'L’association',
        'actions'     => 'Nos actions',
        'actualites'  => 'Actualités',
    ],
    'S’engager' => [
        'benevole' => 'Devenir bénévole',
        'don'      => 'Faire un don',
        'adherer'  => 'Adhérer',
    ],
    'Rester en lien' => [
        'contact'    => 'Nous contacter',
        'connexion'  => 'Espace adhérent',
        'evenements' => 'Nos événements',
        'newsletter' => 'Newsletter',
    ],
];
$association = config('Association');
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <p class="footer-brand">Les Z’Associés.</p>

            <?php foreach ($colonnes as $titre => $liens) : ?>
                <div>
                    <h2 class="footer-title"><?= esc($titre) ?></h2>
                    <ul>
                        <?php foreach ($liens as $path => $label) : ?>
                            <li><a href="<?= site_url($path) ?>"><?= esc($label) ?></a></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endforeach ?>
        </div>

        <address class="contact">
            <?php if ($association->email !== '') : ?>
                <a href="mailto:<?= esc($association->email, 'attr') ?>"><?= esc($association->email) ?></a>
            <?php else : ?>
                <span>E-mail à renseigner</span>
            <?php endif ?>
            <?php if ($association->telephone !== '') : ?>
                <a href="tel:<?= esc(str_replace(' ', '', $association->telephone), 'attr') ?>"><?= esc($association->telephone) ?></a>
            <?php else : ?>
                <span>Téléphone à renseigner</span>
            <?php endif ?>
            <span><?= esc($association->adresse) ?></span>
        </address>

        <h2 class="footer-title">Suivez-nous</h2>
        <ul class="socials">
            <?php foreach ($association->reseaux as $nom => $url) : ?>
                <li>
                    <?php if ($url !== '') : ?>
                        <a href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($nom) ?><span class="sr-only"> (nouvel onglet)</span></a>
                    <?php else : ?>
                        <span><?= esc($nom) ?></span>
                    <?php endif ?>
                </li>
            <?php endforeach ?>
        </ul>

        <p class="legal">
            <a href="<?= site_url('mentions-legales') ?>">Mentions légales</a> ·
            <a href="<?= site_url('confidentialite') ?>">Confidentialité</a><br>
            <a href="<?= site_url('cookies') ?>">Gérer les cookies</a>
        </p>
    </div>
</footer>
