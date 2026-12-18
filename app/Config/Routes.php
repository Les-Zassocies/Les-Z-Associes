<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('association', 'Home::association');
$routes->get('actions', 'Mission::index');
// 9 chiffres au plus : reste dans les limites d'un identifiant en base
$routes->get('actions/([0-9]{1,9})', 'Mission::detail/$1');
$routes->get('actualites', 'Actualite::index');
$routes->get('evenements', 'Evenement::index');
$routes->get('evenements/([0-9]{1,9})', 'Evenement::detail/$1');
// Inscription à un événement (KAN-55)
$routes->post('evenements/([0-9]{1,9})', 'Evenement::inscrire/$1');

// Contact : formulaire (KAN-32), messages transmis par e-mail et non stockés (KAN-33). CSRF global (KAN-44).
$routes->group('contact', static function (RouteCollection $routes): void {
    $routes->get('', 'Contact::index');
    $routes->post('', 'Contact::envoyer');
});

// Adhésion en ligne (KAN-53). Protection CSRF assurée globalement (KAN-44).
$routes->group('adherer', static function (RouteCollection $routes): void {
    $routes->get('', 'Adhesion::index');
    $routes->post('', 'Adhesion::envoyer');
});

// Devenir bénévole (KAN-21) avec consentement à la diffusion des photos (KAN-47). CSRF global (KAN-44).
$routes->group('benevole', static function (RouteCollection $routes): void {
    $routes->get('', 'Benevole::index');
    $routes->post('', 'Benevole::envoyer');
});

// Dons (KAN-48, KAN-49) : intention de don enregistrée, sans paiement en ligne. CSRF global (KAN-44).
$routes->group('don', static function (RouteCollection $routes): void {
    $routes->get('', 'Don::index');
    $routes->post('', 'Don::enregistrer');
});

// Newsletter (KAN-56). Protection CSRF assurée globalement (KAN-44).
$routes->group('newsletter', static function (RouteCollection $routes): void {
    $routes->get('', 'Newsletter::index');
    $routes->post('', 'Newsletter::inscrire');
    $routes->get('desinscription', 'Newsletter::pageDesinscription');
    $routes->post('desinscription', 'Newsletter::desinscrire');
});

/*
 * Espace d'administration (KAN-35).
 * Les routes de connexion sont publiques ; le reste de l'espace est protégé
 * par le filtre « auth » (voir app/Config/Filters.php et App\Filters\AuthFilter).
 * Protection CSRF assurée globalement (KAN-44).
 */
$routes->group('admin', static function (RouteCollection $routes): void {
    // Authentification (accessible sans être connecté).
    $routes->get('connexion', 'Admin\Auth::connexion');
    $routes->post('connexion', 'Admin\Auth::traiterConnexion');
    $routes->get('deconnexion', 'Admin\Auth::deconnexion');

    // Zone protégée : nécessite une session admin active.
    $routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
        $routes->get('', 'Admin\TableauBord::index');
        $routes->get('tableau-de-bord', 'Admin\TableauBord::index');

        // CRUD des actualités (KAN-36). Mutations en POST uniquement.
        $routes->get('actualites', 'Admin\Actualite::index');
        $routes->get('actualites/ajouter', 'Admin\Actualite::ajouter');
        $routes->post('actualites/ajouter', 'Admin\Actualite::creer');
        $routes->get('actualites/([0-9]{1,9})/modifier', 'Admin\Actualite::modifier/$1');
        $routes->post('actualites/([0-9]{1,9})/modifier', 'Admin\Actualite::mettreAJour/$1');
        $routes->get('actualites/([0-9]{1,9})/supprimer', 'Admin\Actualite::confirmerSuppression/$1');
        $routes->post('actualites/([0-9]{1,9})/supprimer', 'Admin\Actualite::supprimer/$1');

        // Photos par mission (KAN-37). Téléversement et suppression en POST.
        $routes->get('missions', 'Admin\MissionPhoto::index');
        $routes->get('missions/([0-9]{1,9})/photos', 'Admin\MissionPhoto::gerer/$1');
        $routes->post('missions/([0-9]{1,9})/photos', 'Admin\MissionPhoto::televerser/$1');
        $routes->post('missions/([0-9]{1,9})/photos/([0-9]{1,9})/supprimer', 'Admin\MissionPhoto::supprimer/$1/$2');

        // CRUD des événements (KAN-38). Mutations en POST uniquement.
        $routes->get('evenements', 'Admin\Evenement::index');
        $routes->get('evenements/ajouter', 'Admin\Evenement::ajouter');
        $routes->post('evenements/ajouter', 'Admin\Evenement::creer');
        $routes->get('evenements/([0-9]{1,9})/modifier', 'Admin\Evenement::modifier/$1');
        $routes->post('evenements/([0-9]{1,9})/modifier', 'Admin\Evenement::mettreAJour/$1');
        $routes->get('evenements/([0-9]{1,9})/supprimer', 'Admin\Evenement::confirmerSuppression/$1');
        $routes->post('evenements/([0-9]{1,9})/supprimer', 'Admin\Evenement::supprimer/$1');

        // Photos des comptes rendus (KAN-31). Téléversement et suppression en POST.
        $routes->get('evenements/([0-9]{1,9})/photos', 'Admin\EvenementPhoto::gerer/$1');
        $routes->post('evenements/([0-9]{1,9})/photos', 'Admin\EvenementPhoto::televerser/$1');
        $routes->post('evenements/([0-9]{1,9})/photos/([0-9]{1,9})/supprimer', 'Admin\EvenementPhoto::supprimer/$1/$2');

        // Inscriptions aux événements (KAN-55)
        $routes->get('evenements/([0-9]{1,9})/inscriptions', 'Admin\Inscription::index/$1');
        $routes->get('evenements/([0-9]{1,9})/inscriptions/export', 'Admin\Inscription::exporter/$1');

        // Édition des textes du site (KAN-38). Modification en POST.
        $routes->get('textes', 'Admin\Contenu::index');
        $routes->get('textes/([0-9]{1,9})/modifier', 'Admin\Contenu::modifier/$1');
        $routes->post('textes/([0-9]{1,9})/modifier', 'Admin\Contenu::mettreAJour/$1');

        // Coordonnées et réseaux sociaux (KAN-61).
        $routes->get('coordonnees', 'Admin\Reglage::index');
        $routes->post('coordonnees', 'Admin\Reglage::enregistrer');

        $routes->get('adhesions', 'Admin\Adhesion::index');
        $routes->get('adhesions/export', 'Admin\Adhesion::exporter');
        $routes->get('newsletter', 'Admin\Newsletter::index');
        $routes->get('newsletter/export', 'Admin\Newsletter::exporter');
    });
});

// Pages légales / RGPD (KAN-45)
$routes->get('mentions-legales', 'Legal::mentions');
$routes->get('confidentialite', 'Legal::confidentialite');
$routes->get('cookies', 'Legal::cookies');
