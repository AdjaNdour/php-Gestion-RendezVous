<?php

$menuRendezVous = function(): void {
    global $rendezVous;

    echo "\n" . "=== Liste de tous les rendez-vous ===" . "\n";

    if (empty($rendezVous)) {
        echo "Aucun rendez-vous enregistre." . "\n";
        return;
    }

    foreach ($rendezVous as $index => $rdv) {
        echo "{$index} - {$rdv['numero']} - {$rdv['dateRendezVous']} - {$rdv['statut']}" . "\n";
    }
};

