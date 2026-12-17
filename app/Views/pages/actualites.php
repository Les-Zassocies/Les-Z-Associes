<?php

use CodeIgniter\I18n\Time;

$joursAvecEvenement = array_column($evenementsMois, 'date_evenement');
$titreMois          = ucfirst(Time::parse($calendrier->premierJour->format('Y-m-d'), null, 'fr_FR')->toLocalizedString('MMMM yyyy'));
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">Actualités &amp; événements</p>
    <h1>Ce qui nous rassemble.</h1>
    <p class="lead">Collectes, rencontres et moments de solidarité.</p>
</section>

<section class="container section" aria-labelledby="titre-evenements">
    <div class="section-head">
        <h2 id="titre-evenements">Événements</h2>
        <a class="btn btn-primary" href="<?= site_url('evenements') ?>">Voir tous les événements</a>
    </div>
    <?php if ($evenements === []) : ?>
        <p class="empty">Aucun événement pour le moment.</p>
    <?php else : ?>
        <div class="carrousel<?= count($evenements) === 1 ? ' carrousel-fixe' : '' ?>" data-carrousel>
            <div class="carrousel-cadre">
                <ul class="carrousel-fil">
                    <?php foreach ($evenements as $evenement) : ?>
                        <li class="event" data-a-venir="<?= $evenement['date_evenement'] >= $aujourdhui ? '1' : '0' ?>">
                            <img src="<?= esc(base_url($evenement['image'] ?: 'assets/img/solidarite.jpg'), 'attr') ?>" alt="">
                            <div class="event-body">
                                <time datetime="<?= esc($evenement['date_evenement'], 'attr') ?>"><?= esc(Time::parse($evenement['date_evenement'], null, 'fr_FR')->toLocalizedString('d MMMM yyyy')) ?></time><?= $evenement['date_evenement'] < $aujourdhui ? ' · Passé' : '' ?>

                                <h3><a href="<?= site_url('evenements/' . $evenement['id']) ?>"><?= esc($evenement['titre']) ?></a></h3>
                                <p><?= esc($evenement['resume']) ?></p>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
                <button class="carrousel-fleche carrousel-avant" type="button" data-sens="-1" hidden><span class="sr-only">Événement précédent</span><span aria-hidden="true">‹</span></button>
                <button class="carrousel-fleche carrousel-apres" type="button" data-sens="1" hidden><span class="sr-only">Événement suivant</span><span aria-hidden="true">›</span></button>
            </div>
            <button class="carrousel-pause" type="button" hidden>Mettre en pause</button>
        </div>
    <?php endif ?>
</section>

<div class="container section">
    <section class="calendar" id="calendrier" aria-labelledby="titre-calendrier">
        <div class="calendar-head">
            <h2 id="titre-calendrier"><?= esc($titreMois) ?></h2>
            <nav aria-label="Changer de mois">
                <a href="<?= site_url('actualites?mois=' . $calendrier->moisPrecedent()) ?>#calendrier"><span class="sr-only">Mois précédent</span><span aria-hidden="true">‹</span></a>
                <a href="<?= site_url('actualites?mois=' . $calendrier->moisSuivant()) ?>#calendrier"><span class="sr-only">Mois suivant</span><span aria-hidden="true">›</span></a>
            </nav>
        </div>

        <table aria-labelledby="titre-calendrier">
            <thead>
                <tr>
                    <?php foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $nomJour) : ?>
                        <th scope="col"><abbr title="<?= $nomJour ?>"><?= $nomJour[0] ?></abbr></th>
                    <?php endforeach ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($calendrier->semaines() as $semaine) : ?>
                    <tr>
                        <?php foreach ($semaine as $jour) : ?>
                            <?php if ($jour === null) : ?>
                                <td></td>
                            <?php elseif (in_array($jour->format('Y-m-d'), $joursAvecEvenement, true)) : ?>
                                <td><span class="event-day"><?= $jour->format('j') ?><span class="sr-only"> (événement)</span></span></td>
                            <?php else : ?>
                                <td><?= $jour->format('j') ?></td>
                            <?php endif ?>
                        <?php endforeach ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

        <?php if ($evenementsMois === []) : ?>
            <p>Aucun événement ce mois-ci.</p>
        <?php else : ?>
            <ul class="calendar-events">
                <?php foreach ($evenementsMois as $evenement) : ?>
                    <li><strong><?= esc(Time::parse($evenement['date_evenement'], null, 'fr_FR')->toLocalizedString('d MMMM')) ?></strong> : <?= esc($evenement['titre']) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </section>
</div>

<section class="container section" id="liste" aria-labelledby="titre-actualites">
    <h2 id="titre-actualites">Actualités</h2>
    <?php if ($actualites === []) : ?>
        <p class="empty">Aucune actualité pour le moment.</p>
    <?php else : ?>
        <div class="missions news-cards">
            <?php foreach ($actualites as $actualite) : ?>
                <article class="mission">
                    <?php if ($actualite['image']) : ?>
                        <img class="news-image" src="<?= esc(base_url($actualite['image']), 'attr') ?>" alt="" loading="lazy">
                    <?php endif ?>
                    <div class="mission-body">
                        <time class="eyebrow" datetime="<?= esc($actualite['date_publication'], 'attr') ?>"><?= esc(Time::parse($actualite['date_publication'], null, 'fr_FR')->toLocalizedString('d MMMM yyyy')) ?></time>
                        <h3><?= esc($actualite['titre']) ?></h3>
                        <p><?= esc($actualite['extrait']) ?></p>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
        <?php if ($pager->getPageCount() > 1) : ?>
            <?= $pager->links('default', 'site') ?>
        <?php endif ?>
    <?php endif ?>
</section>
<script src="<?= base_url('assets/js/carrousel.js') ?>" defer></script>
<?= $this->endSection() ?>
