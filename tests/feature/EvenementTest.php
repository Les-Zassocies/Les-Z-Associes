<?php

use App\Models\EvenementModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class EvenementTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAfficheUnMessageSansEvenement(): void
    {
        $page = $this->get('actualites');

        $page->assertStatus(200);
        $page->assertSee('Aucun événement pour le moment.');
        $page->assertSee('Aucun événement ce mois-ci.');
    }

    public function testAfficheUnSeulEvenement(): void
    {
        $this->ajouterEvenement('Collecte de novembre', '2026-11-25');

        $page = $this->get('actualites', ['mois' => '2026-11']);

        $page->assertSee('Collecte de novembre', 'h3');
        $page->assertSee('25 novembre 2026', 'time');
        $page->assertSee('25', '.event-day');
    }

    public function testMoisInvalideAfficheLeCalendrier(): void
    {
        foreach (['2026-13', '0000-01', 'abc', ['2026-11']] as $mois) {
            $page = $this->get('actualites', ['mois' => $mois]);

            $page->assertStatus(200);
            $page->assertSeeElement('table');
        }
    }

    public function testLesProchainsEvenementsPassentAvantLesAnciens(): void
    {
        $this->ajouterEvenement('Ancien', '2026-10-01');
        $this->ajouterEvenement('Récent', '2026-11-01');
        $this->ajouterEvenement('Aujourd’hui', '2026-11-15');
        $this->ajouterEvenement('Bientôt', '2026-11-20');

        $evenements = (new EvenementModel())->listerALaUne('2026-11-15');

        $this->assertSame(['Récent', 'Aujourd’hui', 'Bientôt'], array_column($evenements, 'titre'));
    }

    public function testPasPlusDeTroisEvenementsALaUne(): void
    {
        foreach (['2026-11-20', '2026-11-18', '2026-11-19', '2026-11-17'] as $date) {
            $this->ajouterEvenement('Événement', $date);
        }

        $evenements = (new EvenementModel())->listerALaUne('2026-11-15');

        $this->assertSame(['2026-11-17', '2026-11-18', '2026-11-19'], array_column($evenements, 'date_evenement'));
    }

    public function testGardeLeDernierEvenementPasse(): void
    {
        foreach (['2026-11-01', '2026-11-20', '2026-11-21', '2026-11-22'] as $date) {
            $this->ajouterEvenement('Événement', $date);
        }

        $evenements = (new EvenementModel())->listerALaUne('2026-11-15');

        $this->assertSame(['2026-11-01', '2026-11-20', '2026-11-21'], array_column($evenements, 'date_evenement'));
    }

    public function testLeFilMeneVersLaPageDeLEvenement(): void
    {
        $this->ajouterEvenement('Collecte', '2026-11-25');
        $id = (new EvenementModel())->first()['id'];

        $this->assertStringContainsString('carrousel-fixe', (string) $this->get('actualites')->response()->getBody());
        $this->get('evenements/' . $id)->assertSee('Collecte', 'h1');
    }

    private function ajouterEvenement(string $titre, string $date): void
    {
        (new EvenementModel())->insert([
            'titre'          => $titre,
            'resume'         => 'Exemple de description courte.',
            'date_evenement' => $date,
        ]);
    }
}
