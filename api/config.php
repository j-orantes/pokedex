<?php
// api/config.php
// Configuration file for API settings

// Define the base URL for the Pokémon API
define('POKEAPI_BASE_URL', 'https://pokeapi.co/api/v2/');

// Set default headers for API requests
define('API_HEADERS', [
    'Content-Type' => 'application/json',
    'Accept' => 'application/json',
    'User-Agent' => 'Pokedex-App/1.0'
]);