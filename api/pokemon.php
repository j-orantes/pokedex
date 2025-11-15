<?php
// api/pokemon.php
// API endpoint to get list of Pokémon

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'api_client.php';

try {
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 24;
    
    $api = new ApiClient();
    
    // Get Pokémon list from the API
    $response = $api->get("pokemon?offset={$offset}&limit={$limit}");
    
    if ($response) {
        echo json_encode($response);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error fetching Pokémon list']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}