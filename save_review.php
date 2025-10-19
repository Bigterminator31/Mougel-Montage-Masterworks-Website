<?php
require_once __DIR__ . '/logger.php';
header('Content-Type: application/json');

// Chemin vers le fichier des avis
$file = __DIR__ . '/reviews.txt';

// Vérifier que la requête est POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les données envoyées en POST
    $name = trim($_POST['name'] ?? '');
    $text = trim($_POST['text'] ?? '');

    if (empty($name) || empty($text)) {
        echo json_encode(["success" => false, "message" => "Tous les champs sont requis."]);
        exit;
    }

    // Créer l'avis
    $review = ["name" => $name, "text" => $text];
    $json = json_encode($review);

    // Écrire dans le fichier avec verrou pour éviter les conflits
    if (file_put_contents($file, $json . PHP_EOL, FILE_APPEND | LOCK_EX) !== false) {
        echo json_encode(["success" => true, "message" => "Avis ajouté avec succès !"]);
        log_event('/save_review.php', 'submit_review', ['name' => $name, 'text' => $text]);
    	} 
    else {
        echo json_encode(["success" => false, "message" => "Erreur lors de l'écriture dans le fichier. Vérifiez les permissions."]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Méthode non autorisée."]);
}

