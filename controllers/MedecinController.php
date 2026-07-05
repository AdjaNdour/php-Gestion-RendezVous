<?php

require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Disponibilite.php';
require_once __DIR__ . '/../models/Creneau.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../utils/validator.php';
require_once __DIR__ . '/../utils/view.php';

$definirDisponibilites = function(int $indexMedecin): void {
    global $medecins, $disponibilites, $saisie, $required, $showError, $genererCreneaux, $afficherMessage;
    if (!isset($medecins[$indexMedecin])) {
        $afficherMessage("Medecin introuvable.");
        return;
    }
    $date = $saisie("Date (jj-mm-aaaa)");
    $heureDebut = $saisie("Heure de debut (hh:mm)");
    $heureFin = $saisie("Heure de fin (hh:mm)");
    $duree = $saisie("Duree d'une consultation (en minutes)");
    $errors = $required([
        'date' => $date,
        'heureDebut' => $heureDebut,
        'heureFin' => $heureFin,
        'duree' => $duree
    ], ['date', 'heureDebut', 'heureFin', 'duree']);

    if (!empty($errors)) {
        $showError($errors);
        return;
    }
    $indexDisponibilite = count($disponibilites);
    $disponibilites[$indexDisponibilite] = [
        'date' => $date,
        'heureDebut' => $heureDebut,
        'heureFin' => $heureFin,
        'indexMedecin' => $indexMedecin
    ];
    $genererCreneaux($indexDisponibilite, (int) $duree);
    $afficherMessage("Disponibilite enregistree avec succes.");
};

$genererCreneaux = function(int $indexDisponibilite, int $duree): void {
    global $disponibilites, $creneaux, $afficherMessage;
    if (!isset($disponibilites[$indexDisponibilite])) {
        $afficherMessage("Disponibilite introuvable.");
        return;
    }
    if ($duree <= 0) {
        $afficherMessage("Duree invalide.");
        return;
    }
    $disponibilite = $disponibilites[$indexDisponibilite];
    $debut = strtotime($disponibilite['heureDebut']);
    $fin = strtotime($disponibilite['heureFin']);
    while ($debut < $fin) {
        $finCreneau = $debut + ($duree * 60);
        if ($finCreneau > $fin) {
            break;
        }
        $creneaux[] = [
            'heureDebut' => date('H:i', $debut),
            'heureFin' => date('H:i', $finCreneau),
            'statut' => 'Libre',
            'indexDisponibilite' => $indexDisponibilite
        ];
        $debut = $finCreneau;
    }
    $afficherMessage("Creneaux generes avec succes.");
};

$consulterAgenda = function(int $indexMedecin): array {
    global $disponibilites, $creneaux, $afficherMessage;
    $indexesDisponibilites = [];
    foreach ($disponibilites as $index => $disponibilite) {
        if ($disponibilite['indexMedecin'] == $indexMedecin) {
            $indexesDisponibilites[] = $index;
        }
    }
    $agenda = [];
    foreach ($creneaux as $index => $creneau) {
        if (in_array($creneau['indexDisponibilite'], $indexesDisponibilites)) {
            $agenda[$index] = $creneau;
        }
    }
    $afficherMessage("Agenda du medecin :");
    foreach ($agenda as $index => $creneau) {
        $afficherMessage("{$index} - {$creneau['heureDebut']} - {$creneau['heureFin']} : {$creneau['statut']}");
    }
    return $agenda;
};

$annulerRendezVousMedecin = function(int $indexMedecin): void {
    global $rendezVous, $creneaux, $selectModel, $consulterAgenda, $envoyerNotification, $afficherMessage;
    $agenda = $consulterAgenda($indexMedecin);
    $rendezVousDuMedecin = [];
    foreach ($rendezVous as $index => $rdv) {
        if ($rdv['statut'] === 'Valide' && array_key_exists($rdv['indexCreneau'], $agenda)) {
            $rendezVousDuMedecin[$index] = $rdv;
        }
    }
    $indexChoisi = $selectModel($rendezVousDuMedecin, "Rendez-vous a annuler");
    if ($indexChoisi === null || !isset($rendezVousDuMedecin[$indexChoisi])) {
        $afficherMessage("Aucun rendez-vous selectionne.");
        return;
    }
    $rendezVous[$indexChoisi]['statut'] = 'Annule';
    $indexCreneau = $rendezVous[$indexChoisi]['indexCreneau'];
    $creneaux[$indexCreneau]['statut'] = 'Libre';
    $envoyerNotification($rendezVous[$indexChoisi]['indexPatient'], $indexChoisi, "Votre rendez-vous a ete annule par le medecin.");
    $afficherMessage("Rendez-vous annule avec succes.");
};
