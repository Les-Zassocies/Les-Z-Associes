<?php

use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class BenevoleTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    /**
     * @param array<string, string> $champs
     *
     * @return array<string, string>
     */
    private function candidature(array $champs = []): array
    {
        return $champs + [
            csrf_token()   => csrf_hash(),
            'prenom'       => 'Camille',
            'nom'          => 'Martin',
            'email'        => 'camille@example.org',
            'consentement' => '1',
        ];
    }

    public function testEnregistreUneCandidature(): void
    {
        $this->post('benevole', $this->candidature())->assertRedirect();

        $this->seeInDatabase('candidatures_benevoles', ['email' => 'camille@example.org']);
    }

    public function testEnregistreLeConsentementAccorde(): void
    {
        $this->post('benevole', $this->candidature(['consentement_photos' => '1']))->assertRedirect();

        $this->seeInDatabase('candidatures_benevoles', [
            'email'               => 'camille@example.org',
            'consentement_photos' => 1,
        ]);
    }

    public function testEnregistreLeRefusDeDiffusion(): void
    {
        $this->post('benevole', $this->candidature())->assertRedirect();

        $this->seeInDatabase('candidatures_benevoles', [
            'email'               => 'camille@example.org',
            'consentement_photos' => 0,
        ]);
    }

    public function testRefuseSansConsentement(): void
    {
        $this->post('benevole', $this->candidature(['consentement' => '']));

        $this->dontSeeInDatabase('candidatures_benevoles', ['email' => 'camille@example.org']);
    }

    public function testRefuseUnEmailInvalide(): void
    {
        $this->post('benevole', $this->candidature(['email' => 'pas-un-email']));

        $this->dontSeeInDatabase('candidatures_benevoles', ['nom' => 'Martin']);
    }

    public function testRefuseSansJetonCsrf(): void
    {
        $this->expectException(SecurityException::class);

        $this->post('benevole', ['prenom' => 'Camille']);
    }
}
