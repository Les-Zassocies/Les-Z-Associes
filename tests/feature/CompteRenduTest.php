<?php

use App\Models\EvenementModel;
use App\Models\PhotoEvenementModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class CompteRenduTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testSepareLesEvenementsAVenirEtPasses(): void
    {
        $this->ajouterEvenement('Collecte passée', '-1 week');
        $this->ajouterEvenement('Soirée future', '+1 week');

        $page = $this->get('evenements');
        $page->assertStatus(200);

        [$aVenir, $passes] = explode('id="titre-passes"', (string) $page->response()->getBody());
        $this->assertStringContainsString('Soirée future', $aVenir);
        $this->assertStringNotContainsString('Collecte passée', $aVenir);
        $this->assertStringContainsString('Collecte passée', $passes);
        $this->assertStringNotContainsString('Soirée future', $passes);
    }

    public function testLesAnciensEvenementsRestentConsultables(): void
    {
        for ($semaine = 1; $semaine <= 7; $semaine++) {
            $this->ajouterEvenement('Événement ' . $semaine, '-' . $semaine . ' weeks');
        }

        $html = html_entity_decode((string) $this->get('evenements')->response()->getBody());

        $this->assertStringContainsString('Événement 6', $html);
        $this->assertStringNotContainsString('Événement 7', $html);
        $this->assertStringContainsString('page=2', $html);
    }

    public function testAfficheLeCompteRenduEtSesPhotos(): void
    {
        $id = $this->ajouterEvenement('Collecte', '-1 week', 'Deux cents colis <b>préparés</b>');
        (new PhotoEvenementModel())->insert([
            'evenement_id' => $id,
            'chemin'       => 'assets/uploads/evenements/photo.jpg',
            'description'  => 'Des cartons empilés',
        ]);

        $html = html_entity_decode((string) $this->get('evenements/' . $id)->response()->getBody(), ENT_NOQUOTES);

        $this->assertStringContainsString('Deux cents colis', $html);
        $this->assertStringContainsString('photo.jpg', html_entity_decode($html));
        $this->assertStringContainsString('alt="Des cartons empilés"', html_entity_decode($html));
        $this->get('evenements/' . $id)->assertDontSeeElement('b');
    }

    public function testPasDeCompteRenduAvantLEvenement(): void
    {
        $id = $this->ajouterEvenement('Collecte', '+1 week', 'Préparé en avance');

        $page = $this->get('evenements/' . $id);

        $page->assertDontSee('Préparé en avance');
        $page->assertSee('S’inscrire');
    }

    public function testLAdministrationRedigeLeCompteRendu(): void
    {
        $id = $this->ajouterEvenement('Collecte', '-1 week');

        $this->withSession(['estConnecte' => true])->post('admin/evenements/' . $id . '/modifier', [
            csrf_token()     => csrf_hash(),
            'titre'          => 'Collecte',
            'resume'         => 'Résumé',
            'date_evenement' => date('Y-m-d', strtotime('-1 week')),
            'compte_rendu'   => 'Merci à toutes et tous.',
        ])->assertRedirectTo(site_url('admin/evenements'));

        $this->get('evenements/' . $id)->assertSee('Merci à toutes et tous.');
    }

    public function testLesPhotosDemandentUneConnexion(): void
    {
        $id = $this->ajouterEvenement('Collecte', '-1 week');

        $this->get('admin/evenements/' . $id . '/photos')->assertRedirectTo(site_url('admin/connexion'));
        $this->withSession(['estConnecte' => true])->get('admin/evenements/' . $id . '/photos')->assertSee('Aucune photo');
    }

    private function ajouterEvenement(string $titre, string $quand, ?string $compteRendu = null): int
    {
        return (int) (new EvenementModel())->insert([
            'titre'          => $titre,
            'resume'         => 'Exemple.',
            'date_evenement' => date('Y-m-d', strtotime($quand)),
            'compte_rendu'   => $compteRendu,
        ]);
    }
}
