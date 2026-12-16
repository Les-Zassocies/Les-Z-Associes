<?php if (session('succes') !== null) : ?>
    <p class="alert alert-success" role="status"><?= esc(session('succes')) ?></p>
<?php endif ?>
<?php if (session('erreurs') !== null) : ?>
    <div class="alert alert-error" role="alert">
        <p>Le formulaire n’a pas été envoyé :</p>
        <ul>
            <?php foreach (session('erreurs') as $erreur) : ?>
                <li><?= esc($erreur) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>
