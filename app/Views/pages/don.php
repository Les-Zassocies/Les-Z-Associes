<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$association = config('Association');

/** Message d'erreur d'un champ, relié à son input par aria-describedby. */
$erreur = static fn (string $champ): string => (string) ($erreurs[$champ] ?? '');
?>
<section class="don-hero">
    <img src="<?= base_url($association->banniere) ?>" alt="" width="1200" height="750" fetchpriority="high">
    <div class="container don-hero-contenu">
        <p class="eyebrow">Faire un don</p>
        <h1>Votre don aide l’association à agir au Havre.</h1>
        <p class="lead">Collectes, distributions, actions de solidarité : chaque don soutient nos missions sur le terrain.</p>
        <a class="btn btn-primary" href="#don-formulaire" data-don-ouvrir>Faire un don</a>
    </div>
</section>

<section class="container section">
    <h2>Comment ça se passe ?</h2>
    <ol class="don-etapes-liste">
        <li>
            <span class="don-numero" aria-hidden="true">1</span>
            <h3>Choisissez un montant</h3>
            <p>Un montant proposé, ou le vôtre : à partir de 1 €.</p>
        </li>
        <li>
            <span class="don-numero" aria-hidden="true">2</span>
            <h3>Laissez vos coordonnées</h3>
            <p>Uniquement ce qu’il faut pour que l’association puisse vous répondre.</p>
        </li>
        <li>
            <span class="don-numero" aria-hidden="true">3</span>
            <h3>L’association vous recontacte</h3>
            <p>Le paiement en ligne n’est pas encore ouvert : votre don est enregistré et finalisé avec vous.</p>
        </li>
    </ol>
</section>

<section class="band band-dark">
    <div class="container band-row">
        <div>
            <h2>À quoi servent vos dons ?</h2>
            <p class="lead">À financer les actions de solidarité de l’association. Découvrez-les avant de vous décider.</p>
        </div>
        <a class="btn btn-primary" href="<?= site_url('actions') ?>">Voir nos actions</a>
    </div>
</section>

<section class="container section narrow">
    <h2>Questions fréquentes</h2>
    <details class="don-faq">
        <summary>Mon paiement est-il pris en ligne ?</summary>
        <p>Pas pour le moment. Votre don est enregistré, puis l’association vous contacte pour le finaliser.</p>
    </details>
    <details class="don-faq">
        <summary>Puis-je obtenir un reçu fiscal ?</summary>
        <p>Pour toute question sur un reçu, écrivez-nous depuis la <a href="<?= site_url('contact') ?>">page Contact</a>.</p>
    </details>
    <details class="don-faq">
        <summary>Que devient mon adresse e-mail ?</summary>
        <p>Elle sert uniquement à vous répondre au sujet de votre don. Consultez notre <a href="<?= site_url('confidentialite') ?>">politique de confidentialité</a>.</p>
    </details>
</section>

