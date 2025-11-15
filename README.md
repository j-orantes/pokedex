# Pokédex Web Application

Una aplicación web completa de Pokédex construida con PHP, Bootstrap 5, jQuery y Guzzle para consumir la API de Pokémon.

## Tecnologías utilizadas

- **PHP**: Lenguaje backend para consumir la API
- **Bootstrap 5**: Framework CSS para el diseño responsivo
- **jQuery**: Biblioteca JavaScript para funcionalidades interactivas
- **Guzzle**: Cliente HTTP para consumir la API de Pokémon
- **PokéAPI**: Servicio de API gratuito que proporciona datos de Pokémon

## Instalación

1. Asegúrate de tener instalado PHP 7.4 o superior
2. Instala Composer desde https://getcomposer.org/
3. Ejecuta los siguientes comandos en el directorio del proyecto:

```bash
composer install
```

4. Si no puedes usar Composer, el proyecto también incluye funcionalidad con cURL como alternativa a Guzzle.

## Estructura del proyecto

```
pokedex/
├── index.php           # Página principal
├── css/
│   └── style.css       # Estilos personalizados
├── js/
│   └── main.js         # Lógica JavaScript con jQuery
└── api/
    ├── config.php      # Configuración de la API
    ├── api_client.php  # Cliente API (Guzzle/cURL)
    ├── pokemon.php     # Lista de Pokémon
    ├── pokemon_details.php  # Detalles de un Pokémon
    └── pokemon_search.php   # Búsqueda de Pokémon
```

## Características

- Visualización de lista de Pokémon con imágenes
- Búsqueda por nombre o número de Pokémon
- Vista detallada de cada Pokémon (tipos, habilidades, estadísticas)
- Diseño responsivo para móviles y escritorio
- Interfaz moderna con componentes de Bootstrap

## API usada

Este proyecto consume la [PokéAPI](https://pokeapi.co/) para obtener datos sobre Pokémon.

## Licencia

Este proyecto está licenciado bajo la Licencia MIT.