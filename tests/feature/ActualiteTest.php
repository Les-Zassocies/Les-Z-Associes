<?php

use App\Models\ActualiteModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class ActualiteTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAfficheUnMessageSansActualite(): void
    {
        $page = $this->get('actualites');

        $page->assertStatus(200);
        $page->assertSee('Aucune actualité pour le moment.');
        $page->assertDontSeeElement('.pagination');
    }

    public function testAfficheTitreDateEtExtrait(): void
    {
        $this->ajouterActualite('Distribution au Havre', '2026-03-05');

        $page = $this->get('actualites');

        $page->assertSee('Distribution au Havre', 'h3');
        $page->assertSee('5 mars 2026', 'time');
        $page->assertSee('Exemple d’extrait.');
        $page->assertDontSeeElement('.news-image');
    }

    public function testAfficheLImageFacultative(): void
    {
        $this->ajouterActualite('Avec image', '2026-03-05', 'assets/img/solidarite.jpg');

        $this->get('actualites')->assertSeeElement('.news-image');
    }

    public function testClasseParDateEtCacheLesActualitesFutures(): void
    {
        $this->ajouterActualite('Ancienne', '2026-01-01');
        $this->ajouterActualite('Récente', '2026-03-01');
        $this->ajouterActualite('Future', date('Y-m-d', strtotime('+2 days')));

        $actualites = (new ActualiteModel())->paginerPubliees();

        $this->assertSame(['Récente', 'Ancienne'], array_column($actualites, 'titre'));
    }

    public function testRepartitLesActualitesSurPlusieursPages(): void
    {
        for ($jour = 1; $jour <= 7; $jour++) {
            $this->ajouterActualite('Actualité ' . $jour, '2026-03-0' . $jour);
        }

        $page = $this->get('actualites');

        $page->assertSee('Actualité 7');
        $page->assertDontSee('Actualité 1');
        $page->assertSeeElement('.pagination');
    }

    private function ajouterActualite(string $titre, string $date, ?string $image = null): void
    {
        (new ActualiteModel())->insert([
            'titre'            => $titre,
            'extrait'          => 'Exemple d’extrait.',
            'image'            => $image,
            'date_publication' => $date,
        ]);
    }
}