<dialog class="don-modale" id="don-formulaire" aria-labelledby="don-titre"
        data-ouvrir="<?= $ouvrir ? '1' : '0' ?>" data-etape="<?= (int) $etape ?>"
        data-min="<?= esc((string) $minEuros, 'attr') ?>" data-max="<?= esc((string) $maxEuros, 'attr') ?>">
    <div class="don-modale-corps">
        <button class="don-fermer" type="button" data-don-fermer>
            <span class="sr-only">Fermer</span><span aria-hidden="true">×</span>
        </button>

        <?php if ($merci !== null) : ?>
            <div class="don-merci" tabindex="-1" data-don-merci>
                <p class="eyebrow">Don enregistré</p>
                <h2 id="don-titre">Merci <?= esc($merci['prenom']) ?> !</h2>
                <p>Votre don de <strong><?= esc($merci['montant']) ?></strong> est bien enregistré. L’association vous contactera pour le finaliser.</p>
                <button class="btn btn-primary" type="button" data-don-fermer>Fermer</button>
            </div>
        <?php else : ?>
            <div class="don-progression" data-don-progression hidden>
                <p>Étape <span data-don-numero>1</span> sur 3</p>
                <div class="don-barre" aria-hidden="true"><span data-don-barre></span></div>
            </div>

            <h2 id="don-titre" data-don-titre tabindex="-1">Faire un don</h2>

            <?php if ($erreurs !== []) : ?>
                <div class="alert alert-error" role="alert">
                    <p>Votre don n’a pas été enregistré. Vérifiez les champs signalés.</p>
                </div>
            <?php endif ?>

            <?= form_open(site_url('don'), ['class' => 'form don-form', 'data-don-form' => '']) ?>
                <fieldset class="don-panneau" data-don-panneau="1" data-titre="Choisissez un montant">
                    <legend>Choisissez un montant</legend>
                    <div class="don-montants">
                        <?php foreach ($montants as $montant) : ?>
                            <label class="don-montant">
                                <input type="radio" name="montant_choix" value="<?= $montant ?>"<?= (string) old('montant_choix', '50') === (string) $montant ? ' checked' : '' ?>>
                                <span><?= $montant ?> €</span>
                            </label>
                        <?php endforeach ?>
                        <label class="don-montant">
                            <input type="radio" name="montant_choix" value="libre"<?= old('montant_choix') === 'libre' ? ' checked' : '' ?>>
                            <span>Autre</span>
                        </label>
                    </div>
                    <div class="don-libre" data-don-libre>
                        <label for="montant_libre">Montant en euros</label>
                        <input type="text" id="montant_libre" name="montant_libre" inputmode="decimal" autocomplete="off" placeholder="Par exemple 35"
                               value="<?= esc(old('montant_libre', '', false), 'attr') ?>"
                               <?= $erreur('montant') !== '' ? 'aria-invalid="true" aria-describedby="montant-erreur"' : '' ?>>
                    </div>
                    <?php if ($erreur('montant') !== '') : ?>
                        <p class="don-erreur" id="montant-erreur"><?= esc($erreur('montant')) ?></p>
                    <?php endif ?>
                </fieldset>

                <fieldset class="don-panneau" data-don-panneau="2" data-titre="Vos coordonnées">
                    <legend>Vos coordonnées</legend>

                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" maxlength="100" autocomplete="given-name" required
                           value="<?= esc(old('prenom', '', false), 'attr') ?>"
                           <?= $erreur('prenom') !== '' ? 'aria-invalid="true" aria-describedby="prenom-erreur"' : '' ?>>
                    <?php if ($erreur('prenom') !== '') : ?><p class="don-erreur" id="prenom-erreur"><?= esc($erreur('prenom')) ?></p><?php endif ?>

                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" maxlength="100" autocomplete="family-name" required
                           value="<?= esc(old('nom', '', false), 'attr') ?>"
                           <?= $erreur('nom') !== '' ? 'aria-invalid="true" aria-describedby="nom-erreur"' : '' ?>>
                    <?php if ($erreur('nom') !== '') : ?><p class="don-erreur" id="nom-erreur"><?= esc($erreur('nom')) ?></p><?php endif ?>

                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" maxlength="254" autocomplete="email" required
                           value="<?= esc(old('email', '', false), 'attr') ?>"
                           <?= $erreur('email') !== '' ? 'aria-invalid="true" aria-describedby="email-erreur"' : '' ?>>
                    <?php if ($erreur('email') !== '') : ?><p class="don-erreur" id="email-erreur"><?= esc($erreur('email')) ?></p><?php endif ?>
                </fieldset>

                <fieldset class="don-panneau" data-don-panneau="3" data-titre="Vérifiez et validez">
                    <legend>Vérifiez et validez</legend>
                    <p class="don-recap" data-don-recap hidden></p>
                    <p class="form-note">Aucun paiement n’est demandé maintenant : l’association vous recontacte pour finaliser votre don.</p>

                    <label class="checkbox">
                        <input type="checkbox" name="consentement" value="1" required>
                        <span>J’accepte que ces informations soient enregistrées par l’association pour traiter mon don. <a href="<?= site_url('confidentialite') ?>">Politique de confidentialité</a></span>
                    </label>
                    <?php if ($erreur('consentement') !== '') : ?><p class="don-erreur"><?= esc($erreur('consentement')) ?></p><?php endif ?>
                </fieldset>

                <div class="don-actions">
                    <button class="btn btn-outline" type="button" data-don-precedent hidden>Retour</button>
                    <button class="btn btn-primary" type="button" data-don-suivant hidden>Continuer</button>
                    <button class="btn btn-primary" type="submit" data-don-valider>Valider mon don</button>
                </div>
            <?= form_close() ?>
        <?php endif ?>
    </div>
</dialog>

<script src="<?= base_url('assets/js/don.js') ?>" defer></script>
<?= $this->endSection() ?>
