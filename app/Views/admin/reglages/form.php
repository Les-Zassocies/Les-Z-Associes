<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<?php
$erreurs = session()->getFlashdata('errors') ?? [];

/**
 * Message d'erreur d'un champ, rattaché à l'input par aria-describedby.
 */
$erreurChamp = static fn (string $champ): string => (string) ($erreurs[$champ] ?? '');
?>
<section class="admin-coordonnees">
    <header class="admin-page-entete">
        <h1>Coordonnées et réseaux sociaux</h1>
        <p>Ces informations apparaissent dans le pied de page, sur la page Contact et dans les pages légales.
            L’adresse e-mail reçoit aussi les messages du formulaire de contact.</p>
    </header>

    <?php if ($erreurs !== []) : ?>
        <div class="alerte alerte-erreur" role="alert">
            Certains champs sont invalides : corrigez-les puis enregistrez à nouveau.
        </div>
    <?php endif; ?>

    <?= form_open($action, ['class' => 'admin-carte-formulaire']) ?>
        <fieldset class="admin-groupe">
            <legend>Contact</legend>

            <div class="champ<?= $erreurChamp('email') !== '' ? ' champ-erreur' : '' ?>">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" maxlength="254" autocomplete="off"
                       value="<?= esc(old('email', $association->email, false), 'attr') ?>"
                       <?= $erreurChamp('email') !== '' ? 'aria-invalid="true" aria-describedby="email-erreur"' : '' ?>>
                <?php if ($erreurChamp('email') !== '') : ?>
                    <p class="champ-message" id="email-erreur"><?= esc($erreurChamp('email')) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ<?= $erreurChamp('telephone') !== '' ? ' champ-erreur' : '' ?>">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" maxlength="30" autocomplete="off"
                       value="<?= esc(old('telephone', $association->telephone, false), 'attr') ?>"
                       <?= $erreurChamp('telephone') !== '' ? 'aria-invalid="true" aria-describedby="telephone-erreur"' : '' ?>>
                <?php if ($erreurChamp('telephone') !== '') : ?>
                    <p class="champ-message" id="telephone-erreur"><?= esc($erreurChamp('telephone')) ?></p>
                <?php endif; ?>
            </div>

            <div class="champ champ-large<?= $erreurChamp('adresse') !== '' ? ' champ-erreur' : '' ?>">
                <label for="adresse">Adresse</label>
                <input type="text" id="adresse" name="adresse" maxlength="255" autocomplete="off"
                       value="<?= esc(old('adresse', $association->adresse, false), 'attr') ?>"
                       <?= $erreurChamp('adresse') !== '' ? 'aria-invalid="true" aria-describedby="adresse-erreur"' : '' ?>>
                <?php if ($erreurChamp('adresse') !== '') : ?>
                    <p class="champ-message" id="adresse-erreur"><?= esc($erreurChamp('adresse')) ?></p>
                <?php endif; ?>
            </div>
        </fieldset>

        <fieldset class="admin-groupe">
            <legend>Cagnotte en ligne</legend>
            <p class="admin-aide">Adresse de la page de cagnotte (Cotizup ou autre) vers laquelle la page « Faire un don » invite à régler. Laissez vide pour ne proposer aucun lien.</p>

            <div class="champ champ-large<?= $erreurChamp('lienCagnotte') !== '' ? ' champ-erreur' : '' ?>">
                <label for="lienCagnotte">Lien de la cagnotte</label>
                <input type="url" id="lienCagnotte" name="lienCagnotte" maxlength="255" placeholder="https://" autocomplete="off"
                       value="<?= esc(old('lienCagnotte', $association->lienCagnotte, false), 'attr') ?>"
                       <?= $erreurChamp('lienCagnotte') !== '' ? 'aria-invalid="true" aria-describedby="lienCagnotte-erreur"' : '' ?>>
                <?php if ($erreurChamp('lienCagnotte') !== '') : ?>
                    <p class="champ-message" id="lienCagnotte-erreur"><?= esc($erreurChamp('lienCagnotte')) ?></p>
                <?php endif; ?>
            </div>
        </fieldset>

        <fieldset class="admin-groupe">
            <legend>Réseaux sociaux</legend>
            <p class="admin-aide">Collez l’adresse complète du profil (https://…). Un champ vide masque le lien sur le site.</p>

            <?php $i = 0; foreach ($association->reseaux as $nom => $url) : ?>
                <?php
                $champ = 'reseau_' . $i;
                $logo  = $association->logosReseaux[$nom] ?? '';
                ?>
                <div class="champ champ-large champ-reseau<?= $erreurChamp($champ) !== '' ? ' champ-erreur' : '' ?>">
                    <?php if ($logo !== '') : ?>
                        <img class="champ-logo" src="<?= esc(base_url($logo), 'attr') ?>" alt="" width="36" height="36">
                    <?php endif; ?>
                    <div class="champ-reseau-corps">
                        <label for="<?= $champ ?>"><?= esc($nom) ?></label>
                        <input type="url" id="<?= $champ ?>" name="<?= $champ ?>" maxlength="255" placeholder="https://" autocomplete="off"
                               value="<?= esc(old($champ, $url, false), 'attr') ?>"
                               <?= $erreurChamp($champ) !== '' ? 'aria-invalid="true" aria-describedby="' . $champ . '-erreur"' : '' ?>>
                        <?php if ($erreurChamp($champ) !== '') : ?>
                            <p class="champ-message" id="<?= $champ ?>-erreur"><?= esc($erreurChamp($champ)) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php $i++; endforeach; ?>
        </fieldset>

        <div class="admin-form-actions admin-form-barre">
            <button type="submit" class="admin-bouton">Enregistrer</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
