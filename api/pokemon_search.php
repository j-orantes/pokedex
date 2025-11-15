<?php
// api/pokemon_search.php
// More efficient API endpoint to search for Pokémon with broader search capabilities

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'api_client.php';
require_once 'cache_manager.php';

try {
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    
    if (!$query) {
        http_response_code(400);
        echo json_encode(['error' => 'Consulta de búsqueda requerida']);
        exit;
    }
    
    $cacheKey = "direct_search_" . md5($query);
    $cache = new CacheManager();
    
    // Try to get from cache first
    $cachedResult = $cache->get($cacheKey);
    if ($cachedResult !== null) {
        echo json_encode($cachedResult);
        exit;
    }
    
    $api = new ApiClient();
    
    // Check if query is a number (ID)
    if (is_numeric($query)) {
        $response = $api->get("pokemon/{$query}");
        
        if ($response) {
            $result = [$response];
        } else {
            $result = [];
        }
    } else {
        // Search by name - try direct lookup first
        $response = $api->get("pokemon/{$query}");
        
        if ($response) {
            $result = [$response];
        } else {
            // If direct lookup fails, return empty array
            // The JavaScript will now handle broader search by fetching more data
            $result = [];
        }
    }
    
    // Cache the results for 1 hour
    $cache->set($cacheKey, $result, 3600);
    
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}