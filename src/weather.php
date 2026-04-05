<?php
require '../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
// Remplacez par votre clé API OpenWeather
$apiKey = '85a5b6368bdf689a3d00699a0688bc19' ;

$city = $_GET['city'] ?? 'Nice' ; 
$client = new Client([
    'base_uri' => 'https://api.openweathermap.org/',
]);
try {
    $response = $client->request('GET', 'data/2.5/weather', [
        'query' => [
            'q' => $city,
            'appid' => $apiKey,
            'units' => 'metric',
            'lang' => 'fr'
        ]
    ]);
    $body = $response->getBody();
    
    header('Content-Type: application/json');
    echo $body;

} catch (RequestException $e) {
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur API',
        'message' => $e->getMessage()
    ]);
}

?>