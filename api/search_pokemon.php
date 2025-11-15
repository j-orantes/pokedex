<?php
// api/search_pokemon.php
// API endpoint to search for Pokémon

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'api_client.php';

try {
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    
    if (!$query) {
        http_response_code(400);
        echo json_encode(['error' => 'Consulta de búsqueda requerida']);
        exit;
    }
    
    $api = new ApiClient();
    
    // First try to search for the Pokémon by name
    $response = $api->get("pokemon/{$query}");
    
    if ($response) {
        // If found directly by name or ID, return the single result
        echo json_encode([$response]);
    } else {
        // If not found directly, search using the list endpoint
        $searchResponse = $api->get("pokemon?limit=1154"); // Total number of Pokémon
        
        if ($searchResponse && isset($searchResponse['results'])) {
            $results = [];
            foreach ($searchResponse['results'] as $pokemon) {
                if (stripos($pokemon['name'], $query) !== false) {
                    $results[] = $pokemon;
                }
            }
            
            echo json_encode($results);
        } else {
            echo json_encode([]);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}