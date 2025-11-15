<?php
// test_api.php - Simple test to verify API connection

echo "<h2>Test de Conexión a la API de Pokémon</h2>";

// Include the API client
require_once 'api/api_client.php';

$api = new ApiClient();

// Test 1: Get a specific Pokémon (Pikachu)
echo "<h3>Test 1: Obteniendo información de Pikachu (ID: 25)</h3>";
$pikachu = $api->get('pokemon/25');

if ($pikachu) {
    echo "<p style='color: green;'>✓ Conexión exitosa a la API</p>";
    echo "<p><strong>Nombre:</strong> " . ucfirst($pikachu['name']) . "</p>";
    echo "<p><strong>ID:</strong> " . $pikachu['id'] . "</p>";
    echo "<p><strong>Peso:</strong> " . $pikachu['weight'] . "</p>";
    echo "<p><strong>Altura:</strong> " . $pikachu['height'] . "</p>";
    
    echo "<h4>Tipos:</h4><ul>";
    foreach ($pikachu['types'] as $type) {
        echo "<li>" . ucfirst($type['type']['name']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>✗ Error al conectar con la API</p>";
}

echo "<br>";

// Test 2: Get list of Pokémon
echo "<h3>Test 2: Obteniendo lista de Pokémon (offset: 0, limit: 5)</h3>";
$pokemonList = $api->get('pokemon?offset=0&limit=5');

if ($pokemonList && isset($pokemonList['results']) && count($pokemonList['results']) > 0) {
    echo "<p style='color: green;'>✓ Lista de Pokémon obtenida correctamente</p>";
    echo "<ul>";
    foreach ($pokemonList['results'] as $pokemon) {
        echo "<li>" . ucfirst($pokemon['name']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>✗ Error al obtener la lista de Pokémon</p>";
}

echo "<br>";

// Test 3: Check Guzzle availability
echo "<h3>Test 3: Disponibilidad de Guzzle</h3>";
if (class_exists('GuzzleHttp\Client')) {
    echo "<p style='color: green;'>✓ Guzzle está disponible</p>";
} else {
    echo "<p style='color: orange;'>⚠ Guzzle no está instalado, usando cURL como alternativa</p>";
}
?>