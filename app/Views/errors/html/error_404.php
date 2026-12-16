<?php

// Page affichée pour toute adresse introuvable : reprend le gabarit du site
echo view('pages/introuvable', [
    'title'       => 'Page introuvable',
    'description' => 'Cette page n’existe pas ou n’est plus disponible.',
]);
