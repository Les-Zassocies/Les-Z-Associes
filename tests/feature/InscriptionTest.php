<?php

use App\Models\EvenementModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class InscriptionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testInscritUneSeuleFois(): void
    {
        $id = $this->evenement('+1 week');

        $this->inscrire($id, ['email' => 'Camille@Example.org']);
        $this->inscrire($id, ['email' => 'camille@example.org']);

        $this->seeNumRecords(1, 'inscriptions_evenements', ['evenement_id' => $id]);
    }

    public function testRefuseSansConsentement(): void
    {
        $this->inscrire($this->evenement('+1 week'), ['consentement' => '']);

        $this->seeNumRecords(0, 'inscriptions_evenements', []);
    }

    public function testRefuseUnEvenementPasse(): void
    {
        $id = $this->evenement('-2 days');

        $this->inscrire($id);

        $this->seeNumRecords(0, 'inscriptions_evenements', []);
        $this->get('evenements/' . $id)->assertSee('les inscriptions sont closes');
    }

    public function testLaListeDemandeUneConnexion(): void
    {
        $id = $this->evenement('+1 week');
        $this->inscrire($id);

        $this->get('admin/evenements/' . $id . '/inscriptions')->assertRedirectTo(site_url('admin/connexion'));
        $this->get('admin/evenements/' . $id . '/inscriptions/export')->assertRedirectTo(site_url('admin/connexion'));
        $this->withSession(['estConnecte' => true])
            ->get('admin/evenements/' . $id . '/inscriptions')
            ->assertSee('camille@example.org');
    }

    private function evenement(string $quand): int
    {
        return (int) (new EvenementModel())->insert([
            'titre'          => 'Collecte',
            'resume'         => 'Exemple.',
            'date_evenement' => date('Y-m-d', strtotime($quand)),
        ]);
    }

    /**
     * @param array<string, string> $champs
     */
    private function inscrire(int $id, array $champs = []): void
    {
        $this->post('evenements/' . $id, $champs + [
            csrf_token()   => csrf_hash(),
            'prenom'       => 'Camille',
            'nom'          => 'Martin',
            'email'        => 'camille@example.org',
            'consentement' => '1',
        ])->assertRedirect();
    }
}
