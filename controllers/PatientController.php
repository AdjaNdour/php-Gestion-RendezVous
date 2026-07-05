<?php

require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Disponibilite.php';
require_once __DIR__ . '/../models/Creneau.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../utils/validator.php';
require_once __DIR__ . '/../utils/view.php';

$rechercherParSpecialite = function(string $specialite): array {
    global $medecins;
    $resultats = [];
    foreach ($medecins as $index => $medecin) {
        if (strcasecmp($medecin['specialite'], $specialite) === 0) {
            $resultats[$index] = $medecin;
        }
    }
    return $resultats;
};

$rechercherParLocalisation = function(string $localisation): array {
    global $medecins;
    $resultats = [];
    foreach ($medecins as $index => $medecin) {
        if (strcasecmp($medecin['localisation'], $localisation) === 0) {
            $resultats[$index] = $medecin;
        }
    }
    return $resultats;
};

$consulterCreneauxLibres = function(int $indexMedecin): array {
    global $disponibilites, $creneaux, $afficherMessage;
    $indexesDisponibilites = [];
    foreach ($disponibilites as $index => $disponibilite) {
        if ($disponibilite['indexMedecin'] == $indexMedecin) {
            $indexesDisponibilites[] = $index;
        }
    }
    $creneauxLibres = [];
    foreach ($creneaux as $index => $creneau) {
        if (in_array($creneau['indexDisponibilite'], $indexesDisponibilites) && $creneau['statut'] === 'Libre') {
            $creneauxLibres[$index] = $creneau;
        }
    }
    $afficherMessage("Creneaux libres :");
    foreach ($creneauxLibres as $index => $creneau) {
        $afficherMessage("[{$index}] {$creneau['heureDebut']} - {$creneau['heureFin']}");
    }
    return $creneauxLibres;
};

$consulterHistorique = function(int $indexPatient): array {
    global $rendezVous, $afficherMessage;
    $historique = [];
    foreach ($rendezVous as $index => $rdv) {
        if ($rdv['indexPatient'] == $indexPatient) {
            $historique[$index] = $rdv;
        }
    }
    $afficherMessage("Historique des rendez-vous :");
    foreach ($historique as $index => $rdv) {
        $afficherMessage("[{$index}] {$rdv['numero']} - {$rdv['dateRendezVous']} - {$rdv['statut']}");
    }
    return $historique;
};
