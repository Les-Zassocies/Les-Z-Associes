<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">Contact</p>
    <h1>Vous voulez nous contacter ?</h1>
    <p class="lead">Une question, une idée ou envie de nous rejoindre ? Écrivez-nous.</p>
</section>

<section class="container section narrow" id="formulaire">
    <div class="form-card">
        <h2>Écrivez-nous</h2>
        <p>* Champs obligatoires</p>

        <?= $this->include('layouts/partials/messages') ?>

        <?= form_open(site_url('contact'), ['class' => 'form']) ?>
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" value="<?= esc(old('prenom', '', false), 'attr') ?>" maxlength="100" autocomplete="given-name" required>

            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" value="<?= esc(old('nom', '', false), 'attr') ?>" maxlength="100" autocomplete="family-name" required>

            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

            <label for="objet">Objet *</label>
            <select id="objet" name="objet" required>
                <?php foreach ($objets as $code => $libelle) : ?>
                    <option value="<?= esc($code, 'attr') ?>"<?= old('objet') === $code ? ' selected' : '' ?>><?= esc($libelle) ?></option>
                <?php endforeach ?>
            </select>

            <label for="message">Message *</label>
            <textarea id="message" name="message" rows="6" maxlength="2000" required><?= esc(old('message', '', false)) ?></textarea>

            <p class="form-note">Vos coordonnées servent à vous répondre. Consultez notre <a href="<?= site_url('confidentialite') ?>">politique de confidentialité</a>.</p>

            <button class="btn btn-primary" type="submit">Envoyer mon message</button>
        <?= form_close() ?>
    </div>
</section>
<?= $this->endSection() ?>
