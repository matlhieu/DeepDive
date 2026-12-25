<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['mail'])) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur non connecté']);
    exit;
}

$donnees = json_decode(file_get_contents('php://input'), true);
if (!$donnees) {
    echo json_encode(['success' => false, 'message' => 'Aucune donnée reçue']);
    exit;
}

$jsonPath = "../json/utilisateurs.json"; // adapte si besoin
$json = json_decode(file_get_contents($jsonPath), true);
$mail = $_SESSION['mail'];

if (!isset($json[$mail])) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
    exit;
}

// Liste blanche : sans elle, un client pouvait envoyer {"role": "Admin"} et devenir administrateur
$champsModifiables = ['nom', 'prenom', 'naissance'];
foreach ($donnees as $cle => $valeur) {
    if (!in_array($cle, $champsModifiables, true) || !is_string($valeur) || trim($valeur) === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Champ non modifiable ou invalide']);
        exit;
    }
}
foreach ($donnees as $cle => $valeur) {
    $json[$mail][$cle] = trim($valeur);
    $_SESSION[$cle] = trim($valeur);
}

// Sauvegarde
file_put_contents($jsonPath, json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo json_encode(['success' => true]);
