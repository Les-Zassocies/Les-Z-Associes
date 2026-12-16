<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section narrow">
    <h1>Se désinscrire</h1>
    <p class="lead">Votre adresse sera supprimée de la liste de la newsletter.</p>

    <?= $this->include('layouts/partials/messages') ?>

    <?= form_open(site_url('newsletter/desinscription'), ['class' => 'form']) ?>
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

        <button class="btn btn-primary" type="submit">Me désinscrire</button>
    <?= form_close() ?>

    <p><a href="<?= site_url('newsletter') ?>">← Retour à la newsletter</a></p>
</section>
<?= $this->endSection() ?>
