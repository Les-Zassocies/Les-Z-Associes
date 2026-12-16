<?php
// Menu principal : chemin => libellé
$menu = [
    '/'           => 'Accueil',
    'association' => 'L’association',
    'actions'     => 'Nos actions',
    'actualites'  => 'Actualités',
    'benevole'    => 'Devenir bénévole',
    'contact'     => 'Contact',
    'adherer'     => 'Adhérer',
];
?>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= site_url('/') ?>">
            <img src="<?= base_url('assets/img/favicon.svg') ?>" alt="" width="32" height="32">
            <span>Les Z’Associés</span>
        </a>

        <button class="theme-toggle" type="button" aria-pressed="false" hidden>
            <span class="sr-only">Mode sombre</span>
            <span aria-hidden="true">◐</span>
        </button>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu">
            <span class="sr-only">Menu</span>
            <span aria-hidden="true">☰</span>
        </button>

        <nav class="menu" id="menu" aria-label="Menu principal">
            <ul>
                <?php foreach ($menu as $path => $label) : ?>
                    <li><a href="<?= site_url($path) ?>"<?= url_is($path) || ($path !== '/' && url_is($path . '/*')) ? ' aria-current="page"' : '' ?>><?= esc($label) ?></a></li>
                <?php endforeach ?>
                <li><a class="btn btn-primary" href="<?= site_url('don') ?>">Faire un don ↗</a></li>
            </ul>
        </nav>
    </div>
</header>
