<?php

use App\Models\MissionModel;
use App\Models\PhotoModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class GalerieMissionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    public function testAfficheUnMessageSansPhoto(): void
    {
        $page = $this->get('actions/' . $this->ajouterMission('Collecte'));

        $page->assertStatus(200);
        $page->assertSee('Les photos de cette mission seront bientôt ajoutées.');
        $page->assertDontSeeElement('.visionneuse');
    }

    public function testAfficheUniquementLesPhotosDeLaMission(): void
    {
        $idMission    = $this->ajouterMission('Collecte');
        $autreMission = $this->ajouterMission('Maraude');
        $this->ajouterPhoto($idMission, 'collecte.jpg');
        $this->ajouterPhoto($autreMission, 'maraude.jpg');

        $html = (string) $this->get('actions/' . $idMission)->response()->getBody();

        $this->assertStringContainsString('collecte.jpg', $html);
        $this->assertStringContainsString('class="visionneuse"', $html);
        $this->assertStringNotContainsString('maraude.jpg', $html);
    }

    public function testChaquePhotoAUnTexteAlternatif(): void
    {
        $idMission = $this->ajouterMission('Collecte');
        $this->ajouterPhoto($idMission, 'a.jpg');
        $this->ajouterPhoto($idMission, 'b.jpg', 'Deux personnes trient des cartons');

        $html = html_entity_decode((string) $this->get('actions/' . $idMission)->response()->getBody());

        // La plus récente en premier ; sans description, le titre de la mission est utilisé
        $this->assertStringContainsString('alt="Deux personnes trient des cartons"', $html);
        $this->assertStringContainsString('alt="Collecte, photo 2"', $html);
    }

    private function ajouterMission(string $titre): int
    {
        return (int) (new MissionModel())->insert(['titre' => $titre, 'categorie' => 'collectes', 'resume' => 'Résumé']);
    }

    private function ajouterPhoto(int $idMission, string $fichier, ?string $description = null): void
    {
        (new PhotoModel())->insert([
            'mission_id'   => $idMission,
            'chemin'       => 'assets/uploads/missions/' . $fichier,
            'nom_original' => 'IMG_1234.jpg',
            'description'  => $description,
        ]);
    }
}
