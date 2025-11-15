<?php
// api/api_client.php
// API client that uses Guzzle if available, otherwise falls back to cURL

require_once 'config.php';

class ApiClient {
    
    private $base_url;
    private $use_guzzle = false;
    
    public function __construct() {
        $this->base_url = POKEAPI_BASE_URL;
        
        // Check if Guzzle is available
        if (class_exists('GuzzleHttp\Client')) {
            $this->use_guzzle = true;
        }
    }
    
    /**
     * Make a GET request to the API
     */
    public function get($endpoint) {
        if ($this->use_guzzle) {
            return $this->guzzleGet($endpoint);
        } else {
            return $this->curlGet($endpoint);
        }
    }
    
    /**
     * Make a GET request using Guzzle
     */
    private function guzzleGet($endpoint) {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', $this->base_url . $endpoint, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'User-Agent' => 'Pokedex-App/1.0'
                ]
            ]);
            
            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();
            
            if ($statusCode === 200) {
                return json_decode($body, true);
            }
            
            return false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Make a GET request using cURL
     */
    private function curlGet($endpoint) {
        $url = $this->base_url . $endpoint;
        
        // Initialize cURL
        $ch = curl_init();
        
        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Pokedex-App/1.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Only for development
        
        // Execute the request
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        // Check for errors
        if (curl_error($ch)) {
            curl_close($ch);
            return false;
        }
        
        curl_close($ch);
        
        // Return response data
        if ($http_code === 200) {
            return json_decode($response, true);
        }
        
        return false;
    }
}