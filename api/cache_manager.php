<?php
// api/cache_manager.php
// Simple file-based caching system

class CacheManager {
    private $cacheDir;
    
    public function __construct($cacheDir = 'cache') {
        $this->cacheDir = $cacheDir;
        
        // Create cache directory if it doesn't exist
        if (!file_exists($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }
    
    public function get($key) {
        $cacheFile = $this->getCacheFile($key);
        
        if (file_exists($cacheFile)) {
            $cacheData = json_decode(file_get_contents($cacheFile), true);
            
            // Check if cache is still valid
            if (time() - $cacheData['timestamp'] < $cacheData['ttl']) {
                return $cacheData['data'];
            } else {
                // Cache expired, remove it
                unlink($cacheFile);
            }
        }
        
        return null;
    }
    
    public function set($key, $data, $ttl = 3600) { // Default TTL: 1 hour
        $cacheFile = $this->getCacheFile($key);
        
        $cacheData = [
            'data' => $data,
            'timestamp' => time(),
            'ttl' => $ttl
        ];
        
        file_put_contents($cacheFile, json_encode($cacheData));
    }
    
    private function getCacheFile($key) {
        // Create a safe filename from the key
        $safeKey = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $key);
        return $this->cacheDir . '/' . $safeKey . '.cache';
    }
    
    public function clearExpired() {
        $files = glob($this->cacheDir . '/*.cache');
        $now = time();
        
        foreach ($files as $file) {
            $cacheData = json_decode(file_get_contents($file), true);
            if ($cacheData && ($now - $cacheData['timestamp'] >= $cacheData['ttl'])) {
                unlink($file);
            }
        }
    }
}