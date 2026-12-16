<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section narrow">
    <h1>Adhérer à l’association</h1>
    <p class="lead">Laissez-nous vos coordonnées : l’association vous recontactera. Aucun paiement n’est demandé en ligne.</p>

    <?= $this->include('layouts/partials/messages') ?>

    <?= form_open(site_url('adherer'), ['class' => 'form']) ?>
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= esc(old('prenom', '', false), 'attr') ?>" maxlength="100" autocomplete="given-name" required>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= esc(old('nom', '', false), 'attr') ?>" maxlength="100" autocomplete="family-name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

        <label for="telephone">Téléphone (facultatif)</label>
        <input type="tel" id="telephone" name="telephone" value="<?= esc(old('telephone', '', false), 'attr') ?>" maxlength="20" autocomplete="tel">

        <label for="message">Message (facultatif)</label>
        <textarea id="message" name="message" rows="5" maxlength="2000"><?= esc(old('message', '', false)) ?></textarea>

        <label class="checkbox">
            <input type="checkbox" name="consentement" value="1" required>
            <span>J’accepte que ces informations soient enregistrées par l’association pour traiter ma demande d’adhésion.</span>
        </label>

        <button class="btn btn-primary" type="submit">Envoyer ma demande</button>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
