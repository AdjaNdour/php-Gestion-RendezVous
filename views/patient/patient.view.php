<?php

$menuPatient = function(): void {
    global $patients, $rechercherParSpecialite, $rechercherParLocalisation, $consulterCreneauxLibres,
           $consulterHistorique, $prendreRendezVous, $annulerRendezVousPatient, $selectModel, $saisie;

    $indexPatient = $selectModel($patients, "Liste des patients");

    if ($indexPatient === null) {
        return;
    }

    $continuer = true;

    while ($continuer) {
        echo "\n" . "=== Espace Patient ===" . "\n";
        echo "1. Rechercher un medecin par specialite" . "\n";
        echo "2. Rechercher un medecin par localisation" . "\n";
        echo "3. Prendre un rendez-vous" . "\n";
        echo "4. Consulter mon historique" . "\n";
        echo "5. Annuler un rendez-vous" . "\n";
        echo "0. Retour" . "\n";

        $choix = $saisie("Votre choix");

        switch ($choix) {
            case '1':
                $specialite = $saisie("Specialite recherchee");
                $resultats = $rechercherParSpecialite($specialite);

                foreach ($resultats as $index => $medecin) {
                    echo "{$index} - {$medecin['prenom']} {$medecin['nom']} - {$medecin['specialite']} - {$medecin['localisation']}" . "\n";
                }
                break;

            case '2':
                $localisation = $saisie("Localisation recherchee");
                $resultats = $rechercherParLocalisation($localisation);

                foreach ($resultats as $index => $medecin) {
                    echo "{$index} - {$medecin['prenom']} {$medecin['nom']} - {$medecin['specialite']} - {$medecin['localisation']}" . "\n";
                }
                break;

            case '3':
                $indexMedecin = $saisie("Index du medecin choisi");
                $consulterCreneauxLibres((int) $indexMedecin);
                $indexCreneau = $saisie("Index du creneau choisi");
                $prendreRendezVous($indexPatient, (int) $indexCreneau);
                break;

            case '4':
                $consulterHistorique($indexPatient);
                break;

            case '5':
                $annulerRendezVousPatient($indexPatient);
                break;

            case '0':
                $continuer = false;
                break;

            default:
                echo "Choix invalide." . "\n";
        }
    }
};
