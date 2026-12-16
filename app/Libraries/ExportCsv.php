<?php

namespace App\Libraries;

/**
 * Génère un fichier CSV lisible par un tableur en français.
 */
class ExportCsv
{
    /**
     * @param list<string>               $entetes
     * @param list<list<string|null>>    $lignes
     */
    public function generer(array $entetes, array $lignes): string
    {
        $flux = fopen('php://temp', 'r+b');

        // La marque UTF-8 permet au tableur d'afficher les accents
        fwrite($flux, "\xEF\xBB\xBF");

        foreach ([$entetes, ...$lignes] as $ligne) {
            fputcsv($flux, array_map($this->neutraliser(...), $ligne), ';', '"', '');
        }

        rewind($flux);
        $contenu = (string) stream_get_contents($flux);
        fclose($flux);

        return $contenu;
    }

    /**
     * Empêche une saisie de visiteur d'être interprétée comme une formule par le tableur.
     */
    private function neutraliser(?string $valeur): string
    {
        $valeur = (string) $valeur;

        return preg_match('/^[=+\-@\t\r]/', $valeur) === 1 ? "'" . $valeur : $valeur;
    }
}
