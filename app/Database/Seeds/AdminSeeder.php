<?php

namespace App\Database\Seeds;

use App\Models\UtilisateurModel;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

/**
 * Crée le compte administrateur par défaut (KAN-35).
 *
 * L'identifiant et le mot de passe proviennent du fichier `.env`
 * (clés `admin.default.identifiant` et `admin.default.password`) :
 * aucun secret n'est écrit en dur dans le code. Si le mot de passe
 * n'est pas défini, le seeder n'insère rien et affiche un avertissement.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $identifiant = (string) env('admin.default.identifiant', 'admin');
        $motDePasse  = (string) env('admin.default.password', '');

        if ($motDePasse === '') {
            if (is_cli()) {
                CLI::write(
                    'AdminSeeder ignoré : définissez admin.default.password dans .env.',
                    'yellow'
                );
            }

            return;
        }

        $modele = new UtilisateurModel();

        // Évite de créer un doublon si le compte existe déjà.
        if ($modele->where('identifiant', $identifiant)->first() !== null) {
            return;
        }

        // Le mot de passe est haché automatiquement par le modèle (beforeInsert).
        $modele->insert([
            'identifiant'  => $identifiant,
            'mot_de_passe' => $motDePasse,
            'nom'          => 'Administrateur',
        ]);
    }
}
