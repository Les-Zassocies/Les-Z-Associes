<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section narrow">
    <h1>Newsletter</h1>
    <p class="lead">Recevez les nouvelles de l’association.</p>

    <?= $this->include('layouts/partials/messages') ?>

    <?= form_open(site_url('newsletter'), ['class' => 'form']) ?>
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

        <label class="checkbox">
            <input type="checkbox" name="consentement" value="1" required>
            <span>J’accepte que mon adresse soit enregistrée pour recevoir la newsletter. Je peux me désinscrire à tout moment.</span>
        </label>

        <button class="btn btn-primary" type="submit">M’inscrire</button>
    <?= form_close() ?>

    <p><a href="<?= site_url('newsletter/desinscription') ?>">Se désinscrire</a></p>
</section>
<?= $this->endSection() ?>
