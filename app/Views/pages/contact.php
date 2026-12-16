<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section narrow">
    <h1>Nous contacter</h1>
    <p class="lead">Une question, une proposition ? Écrivez-nous : votre message est transmis directement à l’association par e-mail.</p>

    <?= $this->include('layouts/partials/messages') ?>

    <?= form_open(site_url('contact'), ['class' => 'form']) ?>
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= esc(old('nom', '', false), 'attr') ?>" maxlength="100" autocomplete="name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

        <label for="sujet">Sujet (facultatif)</label>
        <input type="text" id="sujet" name="sujet" value="<?= esc(old('sujet', '', false), 'attr') ?>" maxlength="150">

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" maxlength="2000" required><?= esc(old('message', '', false)) ?></textarea>

        <button class="btn btn-primary" type="submit">Envoyer mon message</button>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
