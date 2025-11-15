<?php
// api/get_all_pokemon.php
// API endpoint to get all Pokémon names for autocomplete functionality

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'api_client.php';
require_once 'cache_manager.php';

try {
    $cacheKey = "all_pokemon_names";
    $cache = new CacheManager();
    
    // Try to get from cache first
    $cachedResult = $cache->get($cacheKey);
    if ($cachedResult !== null) {
        echo json_encode($cachedResult);
        exit;
    }
    
    $api = new ApiClient();
    
    // Get a broader list of Pokémon (first 500 for autocomplete)
    $pokemonList = $api->get("pokemon?limit=500");
    
    if ($pokemonList && isset($pokemonList['results'])) {
        $pokemonData = [];
        
        foreach ($pokemonList['results'] as $pokemon) {
            $pokemonId = explode('/', rtrim($pokemon['url'], '/'))[6]; // Extract ID from URL
            $pokemonData[] = [
                'name' => $pokemon['name'],
                'url' => $pokemon['url'],
                'id' => $pokemonId
            ];
        }
        
        // Cache the results for 24 hours
        $cache->set($cacheKey, $pokemonData, 86400);
        
        echo json_encode($pokemonData);
    } else {
        echo json_encode([]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}