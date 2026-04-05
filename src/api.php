<?php

ini_set('display_errors', 0); 

$apiToken = 'XmOJj5cQYnyso_6IFlAu'; //cle pour acceder a l'api


$resource = $_GET['resource'] ?? 'character'; 
$id = $_GET['id'] ?? '';
$name = $_GET['name'] ?? '';

$url = "https://the-one-api.dev/v2/" . $resource; //lien api

if (!empty($id)) { //permet d'adapter l'url
    $url .= "/" . $id;//si on a un id il met dans l'url l'id
} elseif (!empty($name)) {
    
    $url .= "?name=" . urlencode($name);//sinon il cherche par rapport au nom du personnage rechercher
}

$options = [
    "http" => [
        "method" => "GET",
        "header" => [
            "Authorization: Bearer $apiToken",
            "Content-Type: application/json"
        ],
        "ignore_errors" => true
    ],
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false,
    ]
];

$context = stream_context_create($options);

$response = file_get_contents($url, false, $context);

if (ob_get_length()) ob_clean(); 
header('Content-Type: application/json'); //donne l'indication au navigateur que c'est du json

if ($response === FALSE) { 
    http_response_code(500);//erreur serveur
    echo json_encode(['error' => 'Impossible de contacter la Terre du Milieu.']); //message d'erreur qui s'affiche
} else {
    echo $response; //renvoie la reponse de l'api
}
exit;