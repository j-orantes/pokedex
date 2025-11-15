<?php
// api/broad_search.php
// API endpoint to search for Pokémon across a larger dataset with caching

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'api_client.php';
require_once 'cache_manager.php';

try {
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 150; // Default to 150 results
    
    if (!$query) {
        http_response_code(400);
        echo json_encode(['error' => 'Consulta de búsqueda requerida']);
        exit;
    }
    
    $cacheKey = "broad_search_" . md5($query . '_' . $limit);
    $cache = new CacheManager();
    
    // Try to get from cache first
    $cachedResult = $cache->get($cacheKey);
    if ($cachedResult !== null) {
        echo json_encode($cachedResult);
        exit;
    }
    
    $api = new ApiClient();
    
    // Get a broader list of Pokémon to search within
    $pokemonList = $api->get("pokemon?limit={$limit}");
    
    if ($pokemonList && isset($pokemonList['results'])) {
        $queryLower = strtolower($query);
        $matches = [];
        
        foreach ($pokemonList['results'] as $pokemon) {
            // Check if the query matches the name or ID
            $pokemonId = explode('/', rtrim($pokemon['url'], '/'))[6]; // Extract ID from URL
            
            if (strpos(strtolower($pokemon['name']), $queryLower) !== false || 
                strpos($pokemonId, $query) !== false) {
                // Get detailed information for the matching Pokémon
                $details = $api->get("pokemon/{$pokemonId}");
                
                if ($details) {
                    $matches[] = $details;
                }
            }
        }
        
        // Limit results to avoid too many responses
        $matches = array_slice($matches, 0, 20);
        
        // Cache the results for 1 hour
        $cache->set($cacheKey, $matches, 3600);
        
        echo json_encode($matches);
    } else {
        echo json_encode([]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}