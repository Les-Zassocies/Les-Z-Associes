<?php

use App\Libraries\ExportCsv;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class NewsletterTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    /**
     * @param array<string, string> $champs
     */
    private function envoyer(string $chemin, array $champs): void
    {
        $this->post($chemin, $champs + [csrf_token() => csrf_hash()])->assertRedirect();
    }

    public function testInscritUneSeuleFois(): void
    {
        $this->envoyer('newsletter', ['email' => 'Camille@Example.org', 'consentement' => '1']);
        $this->envoyer('newsletter', ['email' => 'camille@example.org', 'consentement' => '1']);

        $this->seeNumRecords(1, 'abonnes_newsletter', ['email' => 'camille@example.org']);
    }

    public function testRefuseSansConsentement(): void
    {
        $this->envoyer('newsletter', ['email' => 'camille@example.org']);

        $this->seeNumRecords(0, 'abonnes_newsletter', []);
    }

    public function testDesinscrit(): void
    {
        $this->envoyer('newsletter', ['email' => 'camille@example.org', 'consentement' => '1']);
        $this->envoyer('newsletter/desinscription', ['email' => 'camille@example.org']);

        $this->seeNumRecords(0, 'abonnes_newsletter', []);
    }

    public function testLaListeDemandeUneConnexion(): void
    {
        $this->get('admin/newsletter')->assertRedirectTo(site_url('admin/connexion'));
        $this->get('admin/newsletter/export')->assertRedirectTo(site_url('admin/connexion'));
    }

    public function testExportNeutraliseLesFormules(): void
    {
        $csv = (new ExportCsv())->generer(['Nom'], [['=1+1']]);

        $this->assertStringContainsString("'=1+1", $csv);
    }
}
