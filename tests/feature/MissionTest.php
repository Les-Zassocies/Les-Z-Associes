<?php

use App\Database\Seeds\MissionSeeder;
use App\Models\MissionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class MissionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAfficheUnMessageSansMission(): void
    {
        $this->get('actions')->assertSee('Aucune mission à afficher');
    }

    public function testAfficheLesMissionsEnCartes(): void
    {
        $this->seed(MissionSeeder::class);

        $page = $this->get('actions');

        $page->assertStatus(200);
        $page->assertSee('Collecter pour mieux partager');
        $page->assertSee('Être là, tout simplement');
        $page->assertSee('Faire grandir la solidarité');
    }

    public function testFiltreParCategorie(): void
    {
        $this->seed(MissionSeeder::class);

        $page = $this->get('actions', ['categorie' => 'entraide']);

        $page->assertSee('Être là, tout simplement');
        $page->assertDontSee('Collecter pour mieux partager');
    }

    public function testAfficheLeDetailDUneMission(): void
    {
        $idMission = (new MissionModel())->insert([
            'titre'       => 'Collecte de test',
            'categorie'   => 'collectes',
            'resume'      => 'Résumé',
            'description' => 'Description <b>complète</b>',
            'objectifs'   => 'Aider les familles',
            'lieux'       => 'Quartier de test',
            'resultats'   => 'Cent colis distribués',
            'date_debut'  => '2026-11-02',
            'date_fin'    => '2026-11-30',
        ]);

        $page = $this->get('actions/' . $idMission);

        $page->assertStatus(200);
        $page->assertSee('Aider les familles');
        $page->assertSee('Quartier de test');
        $page->assertSee('Cent colis distribués');
        $page->assertSee('2 novembre 2026 – 30 novembre 2026');
        $page->assertSee('Toutes les missions');
        $this->assertStringContainsString('Description &lt;b&gt;complète', (string) $page->response()->getBody());
    }

    public function testMissionSansDetail(): void
    {
        $idMission = (new MissionModel())->insert(['titre' => 'Mission simple', 'categorie' => 'entraide', 'resume' => 'Résumé']);

        $page = $this->get('actions/' . $idMission);

        $page->assertStatus(200);
        $page->assertSee('À préciser');
        $page->assertDontSee('Résultats');
    }

    public function testMissionInconnue(): void
    {
        $this->expectException(PageNotFoundException::class);

        $this->get('actions/9999');
    }

    public function testPageIntrouvableDansLeStyleDuSite(): void
    {
        $page = view('errors/html/error_404');

        $this->assertStringContainsString('Page introuvable', $page);
        $this->assertStringContainsString('site-footer', $page);
    }
}
