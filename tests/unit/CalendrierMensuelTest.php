<?php

use App\Libraries\CalendrierMensuel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CalendrierMensuelTest extends CIUnitTestCase
{
    public function testNovembre2026CommenceUnDimanche(): void
    {
        $semaines = $this->creerCalendrier('2026-11')->semaines();

        $this->assertCount(6, $semaines);
        $this->assertNull($semaines[0][5]);
        $this->assertSame('2026-11-01', $semaines[0][6]?->format('Y-m-d'));
        $this->assertSame('2026-11-30', $semaines[5][0]?->format('Y-m-d'));
        $this->assertCount(7, $semaines[5]);
    }

    public function testChangeDAnnee(): void
    {
        $this->assertSame('2027-01', $this->creerCalendrier('2026-12')->moisSuivant());
        $this->assertSame('2026-12', $this->creerCalendrier('2027-01')->moisPrecedent());
    }

    public function testMoisInvalideRemplaceParLeMoisEnCours(): void
    {
        $this->assertSame('2026-12-01', $this->creerCalendrier('2026-13')->premierJour->format('Y-m-d'));
        $this->assertSame('2026-12-31', $this->creerCalendrier(null)->dernierJour->format('Y-m-d'));
    }

    private function creerCalendrier(?string $mois): CalendrierMensuel
    {
        return new CalendrierMensuel($mois, new DateTimeImmutable('2026-12-16'));
    }
}
