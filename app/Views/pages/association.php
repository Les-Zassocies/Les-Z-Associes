<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">L’association · Les Z’Associés</p>
    <h1>Les Z’Associés</h1>
    <p class="lead">Au Havre, nous nous rassemblons autour de la solidarité.</p>
    <img class="rounded banner" src="<?= base_url('assets/img/solidarite.jpg') ?>" alt="Des mains réunies en signe de solidarité">
</section>

<section class="container section">
    <h2>Derrière les actions,<br>une histoire à partager.</h2>
    <p>Les Z’Associés est une association humanitaire basée au Havre.</p>
</section>

<section class="band band-dark">
    <div class="container">
        <h2>Nos objectifs ?</h2>
        <p class="lead">Merci aux bénévoles, aux partenaires et à tous nos soutiens.</p>
        <div class="cards">
            <article class="card">
                <h3>Les bénévoles</h3>
                <p>Du temps, de l’énergie et des idées au service des autres.</p>
            </article>
            <article class="card">
                <h3>Les partenaires</h3>
                <p>Des soutiens précieux pour faire avancer nos projets.</p>
            </article>
            <article class="card">
                <h3>Les contributeurs</h3>
                <p>Chaque aide mérite d’être reconnue et remerciée.</p>
            </article>
        </div>
    </div>
</section>

<section class="band band-yellow">
    <div class="container">
        <h2>Nos valeurs prennent vie sur le terrain.</h2>
        <a class="btn btn-dark" href="<?= site_url('actions') ?>">Découvrir nos actions ↗</a>
    </div>
</section>
<?= $this->endSection() ?>
