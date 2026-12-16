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
    ],
];
// TODO : renseigner les adresses des comptes de l'association
$reseaux = ['Instagram' => '#', 'Facebook' => '#', 'TikTok' => '#', 'Snapchat' => '#'];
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

        <h2 class="footer-title">Suivez-nous</h2>
        <ul class="socials">
            <?php foreach ($reseaux as $nom => $url) : ?>
                <li><a href="<?= esc($url, 'attr') ?>"><?= esc($nom) ?> ↗</a></li>
            <?php endforeach ?>
        </ul>

        <p class="legal">
            <a href="<?= site_url('mentions-legales') ?>">Mentions légales</a> ·
            <a href="<?= site_url('confidentialite') ?>">Confidentialité</a><br>
            <a href="<?= site_url('cookies') ?>">Gérer les cookies</a>
        </p>
    </div>
</footer>
