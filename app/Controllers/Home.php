<?php

namespace App\Controllers;

use Config\Association;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/accueil', [
            'title'       => 'Accueil',
            'description' => 'Les Z’Associés, association humanitaire au Havre.',
        ]);
    }

    public function association(): string
    {
        return view('pages/association', [
            'title'       => 'L’association',
            'description' => 'Découvrir l’association Les Z’Associés, au Havre.',
            'association' => config(Association::class),
        ]);
    }
}
