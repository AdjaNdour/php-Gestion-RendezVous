<?php

$saisie = function(string $label): string {
    global $afficherMessage;
    $afficherMessage($label . " : ");
    $valeur = fgets(STDIN);

    return trim((string) $valeur);
};

$showError = function(array $errors): void {
    global $afficherMessage;
    foreach ($errors as $error) {
        $afficherMessage("Erreur : " . $error . "\n");
    }
};

$selectModel = function(array $tableau, string $label = "Elements disponibles"): ?int {
    global $saisie, $afficherMessage;

    if (empty($tableau)) {
        $afficherMessage("Aucun element disponible.");
        return null;
    }

    $afficherMessage($label . " :");

    foreach ($tableau as $index => $ligne) {
        //transforme les lignes en texte pour affichage
        $texte = implode(' | ', $ligne);
        $afficherMessage("{$index} - {$texte}");
    }

    $choix = $saisie("Choisissez un index");

    if (!is_numeric($choix) || !isset($tableau[(int) $choix])) {
        $afficherMessage("Selection invalide.");
        return null;
    }

    return (int) $choix;
};

$afficherMessage = function(string $message): void {
    echo $message . "\n";
};