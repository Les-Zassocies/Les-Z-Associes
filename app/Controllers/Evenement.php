<?php

namespace App\Controllers;

use App\Models\EvenementModel;
use App\Models\InscriptionModel;
use App\Models\PhotoEvenementModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Pages publiques des événements : inscription des visiteurs (KAN-55) et comptes rendus (KAN-31).
 */
class Evenement extends BaseController
{
    protected $helpers = ['url', 'form'];

    /**
     * Affiche les événements à venir, puis les événements passés.
     */
    public function index(): string
    {
        $modele = new EvenementModel();

        return view('pages/evenements', [
            'title'       => 'Nos événements',
            'description' => 'Les événements à venir et les comptes rendus de l’association Les Z’Associés, au Havre.',
            'aVenir'      => $modele->listerAVenir($this->aujourdhui()),
            'passes'      => $modele->paginerPasses($this->aujourdhui()),
            'pager'       => $modele->pager,
        ]);
    }

    public function detail(int $idEvenement): string
    {
        $evenement = $this->trouverOuEchouer($idEvenement);
        $ouvert    = $this->inscriptionOuverte($evenement);

        return view('pages/evenement_detail', [
            'title'       => $evenement['titre'],
            'description' => $evenement['resume'],
            'evenement'   => $evenement,
            'ouvert'      => $ouvert,
            'photos'      => $ouvert ? [] : (new PhotoEvenementModel())->pourEvenement($idEvenement),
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
        return $evenement['date_evenement'] >= $this->aujourdhui();
    }

    private function aujourdhui(): string
    {
        return (new DateTimeImmutable('today', new DateTimeZone('Europe/Paris')))->format('Y-m-d');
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
