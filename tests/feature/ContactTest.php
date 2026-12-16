<?php

use Config\Association;
use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class ContactTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();

        // CIUnitTestCase remplace le service e-mail : aucun message ne part réellement
        config(Association::class)->email = 'asso@example.org';
    }

    /**
     * @param array<string, mixed> $champs remplace les valeurs par défaut
     *
     * @return array<string, mixed>
     */
    private function demande(array $champs = []): array
    {
        return $champs + [
            csrf_token() => csrf_hash(),
            'prenom'     => 'Camille',
            'nom'        => 'Martin',
            'email'      => 'camille@example.org',
            'objet'      => 'information',
            'message'    => 'Bonjour, comment participer ?',
        ];
    }

    public function testAfficheLeFormulaireProtege(): void
    {
        $page = $this->get('contact');

        $page->assertStatus(200);
        $page->assertSee('Écrivez-nous');
        $page->assertSeeElement('input[name=' . csrf_token() . ']');
    }

    public function testConfirmeUneDemandeValide(): void
    {
        $reponse = $this->post('contact', $this->demande());

        $reponse->assertRedirectTo(site_url('contact'));
        $reponse->assertSessionHas('succes');
        $reponse->assertSessionMissing('erreurs');
        $this->assertSame('Contact : Information', service('email')->archive['subject']);
    }

    public function testSignaleUneErreurSansDestinataire(): void
    {
        config(Association::class)->email = '';

        $this->post('contact', $this->demande())->assertSessionMissing('succes');

        $this->assertArrayHasKey('general', session('erreurs'));
    }

    public function testRefuseChaqueChampInvalide(): void
    {
        $saisiesInvalides = [
            'prenom'  => '   ',
            'nom'     => '',
            'email'   => 'pas-un-email',
            'objet'   => 'inconnu',
            'message' => str_repeat('a', 2001),
        ];

        foreach ($saisiesInvalides as $champ => $valeur) {
            $this->post('contact', $this->demande([$champ => $valeur]))->assertSessionMissing('succes');

            $this->assertSame([$champ], array_keys(session('erreurs')));
        }
    }

    public function testReafficheUneSaisieEnvoyeeEnTableau(): void
    {
        $this->post('contact', $this->demande(['prenom' => ['x']]))->assertSessionHas('erreurs');

        $page = $this->withSession()->get('contact');

        $page->assertStatus(200);
        $page->assertSeeElement('input[value=Martin]');
    }

    public function testRefuseSansJetonCsrf(): void
    {
        $this->expectException(SecurityException::class);

        $this->post('contact', ['prenom' => 'Camille']);
    }
}
