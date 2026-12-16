<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section narrow">
    <h1>Devenir bénévole</h1>
    <p class="lead">Rejoignez l’équipe des bénévoles des Z’Associés. Laissez-nous vos coordonnées : l’association vous recontactera. Aucun paiement n’est demandé.</p>

    <?= $this->include('layouts/partials/messages') ?>

    <?= form_open(site_url('benevole'), ['class' => 'form']) ?>
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= esc(old('prenom', '', false), 'attr') ?>" maxlength="100" autocomplete="given-name" required>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= esc(old('nom', '', false), 'attr') ?>" maxlength="100" autocomplete="family-name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

        <label for="telephone">Téléphone (facultatif)</label>
        <input type="tel" id="telephone" name="telephone" value="<?= esc(old('telephone', '', false), 'attr') ?>" maxlength="20" autocomplete="tel">

        <label for="message">Vos disponibilités et motivations (facultatif)</label>
        <textarea id="message" name="message" rows="5" maxlength="2000"><?= esc(old('message', '', false)) ?></textarea>

        <label class="checkbox">
            <input type="checkbox" name="consentement_photos" value="1"<?= old('consentement_photos', '', false) === '1' ? ' checked' : '' ?>>
            <span>J’autorise l’association Les Z’Associés à diffuser, sur son site internet et ses supports de communication, les photographies sur lesquelles je pourrais apparaître lors des missions et événements. Ce consentement est facultatif et révocable à tout moment (voir la <a href="<?= site_url('confidentialite') ?>">politique de confidentialité</a>).</span>
        </label>

        <label class="checkbox">
            <input type="checkbox" name="consentement" value="1" required>
            <span>J’accepte que ces informations soient enregistrées par l’association pour traiter ma candidature.</span>
        </label>

        <button class="btn btn-primary" type="submit">Envoyer ma candidature</button>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
