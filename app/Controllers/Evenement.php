<?php

namespace App\Controllers;

use App\Models\EvenementModel;
use App\Models\InscriptionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Page publique d'un événement et inscription des visiteurs (KAN-55).
 */
class Evenement extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function detail(int $idEvenement): string
    {
        $evenement = $this->trouverOuEchouer($idEvenement);

        return view('pages/evenement_detail', [
            'title'       => $evenement['titre'],
            'description' => $evenement['resume'],
            'evenement'   => $evenement,
            'ouvert'      => $this->inscriptionOuverte($evenement),
        ]);
    }

    public function inscrire(int $idEvenement): RedirectResponse
    {
        $evenement = $this->trouverOuEchouer($idEvenement);
        $retour    = site_url('evenements/' . $idEvenement);

        if (! $this->inscriptionOuverte($evenement)) {
            return redirect()->to($retour)->with('erreurs', ['general' => 'Les inscriptions à cet événement sont closes.']);
        }

        $inscription = [];

        foreach (['prenom', 'nom', 'email'] as $champ) {
            $valeur              = $this->request->getPost($champ);
            $inscription[$champ] = is_string($valeur) ? trim($valeur) : '';
        }
        $inscription['email'] = mb_strtolower($inscription['email']);

        $erreurs = [];
        if ($this->request->getPost('consentement') !== '1') {
            $erreurs['consentement'] = 'Votre accord est nécessaire pour vous inscrire.';
        }

        $modele = new InscriptionModel();
        if (! $modele->validate($inscription)) {
            $erreurs += $modele->errors();
        }

        if ($erreurs !== []) {
            return redirect()->to($retour)->withInput()->with('erreurs', $erreurs);
        }

        $modele->inscrire($inscription + ['evenement_id' => $idEvenement]);

        // Même message pour une adresse déjà inscrite : la liste ne doit pas être devinable
        return redirect()->to($retour)->with('succes', 'Votre inscription est enregistrée.');
    }

    /**
     * On peut s'inscrire jusqu'au jour de l'événement inclus.
     *
     * @param array<string, mixed> $evenement
     */
    private function inscriptionOuverte(array $evenement): bool
    {
        $aujourdhui = new DateTimeImmutable('today', new DateTimeZone('Europe/Paris'));

        return $evenement['date_evenement'] >= $aujourdhui->format('Y-m-d');
    }

    /**
     * @return array<string, mixed>
     */
    private function trouverOuEchouer(int $idEvenement): array
    {
        $evenement = (new EvenementModel())->find($idEvenement);

        if ($evenement === null) {
            throw PageNotFoundException::forPageNotFound('Cet événement n’existe pas.');
        }

        return (array) $evenement;
    }
}
