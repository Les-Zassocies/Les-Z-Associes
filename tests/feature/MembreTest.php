<?php

use App\Models\MembreModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class MembreTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAfficheUnMessageSansMembre(): void
    {
        $page = $this->get('association');

        $page->assertStatus(200);
        $page->assertSee('Les membres seront bientôt présentés ici.');
    }

    public function testAfficheLeNomEtLeRole(): void
    {
        $this->ajouterMembre(['photo' => 'assets/img/solidarite.jpg']);

        $page = $this->get('association');

        $page->assertSee('Camille Exemple');
        $page->assertSee('Trésorerie');
        $page->assertSeeElement('img.member-photo');
    }

    public function testAfficheLesInitialesSansPhoto(): void
    {
        $this->ajouterMembre(['photo' => null]);

        $page = $this->get('association');

        $page->assertSee('CE', '.member-photo');
        $page->assertDontSeeElement('img.member-photo');
    }

    public function testRespecteLOrdreChoisi(): void
    {
        $this->ajouterMembre(['prenom' => 'Second', 'ordre' => 2]);
        $this->ajouterMembre(['prenom' => 'Premier', 'ordre' => 1]);

        $membres = (new MembreModel())->listerMembres();

        $this->assertSame(['Premier', 'Second'], array_column($membres, 'prenom'));
    }

    /**
     * @param array<string, mixed> $valeurs remplace les valeurs par défaut
     */
    private function ajouterMembre(array $valeurs): void
    {
        (new MembreModel())->insert([
            'prenom' => 'Camille',
            'nom'    => 'Exemple',
            'role'   => 'Trésorerie',
            ...$valeurs,
        ]);
    }
}
