<?php
/**
 * Carte de don posée à droite de la bannière (KAN-48, KAN-49).
 *
 * Variables : $montants, $minEuros, $maxEuros, $erreurs, $merci, $etape, $lienCagnotte.
 * Le contenu change d'étape en étape avec JavaScript ; sans JavaScript, toutes les étapes sont affichées.
 */

/** Message d'erreur d'un champ, relié à son input par aria-describedby. */
$erreur = static fn (string $champ): string => (string) ($erreurs[$champ] ?? '');
?>
<section class="don-carte" id="don-formulaire" aria-labelledby="don-carte-titre"
         data-etape="<?= (int) $etape ?>" data-min="<?= esc((string) $minEuros, 'attr') ?>" data-max="<?= esc((string) $maxEuros, 'attr') ?>">
    <header class="don-carte-entete">
        <p class="don-carte-titre" id="don-carte-titre">Votre don</p>
        <?php if ($merci === null) : ?>
            <div class="don-progression" data-don-progression hidden>
                <p>Étape <span data-don-numero>1</span> sur 3</p>
                <div class="don-barre" aria-hidden="true"><span data-don-barre></span></div>
            </div>
        <?php endif ?>
    </header>

    <div class="don-carte-corps">
        <?php if ($merci !== null) : ?>
            <div class="don-merci" tabindex="-1">
                <h2>Merci <?= esc($merci['prenom']) ?> !</h2>
                <?php if ($lienCagnotte !== '') : ?>
                    <p>Votre don de <strong><?= esc($merci['montant']) ?></strong> est enregistré. Pour le régler, rendez-vous sur la cagnotte de l’association.</p>
                    <a class="btn btn-primary" href="<?= esc($lienCagnotte, 'attr') ?>" target="_blank" rel="noopener noreferrer">Régler mon don<span class="sr-only"> (nouvel onglet)</span></a>
                <?php else : ?>
                    <p>Votre don de <strong><?= esc($merci['montant']) ?></strong> est bien enregistré. L’association vous contactera pour le finaliser.</p>
                <?php endif ?>
                <?php // Le paramètre force le rechargement : sans lui, le lien pointerait vers la même adresse que la page de remerciement ?>
                <a class="btn btn-outline" href="<?= site_url('don') ?>?nouveau#don-formulaire">Faire un autre don</a>
            </div>
        <?php else : ?>
            <h2 class="don-etape-titre" data-don-titre tabindex="-1">Faire un don</h2>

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
                            <span>Montant libre</span>
                        </label>
                    </div>
                    <div class="don-libre" data-don-libre>
                        <label for="montant_libre">Montant en euros</label>
                        <div class="don-libre-champ">
                            <input type="text" id="montant_libre" name="montant_libre" inputmode="decimal" autocomplete="off" placeholder="Par exemple 35"
                                   value="<?= esc(old('montant_libre', '', false), 'attr') ?>"
                                   <?= $erreur('montant') !== '' ? 'aria-invalid="true" aria-describedby="montant-erreur"' : '' ?>>
                            <span aria-hidden="true">€</span>
                        </div>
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
                    <?php if ($lienCagnotte !== '') : ?>
                        <p class="form-note">Aucun paiement n’est pris sur ce site : une fois votre don enregistré, vous pourrez le régler sur la cagnotte de l’association.</p>
                    <?php else : ?>
                        <p class="form-note">Aucun paiement n’est demandé maintenant : l’association vous recontacte pour finaliser votre don.</p>
                    <?php endif ?>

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
</section>
