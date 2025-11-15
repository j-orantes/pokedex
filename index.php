<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex - Enciclopedia Pokémon</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-5">
        <header class="text-center mb-5" role="banner">
            <h1 class="display-4 fw-bold" aria-label="Pokédex - Enciclopedia Pokémon">Pokédex</h1>
            <p class="lead">Enciclopedia completa de Pokémon</p>
        </header>

        <div class="search-controls position-relative" role="search">
            <div class="theme-toggle" id="themeToggle" role="button" aria-label="Cambiar modo claro/oscuro" tabindex="0">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
                </svg>
            </div>
            
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Busca por nombre, # o tipo..." aria-label="Buscar Pokémon">
                        <button class="btn btn-primary" type="button" id="searchBtn" aria-label="Buscar Pokémon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="filters-container mt-3">
                <h6 class="mb-2">Filtrar por tipo:</h6>
                <button class="filter-btn active" data-type="all" aria-pressed="true">Todos</button>
                <button class="filter-btn" data-type="normal" aria-pressed="false">Normal</button>
                <button class="filter-btn" data-type="fire" aria-pressed="false">Fuego</button>
                <button class="filter-btn" data-type="water" aria-pressed="false">Agua</button>
                <button class="filter-btn" data-type="electric" aria-pressed="false">Eléctrico</button>
                <button class="filter-btn" data-type="grass" aria-pressed="false">Planta</button>
                <button class="filter-btn" data-type="ice" aria-pressed="false">Hielo</button>
                <button class="filter-btn" data-type="fighting" aria-pressed="false">Lucha</button>
                <button class="filter-btn" data-type="poison" aria-pressed="false">Veneno</button>
                <button class="filter-btn" data-type="ground" aria-pressed="false">Tierra</button>
                <button class="filter-btn" data-type="flying" aria-pressed="false">Volador</button>
                <button class="filter-btn" data-type="psychic" aria-pressed="false">Psíquico</button>
                <button class="filter-btn" data-type="bug" aria-pressed="false">Bicho</button>
                <button class="filter-btn" data-type="rock" aria-pressed="false">Roca</button>
                <button class="filter-btn" data-type="ghost" aria-pressed="false">Fantasma</button>
                <button class="filter-btn" data-type="dragon" aria-pressed="false">Dragón</button>
                <button class="filter-btn" data-type="dark" aria-pressed="false">Siniestro</button>
                <button class="filter-btn" data-type="steel" aria-pressed="false">Acero</button>
                <button class="filter-btn" data-type="fairy" aria-pressed="false">Hada</button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div id="pokemonList" class="row" role="list">
                    <!-- Pokémon cards will be loaded here -->
                    <div class="col-12 text-center">
                        <div class="pokeball-loader" role="status" aria-label="Cargando Pokémon...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para mostrar detalles del Pokémon -->
        <div class="modal fade" id="pokemonModal" tabindex="-1" aria-labelledby="pokemonModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="pokemonModalLabel">Detalles del Pokémon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div id="modalContent">
                            <!-- Detalles del Pokémon se cargarán aquí -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>
</html>