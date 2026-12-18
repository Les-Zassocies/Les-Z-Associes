<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titre ?? 'Administration') ?> — Les Z'Associés</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body class="admin">
    <header class="admin-entete">
        <a class="admin-logo" href="<?= site_url('admin') ?>">Les Z'Associés · Admin</a>

        <?php if (session()->get('estConnecte')) : ?>
            <nav class="admin-nav">
                <a class="admin-lien" href="<?= site_url('admin') ?>">Tableau de bord</a>
                <a class="admin-lien" href="<?= site_url('admin/actualites') ?>">Actualités</a>
                <a class="admin-lien" href="<?= site_url('admin/missions') ?>">Photos missions</a>
                <a class="admin-lien" href="<?= site_url('admin/evenements') ?>">Événements</a>
                <a class="admin-lien" href="<?= site_url('admin/textes') ?>">Textes</a>
                <a class="admin-lien" href="<?= site_url('admin/coordonnees') ?>">Coordonnées</a>
                <span class="admin-utilisateur"><?= esc(session()->get('nom')) ?></span>
                <a class="admin-bouton" href="<?= site_url('admin/deconnexion') ?>">Déconnexion</a>
            </nav>
        <?php endif; ?>
    </header>

    <main class="admin-contenu">
        <?php if (session()->getFlashdata('erreur')) : ?>
            <p class="alerte alerte-erreur"><?= esc(session()->getFlashdata('erreur')) ?></p>
        <?php endif; ?>

        <?php if (session()->getFlashdata('succes')) : ?>
            <p class="alerte alerte-succes"><?= esc(session()->getFlashdata('succes')) ?></p>
        <?php endif; ?>

        <?= $this->renderSection('contenu') ?>
    </main>
</body>
</html>
