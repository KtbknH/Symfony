<?php

namespace App\DataFixtures;

use App\Entity\Etablissement;
use App\Enum\Secteur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EtablissementFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        $fichier_json = __DIR__ . '/../../public/data/etablissements.json';
        if (!file_exists($fichier_json)) {
            throw new \Exception("Le fichier $fichier_json n'existe pas");
        }

        $etablissements = json_decode(file_get_contents($fichier_json), true);

        if ($etablissements === null) {
            throw new \Exception("Erreur de décodage du fichier $fichier_json : ".json_last_error_msg());
        }

        $taillePaquet = 20;
        $count = 0;
        foreach ($etablissements as $data){
            $etablissement = new Etablissement();
            $etablissement->setNom($data['appellation_officielle']);
            $etablissement->setNature($data['denomination_principale']);
            $etablissement->setSecteur(($data['secteur_public_prive_libe'] === 'Public' ? Secteur::PUBLIC : Secteur::PRIVE));
            $etablissement->setLatitude($data['latitude']);
            $etablissement->setLongitude($data['longitude']);
            $etablissement->setAdresse($data['adresse_uai']);
            $etablissement->setDepartement($data['libelle_departement']);
            $etablissement->setRegion($data['libelle_region']);
            $etablissement->setAcademie($data['libelle_academie']);
            $etablissement->setCommune($data['libelle_commune']);
            $etablissement->setCodeAcademie($data['code_academie']);
            $etablissement->setCodeCommune($data['code_commune']);
            $etablissement->setCodeDepartement($data['code_departement']);
            $etablissement->setCodeRegion($data['code_region']);
            $etablissement->setCoordX($data['coordonnee_x']);
            $etablissement->setCoordY($data['coordonnee_y']);

            $dateString = $data['date_ouverture'];
            $date_ouverture = new \DateTime($dateString);
            $etablissement->setDateOuverture($date_ouverture);

            $manager->persist($etablissement);

            $count++;
            if ($count % $taillePaquet === 0) {
                $manager->flush();
                $manager->clear();
            }
        }

        $manager->flush();
    }
}
