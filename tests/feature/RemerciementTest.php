<?php

use App\Database\Seeds\ContenuSeeder;
use App\Models\ContenuModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class RemerciementTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAfficheLesTextesParDefaut(): void
    {
        $page = $this->get('association');

        $page->assertStatus(200);

        foreach (config('Association')->remerciements as $remerciement) {
            $page->assertSee($remerciement['titre']);
            $page->assertSee($remerciement['texte']);
        }
    }

    public function testLAdministrationModifieUnRemerciement(): void
    {
        $this->seed(ContenuSeeder::class);

        $contenu = (new ContenuModel())->where('cle', 'association.remerciements.partenaires')->first();
        $this->assertIsArray($contenu);

        $this->withSession(['estConnecte' => true])->post('admin/textes/' . $contenu['id'] . '/modifier', [
            csrf_token() => csrf_hash(),
            'valeur'     => "Boulangerie <Exemple>\nLibrairie Exemple",
        ])->assertRedirectTo(site_url('admin/textes'));

        $html = (string) $this->get('association')->response()->getBody();

        $this->assertStringContainsString("Boulangerie &lt;Exemple&gt;\nLibrairie Exemple", $html);
        $this->assertStringNotContainsString(config('Association')->remerciements['partenaires']['texte'], $html);
    }
}
