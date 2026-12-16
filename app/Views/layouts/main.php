<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | Les Z’Associés</title>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
    <script src="<?= base_url('assets/js/theme.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <script src="<?= base_url('assets/js/main.js') ?>" defer></script>
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <?= $this->include('layouts/partials/header') ?>

    <main id="contenu">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layouts/partials/footer') ?>

    <?= $this->include('layouts/partials/cookies') ?>
    <script src="<?= base_url('assets/js/cookies.js') ?>" defer></script>
</body>
</html>
