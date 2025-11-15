<?php
// api/pokemon_details.php
// API endpoint to get details of a specific Pokémon

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'api_client.php';

try {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID de Pokémon requerido']);
        exit;
    }
    
    $api = new ApiClient();
    
    // Get Pokémon details from the API
    $response = $api->get("pokemon/{$id}");
    
    if ($response) {
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Pokémon no encontrado']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}