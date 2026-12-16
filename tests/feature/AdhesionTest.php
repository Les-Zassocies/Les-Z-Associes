<?php

use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdhesionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    /**
     * @param array<string, string> $champs
     *
     * @return array<string, string>
     */
    private function demande(array $champs = []): array
    {
        return $champs + [
            csrf_token()   => csrf_hash(),
            'prenom'       => 'Camille',
            'nom'          => 'Martin',
            'email'        => 'camille@example.org',
            'consentement' => '1',
        ];
    }

    public function testEnregistreUneDemande(): void
    {
        $this->post('adherer', $this->demande())->assertRedirect();

        $this->seeInDatabase('adhesions', ['email' => 'camille@example.org']);
    }

    public function testRefuseSansConsentement(): void
    {
        $this->post('adherer', $this->demande(['consentement' => '']));

        $this->dontSeeInDatabase('adhesions', ['email' => 'camille@example.org']);
    }

    public function testRefuseUnEmailInvalide(): void
    {
        $this->post('adherer', $this->demande(['email' => 'pas-un-email']));

        $this->dontSeeInDatabase('adhesions', ['nom' => 'Martin']);
    }

    public function testRefuseSansJetonCsrf(): void
    {
        $this->expectException(SecurityException::class);

        $this->post('adherer', ['prenom' => 'Camille']);
    }

    public function testLaListeDemandeUneConnexion(): void
    {
        $this->get('admin/adhesions')->assertRedirectTo(site_url('admin/connexion'));
        $this->get('admin/adhesions/export')->assertRedirectTo(site_url('admin/connexion'));
    }

    public function testLaListeEstVisibleConnecte(): void
    {
        $this->withSession(['estConnecte' => true])->get('admin/adhesions')->assertSee('Demandes d’adhésion');
    }
}
