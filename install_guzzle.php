<?php
// install_guzzle.php
// Simple script to set up Guzzle if Composer is available

echo "<h2>Instalación de dependencias para el Pokedex</h2>";

if (file_exists('vendor/autoload.php')) {
    require_once 'vendor/autoload.php';
    echo "<p>Guzzle ya está instalado vía Composer.</p>";
} else {
    echo "<p>Guzzle no está instalado. Para instalarlo, ejecuta los siguientes comandos en tu terminal:</p>";
    echo "<pre>cd /Applications/XAMPP/xamppfiles/htdocs/pokedex\ncomposer require guzzlehttp/guzzle</pre>";
    echo "<p>O si no tienes Composer instalado, descárgalo desde <a href='https://getcomposer.org/'>https://getcomposer.org/</a></p>";
    
    echo "<p>Como alternativa, este proyecto ya incluye funcionalidad usando cURL en lugar de Guzzle.</p>";
}