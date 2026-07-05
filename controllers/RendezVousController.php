<?php

require_once __DIR__ . '/../models/Patient.php';
require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Creneau.php';
require_once __DIR__ . '/../models/RendezVous.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../utils/validator.php';
require_once __DIR__ . '/../utils/view.php';

$prendreRendezVous = function(int $indexPatient, int $indexCreneau): void {
    global $creneaux, $rendezVous, $envoyerNotification, $afficherMessage;
    if (!isset($creneaux[$indexCreneau])) {
        $afficherMessage("Creneau introuvable.");
        return;
    }
    if ($creneaux[$indexCreneau]['statut'] !== 'Libre') {
        $afficherMessage("Ce creneau n'est plus disponible.");
        return;
    }
    $indexRendezVous = count($rendezVous);
    $numero = 'RDV' . ($indexRendezVous + 1);
    $rendezVous[$indexRendezVous] = [
        'numero' => $numero,
        'dateRendezVous' => date('d-m-Y'),
        'statut' => 'Valide',
        'indexPatient' => $indexPatient,
        'indexCreneau' => $indexCreneau
    ];
    $creneaux[$indexCreneau]['statut'] = 'Reserve';
    $envoyerNotification($indexPatient, $indexRendezVous, "Votre rendez-vous {$numero} est confirme.");
    $afficherMessage("Rendez-vous pris avec succes : {$numero}");
};

$annulerRendezVousPatient = function(int $indexPatient): void {
    global $rendezVous, $creneaux, $selectModel, $envoyerNotification , $afficherMessage;
    $historiquePatient = [];
    foreach ($rendezVous as $index => $rdv) {
        if ($rdv['indexPatient'] == $indexPatient && $rdv['statut'] === 'Valide') {
            $historiquePatient[$index] = $rdv;
        }
    }
    $indexChoisi = $selectModel($historiquePatient, "Rendez-vous a annuler");
    if ($indexChoisi === null || !isset($historiquePatient[$indexChoisi])) {
        return;
    }
    $rendezVous[$indexChoisi]['statut'] = 'Annule';
    $indexCreneau = $rendezVous[$indexChoisi]['indexCreneau'];
    $creneaux[$indexCreneau]['statut'] = 'Libre';
    $envoyerNotification($indexPatient, $indexChoisi, "Votre rendez-vous a ete annule.");
    $afficherMessage("Rendez-vous annule avec succes.");
};

$envoyerNotification = function(int $indexPatient, int $indexRendezVous, string $message): void {
    global $notifications , $afficherMessage;
    $notifications[] = [
        'message' => $message,
        'type' => 'Email',
        'indexPatient' => $indexPatient,
        'indexRendezVous' => $indexRendezVous
    ];
    $afficherMessage("Notification envoyee : {$message}");
};
