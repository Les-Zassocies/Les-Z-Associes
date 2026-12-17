<?php

use CodeIgniter\I18n\Time;

?>
<ul class="missions">
    <?php foreach ($evenements as $evenement) : ?>
        <li class="event">
            <img src="<?= esc(base_url($evenement['image'] ?: 'assets/img/solidarite.jpg'), 'attr') ?>" alt="" loading="lazy">
            <div class="event-body">
                <time datetime="<?= esc($evenement['date_evenement'], 'attr') ?>"><?= esc(Time::parse($evenement['date_evenement'], null, 'fr_FR')->toLocalizedString('d MMMM yyyy')) ?></time>
                <h3><a href="<?= site_url('evenements/' . $evenement['id']) ?>"><?= esc($evenement['titre']) ?></a></h3>
                <p><?= esc($evenement['resume']) ?></p>
            </div>
        </li>
    <?php endforeach ?>
</ul>
