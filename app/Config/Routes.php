<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('association', 'Home::association');
$routes->get('actions', 'Mission::index');
// 9 chiffres au plus : reste dans les limites d'un identifiant en base
$routes->get('actions/([0-9]{1,9})', 'Mission::detail/$1');
