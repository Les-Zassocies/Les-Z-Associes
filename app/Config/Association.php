<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Informations et textes propres à l'association (KAN-18, KAN-23, KAN-24).
 *
 * Emplacement unique : modifier ce fichier suffit à mettre la page à jour.
 * À relier à l'espace d'administration avec KAN-38.
 */
class Association extends BaseConfig
{
    public string $nom          = 'Les Z’Associés';
    public string $introduction = 'Au Havre, nous nous rassemblons autour de la solidarité.';

    public string $titreHistoire = "Derrière les actions,\nune histoire à partager.";

    /**
     * Paragraphes sur l'histoire, la création et les origines.
     *
     * @var list<string>
     */
    public array $paragraphesHistoire = [
        'Les Z’Associés est une association humanitaire basée au Havre.',
        'Autour de collectes, de distributions et d’actions de solidarité, elle réunit des bénévoles, des donateurs et des partenaires.',
        // TODO : ajouter la date de création et les premières actions quand l'association les aura fournies.
    ];

    /**
     * @var list<array{titre: string, texte: string}>
     */
    public array $valeurs = [
        ['titre' => 'Humanité', 'texte' => 'Placer les personnes et leurs besoins au cœur de nos actions.'],
        ['titre' => 'Solidarité', 'texte' => 'Partager ce que l’on peut et avancer ensemble.'],
        ['titre' => 'Engagement', 'texte' => 'Transformer une envie d’aider en gestes concrets.'],
    ];

    public string $introductionObjectifs = 'Agir, informer et rassembler autour de la solidarité.';

    /**
     * TODO : proposition inspirée du cahier des charges, à valider par l'association.
     *
     * @var list<array{titre: string, texte: string}>
     */
    public array $objectifs = [
        ['titre' => 'Agir', 'texte' => 'Mener des actions humanitaires, des collectes et des distributions.'],
        ['titre' => 'Sensibiliser', 'texte' => 'Informer le public et faire connaître nos missions.'],
        ['titre' => 'Rassembler', 'texte' => 'Réunir bénévoles, donateurs et partenaires autour de nos projets.'],
    ];

    public string $introductionMembres = 'Les personnes qui font vivre l’association au quotidien.';

    public string $introductionRemerciements = 'Merci aux bénévoles, aux partenaires et à tous nos soutiens.';

    /**
     * Textes par défaut : ils se modifient dans l'administration, « Textes du site » (KAN-25).
     *
     * @var array<string, array{titre: string, texte: string}>
     */
    public array $remerciements = [
        'benevoles' => ['titre' => 'Les bénévoles', 'texte' => 'Du temps, de l’énergie et des idées au service des autres.'],
        'partenaires' => ['titre' => 'Les partenaires', 'texte' => 'Des soutiens précieux pour faire avancer nos projets.'],
        'contributeurs' => ['titre' => 'Les contributeurs', 'texte' => 'Chaque aide mérite d’être reconnue et remerciée.'],
    ];

    public string $titreActions = 'Nos valeurs prennent vie sur le terrain.';

    // TODO : renseigner les coordonnées et les comptes de l'association. Une valeur vide n'est pas affichée en lien.
    public string $email = '';

    public string $telephone = '';

    public string $adresse = 'Le Havre';

    /** @var array<string, string> Nom du réseau => adresse du profil */
    public array $reseaux = ['Instagram' => '', 'Facebook' => '', 'TikTok' => ''];

    /** @var array<string, string> Nom du réseau => logo (chemin dans public/). Sans logo, le nom seul est affiché. */
    public array $logosReseaux = [
        'Instagram' => 'assets/img/instagram.png',
        'Facebook'  => 'assets/img/facebook.png',
        'TikTok'    => 'assets/img/tiktok.png',
    ];

    /** Photo de la bannière d'accueil (chemin dans public/) : remplacer le fichier ou changer le chemin. */
    public string $banniere = 'assets/img/banniere.jpg';

    public string $banniereAlt = 'Des mains réunies en signe de solidarité';
}
