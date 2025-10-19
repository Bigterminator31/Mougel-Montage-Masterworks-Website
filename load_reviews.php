<?php
header('Content-Type: application/json');

// Chemin absolu vers le fichier reviews.txt
$file = __DIR__ . '/reviews.txt';
$reviews = [];

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $decoded = json_decode($line, true);
        if ($decoded !== null) { // Ignore les lignes mal formées
            $reviews[] = $decoded;
        }
    }
} else {
    // Fichier manquant → retour d’erreur
    echo json_encode(["error" => "Fichier reviews.txt introuvable"]);
    exit;
}

// Retourner les avis au format JSON
echo json_encode($reviews);

