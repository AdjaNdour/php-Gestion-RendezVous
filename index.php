<?php

require_once __DIR__ . '/utils/validator.php';
require_once __DIR__ . '/utils/view.php';

require_once __DIR__ . '/models/Medecin.php';
require_once __DIR__ . '/models/Patient.php';
require_once __DIR__ . '/models/Disponibilite.php';
require_once __DIR__ . '/models/Creneau.php';
require_once __DIR__ . '/models/RendezVous.php';
require_once __DIR__ . '/models/Notification.php';

require_once __DIR__ . '/controllers/MedecinController.php';
require_once __DIR__ . '/controllers/PatientController.php';
require_once __DIR__ . '/controllers/RendezVousController.php';

require_once __DIR__ . '/views/medecin/medecin.view.php';
require_once __DIR__ . '/views/patient/patient.view.php';
require_once __DIR__ . '/views/rendezvous/rendezvous.view.php';

$continuer = true;

while ($continuer) {
    echo PHP_EOL . "=== Gestion des Rendez-vous Medicaux ===" . PHP_EOL;
    echo "1. Espace Medecin" . PHP_EOL;
    echo "2. Espace Patient" . PHP_EOL;
    echo "3. Voir tous les rendez-vous" . PHP_EOL;
    echo "0. Quitter" . PHP_EOL;

    $choix = $saisie("Votre choix");

    switch ($choix) {
        case '1':
            $menuMedecin();
            break;
        case '2':
            $menuPatient();
            break;
        case '3':
            $menuRendezVous();
            break;
        case '0':
            $continuer = false;
            echo "Au revoir !" . PHP_EOL;
            break;
        default:
            echo "Choix invalide." . PHP_EOL;
    }
}