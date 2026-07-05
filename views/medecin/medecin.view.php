<?php

$menuMedecin = function(): void {
    global $medecins, $definirDisponibilites, $consulterAgenda, $annulerRendezVousMedecin, $selectModel, $saisie;

    $indexMedecin = $selectModel($medecins, "Liste des medecins");

    if ($indexMedecin === null) {
        return;
    }

    $continuer = true;

    while ($continuer) {
        echo "\n" . "=== Espace Medecin ===" . "\n";
        echo "1. Definir mes disponibilites" . "\n";
        echo "2. Consulter mon agenda" . "\n";
        echo "3. Annuler un rendez-vous" . "\n";
        echo "0. Retour" . "\n";

        $choix = $saisie("Votre choix");

        switch ($choix) {
            case '1':
                $definirDisponibilites($indexMedecin);
                break;
            case '2':
                $consulterAgenda($indexMedecin);
                break;
            case '3':
                $annulerRendezVousMedecin($indexMedecin);
                break;
            case '0':
                $continuer = false;
                break;
            default:
                echo "Choix invalide." . "\n";
        }
    }
};
