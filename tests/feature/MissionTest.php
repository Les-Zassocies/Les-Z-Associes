<?php

use App\Database\Seeds\MissionSeeder;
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

    public function testMissionInconnue(): void
    {
        $this->expectException(PageNotFoundException::class);

        $this->get('actions/9999');
    }
}
