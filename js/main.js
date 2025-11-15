$(document).ready(function() {
    // Variables para almacenar datos
    let allPokemon = [];
    let filteredPokemon = [];
    let currentTheme = localStorage.getItem('theme') || 'light';
    
    // Aplicar tema guardado
    if (currentTheme === 'dark') {
        $('html').attr('data-theme', 'dark');
    }
    
    // Cargar pokémones al iniciar y pre-cargar datos para autocompletado
    loadPokemonList();
    preloadPokemonData();

    // Evento para búsqueda
    $("#searchBtn").click(function() {
        const query = $("#searchInput").val().trim();
        if (query) {
            searchPokemon(query);
        }
    });

    // Evento para Enter en el input de búsqueda
    $("#searchInput").keypress(function(e) {
        if (e.which === 13) {
            $("#searchBtn").click();
        }
    });
    
    // Eventos para filtros por tipo
    $('.filter-btn').click(function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        const type = $(this).data('type');
        filterPokemonByType(type);
    });
    
    // Evento para el toggle de tema
    $('#themeToggle').click(function() {
        toggleTheme();
    });
    
    // Evento para teclado en el toggle de tema
    $('#themeToggle').keypress(function(e) {
        if (e.which === 13 || e.which === 32) { // Enter o espacio
            toggleTheme();
        }
    });
    
    // Implementar autocompletado con debouncing
    let searchTimeout;
    $("#searchInput").on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().toLowerCase();
        
        if (query.length > 1) {
            // Debounce the search to avoid too many requests
            searchTimeout = setTimeout(() => {
                showAutocomplete(query);
            }, 300); // Wait 300ms after user stops typing
        } else {
            $('.autocomplete-items').remove();
            clearTimeout(searchTimeout);
        }
    });
    
    // Cerrar autocompletado al hacer clic fuera
    $(document).click(function(e) {
        if (!$(e.target).closest('#searchInput').length) {
            $('.autocomplete-items').remove();
        }
    });
});

// Preload Pokémon data for autocomplete
async function preloadPokemonData() {
    try {
        const response = await $.ajax({
            url: 'api/get_all_pokemon.php',
            method: 'GET'
        });
        allPokemon = response;
    } catch (error) {
        console.error('Error preloading Pokémon data:', error);
        // Fallback to loading the first set of Pokémon if preload fails
        $.ajax({
            url: 'api/pokemon.php',
            method: 'GET',
            data: { offset: 0, limit: 100 }
        }).done(function(response) {
            allPokemon = response.results;
        });
    }
}

// Función para cargar la lista de pokémones
function loadPokemonList(offset = 0, limit = 24) {
    $.ajax({
        url: 'api/pokemon.php',
        method: 'GET',
        data: {
            offset: offset,
            limit: limit
        },
        success: function(response) {
            allPokemon = response.results;
            filteredPokemon = [...allPokemon];
            displayPokemonList(filteredPokemon);
        },
        error: function() {
            $("#pokemonList").html('<div class="col-12"><div class="alert alert-danger" role="alert">Error al cargar los pokémones</div></div>');
        }
    });
}

// Función para mostrar la lista de pokémones
function displayPokemonList(pokemonList) {
    if (pokemonList.length === 0) {
        $("#pokemonList").html('<div class="col-12"><div class="alert alert-info text-center" role="alert">No se encontraron pokémones</div></div>');
        return;
    }
    
    let html = '';
    
    pokemonList.forEach(function(pokemon, index) {
        // Obtener solo el número del ID del pokémon
        const pokemonId = pokemon.url.split('/')[6];
        
        html += `
        <div class="col mb-4 fade-in" style="animation-delay: ${index * 0.05}s;" role="listitem">
            <div class="card pokemon-card h-100">
                <div class="pokemon-image">
                    <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/${pokemonId}.png" 
                         alt="${pokemon.name}" 
                         class="img-fluid"
                         onerror="this.src='https://via.placeholder.com/150x150?text=?';" 
                         loading="lazy">
                    <div class="pokemon-id">#${pokemonId.padStart(3, '0')}</div>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title pokemon-name">${capitalizeFirstLetter(pokemon.name)}</h5>
                    <div class="pokemon-types" id="types-${pokemonId}"></div>
                </div>
                <div class="card-footer text-center">
                    <button class="btn btn-sm btn-outline-primary" onclick="showPokemonDetails(${pokemonId})" aria-label="Ver detalles de ${pokemon.name}">
                        Ver Detalles
                    </button>
                </div>
            </div>
        </div>`;
    });

    $("#pokemonList").html(html);

    // Cargar los tipos para cada pokémon
    pokemonList.forEach(function(pokemon) {
        const pokemonId = pokemon.url.split('/')[6];
        loadPokemonTypes(pokemonId);
    });
}

// Función para mostrar skeletons mientras se cargan datos
function showSkeletons(count = 12) {
    let html = '';
    
    for (let i = 0; i < count; i++) {
        html += `
        <div class="col mb-4">
            <div class="card skeleton-card h-100">
                <div class="pokemon-image skeleton-image"></div>
                <div class="card-body text-center">
                    <div class="skeleton-name"></div>
                    <div class="skeleton-types">
                        <div class="skeleton-type"></div>
                        <div class="skeleton-type"></div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <div style="height: 30px; background-color: var(--skeleton-color); border-radius: 5px;"></div>
                </div>
            </div>
        </div>`;
    }
    
    $("#pokemonList").html(html);
}

// Función para cargar los tipos de un pokémon
function loadPokemonTypes(pokemonId) {
    $.ajax({
        url: `api/pokemon_details.php`,
        method: 'GET',
        data: {
            id: pokemonId
        },
        success: function(response) {
            const typesHtml = response.types.map(typeInfo => {
                const type = typeInfo.type.name;
                return `<span class="type-badge type-${type}" aria-label="Tipo: ${type}">${type}</span>`;
            }).join('');
            
            $(`#types-${pokemonId}`).html(typesHtml);
        }
    });
}

// Función para buscar un pokémon específico
async function searchPokemon(query) {
    showSkeletons(6); // Mostrar skeletons durante la búsqueda
    
    try {
        // Primero intentamos buscar directamente por nombre o ID
        const directResponse = await $.ajax({
            url: 'api/pokemon_search.php',
            method: 'GET',
            data: {
                q: query
            }
        });
        
        if (directResponse && directResponse.length > 0) {
            filteredPokemon = directResponse;
            displayPokemonList(directResponse);
            return;
        }
        
        // Si no encontramos resultados directos, hacemos una búsqueda amplia
        const broadSearchResponse = await $.ajax({
            url: 'api/broad_search.php',
            method: 'GET',
            data: {
                q: query,
                limit: 150  // Buscar en los primeros 150 pokémones
            }
        });
        
        if (broadSearchResponse && broadSearchResponse.length > 0) {
            filteredPokemon = broadSearchResponse;
            displayPokemonList(broadSearchResponse);
        } else {
            $("#pokemonList").html('<div class="col-12"><div class="alert alert-info text-center" role="alert">No se encontraron pokémones</div></div>');
        }
    } catch (error) {
        console.error('Error en la búsqueda:', error);
        $("#pokemonList").html('<div class="col-12"><div class="alert alert-danger text-center" role="alert">Error al buscar pokémones</div></div>');
    }
}

// Función para filtrar pokémones por tipo
function filterPokemonByType(type) {
    if (type === 'all') {
        displayPokemonList(filteredPokemon);
        return;
    }
    
    showSkeletons(8); // Mostrar skeletons durante el filtrado
    
    // Si ya tenemos todos los detalles cargados, filtramos localmente
    if (allPokemon.length > 0 && allPokemon[0].types) {
        const filtered = allPokemon.filter(pokemon => {
            // Buscar detalles del pokémon para obtener sus tipos
            return pokemon.types && pokemon.types.some(t => t.type.name === type);
        });
        displayPokemonList(filtered);
    } else {
        // Si no tenemos los detalles, debemos obtenerlos antes de filtrar
        // Para esta implementación, mostraremos todos y permitiremos que el cliente los filtre
        loadPokemonListWithTypes(type);
    }
}

// Cargar pokémones con sus tipos para filtrar
function loadPokemonListWithTypes(filterType = null) {
    $.ajax({
        url: 'api/pokemon.php',
        method: 'GET',
        data: {
            offset: 0,
            limit: 24
        },
        success: function(response) {
            const pokemonPromises = response.results.map(pokemon => {
                const pokemonId = pokemon.url.split('/')[6];
                return $.ajax({
                    url: `api/pokemon_details.php`,
                    method: 'GET',
                    data: { id: pokemonId }
                });
            });
            
            $.when(...pokemonPromises).done(function() {
                // Procesar todas las respuestas
                const allResponses = arguments;
                const pokemonWithType = response.results.map((pokemon, index) => {
                    const details = allResponses[index][0]; // Obtener los detalles
                    pokemon.types = details.types; // Agregar tipos al objeto
                    return pokemon;
                });
                
                allPokemon = pokemonWithType;
                
                if (filterType && filterType !== 'all') {
                    const filtered = pokemonWithType.filter(pokemon => 
                        pokemon.types.some(t => t.type.name === filterType)
                    );
                    displayPokemonList(filtered);
                } else {
                    displayPokemonList(pokemonWithType);
                }
            });
        },
        error: function() {
            $("#pokemonList").html('<div class="col-12"><div class="alert alert-danger" role="alert">Error al cargar los pokémones</div></div>');
        }
    });
}

// Función para mostrar detalles del pokémon en el modal
function showPokemonDetails(pokemonId) {
    showSkeletonsInModal(); // Mostrar skeletons en el modal
    
    $.ajax({
        url: `api/pokemon_details.php`,
        method: 'GET',
        data: {
            id: pokemonId
        },
        success: function(response) {
            const pokemon = response;
            
            let typesHtml = '';
            if (pokemon.types && pokemon.types.length > 0) {
                typesHtml = pokemon.types.map(typeInfo => {
                    const type = typeInfo.type.name;
                    return `<span class="type-badge type-${type} me-2" aria-label="Tipo: ${type}">${capitalizeFirstLetter(type)}</span>`;
                }).join('');
            }
            
            let abilitiesHtml = '';
            if (pokemon.abilities && pokemon.abilities.length > 0) {
                abilitiesHtml = pokemon.abilities.map(abilityInfo => {
                    const abilityName = abilityInfo.ability.name;
                    return `<span class="badge bg-secondary me-2" aria-label="Habilidad: ${abilityName}">${capitalizeFirstLetter(abilityName)}</span>`;
                }).join('');
            }
            
            let statsHtml = '';
            if (pokemon.stats && pokemon.stats.length > 0) {
                statsHtml = pokemon.stats.map(stat => {
                    const statName = stat.stat.name;
                    const statValue = stat.base_stat;
                    // Valor máximo posible para estadísticas base es 255 (HP de Blissey)
                    const maxStat = 255;
                    const percentage = Math.min(100, (statValue / maxStat) * 100);
                    
                    return `
                    <div class="stat-row d-flex align-items-center">
                        <div class="stat-name">${capitalizeFirstLetter(statName)}</div>
                        <div class="stat-value">${statValue}</div>
                        <div class="stat-bar">
                            <div class="stat-bar-fill" style="width: ${percentage}%;" aria-label="${statName}: ${statValue}"></div>
                        </div>
                    </div>`;
                }).join('');
            }
            
            const modalContent = `
            <div class="text-center">
                <img src="${pokemon.sprites.other['official-artwork'].front_default}" 
                     alt="${pokemon.name}" 
                     class="img-fluid mb-3"
                     onerror="this.src='https://via.placeholder.com/300x300?text=?';">
                <h3 class="pokemon-name">${capitalizeFirstLetter(pokemon.name)}</h3>
                <h5>ID: #${pokemon.id.toString().padStart(3, '0')}</h5>
                
                <div class="mt-3">
                    <h6>Tipos:</h6>
                    <div class="pokemon-types d-inline-block">${typesHtml}</div>
                </div>
                
                <div class="mt-3">
                    <h6>Habilidades:</h6>
                    <div>${abilitiesHtml}</div>
                </div>
                
                <div class="stats-container mt-4">
                    <h6>Estadísticas:</h6>
                    ${statsHtml}
                </div>
                
                <div class="mt-4">
                    <h6>Peso:</h6>
                    <p>${pokemon.weight / 10} kg</p>
                    
                    <h6>Altura:</h6>
                    <p>${pokemon.height / 10} m</p>
                </div>
            </div>`;
            
            $("#modalContent").html(modalContent);
            $("#pokemonModal").modal('show');
        },
        error: function() {
            $("#modalContent").html('<div class="alert alert-danger text-center" role="alert">Error al cargar los detalles del pokémon</div>');
            $("#pokemonModal").modal('show');
        }
    });
}

// Función para mostrar skeletons en el modal
function showSkeletonsInModal() {
    const skeletonContent = `
    <div class="text-center">
        <div style="height: 300px; background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%); 
                   background-size: 200% 100%; animation: skeleton-shimmer 1.5s infinite; 
                   margin: 0 auto 20px; width: 300px; border-radius: 10px;"></div>
        <div style="height: 30px; background: #f0f0f0; width: 80%; margin: 10px auto; border-radius: 5px;"></div>
        <div style="height: 20px; background: #f0f0f0; width: 60%; margin: 10px auto; border-radius: 5px;"></div>
        
        <div class="mt-3">
            <h6>Tipos:</h6>
            <div class="d-flex justify-content-center gap-2">
                <div style="height: 25px; background: #f0f0f0; width: 60px; border-radius: 12px;"></div>
                <div style="height: 25px; background: #f0f0f0; width: 60px; border-radius: 12px;"></div>
            </div>
        </div>
        
        <div class="mt-3">
            <h6>Habilidades:</h6>
            <div class="d-flex justify-content-center gap-2">
                <div class="badge bg-secondary" style="opacity: 0.5;">Cargando...</div>
                <div class="badge bg-secondary" style="opacity: 0.5;">Cargando...</div>
            </div>
        </div>
        
        <div class="stats-container mt-4">
            <h6>Estadísticas:</h6>
            <div class="stat-row d-flex align-items-center">
                <div class="stat-name">HP</div>
                <div class="stat-value">--</div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width: 50%; background-color: #e0e0e0;"></div>
                </div>
            </div>
            <div class="stat-row d-flex align-items-center">
                <div class="stat-name">Ataque</div>
                <div class="stat-value">--</div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width: 50%; background-color: #e0e0e0;"></div>
                </div>
            </div>
            <div class="stat-row d-flex align-items-center">
                <div class="stat-name">Defensa</div>
                <div class="stat-value">--</div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width: 50%; background-color: #e0e0e0;"></div>
                </div>
            </div>
        </div>
    </div>`;
    
    $("#modalContent").html(skeletonContent);
    $("#pokemonModal").modal('show');
}

// Función para capitalizar la primera letra
function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}

// Función para mostrar autocompletado
function showAutocomplete(query) {
    // Remover autocompletado anterior si existe
    $('.autocomplete-items').remove();
    
    // Buscar coincidencias
    const matches = allPokemon.filter(pokemon => 
        pokemon.name.toLowerCase().includes(query.toLowerCase())
    ).slice(0, 5); // Limitar a 5 resultados
    
    if (matches.length === 0) return;
    
    let autocompleteHtml = '<div class="autocomplete-items">';
    
    matches.forEach(match => {
        const pokemonId = match.url.split('/')[6];
        autocompleteHtml += `
        <div onclick="selectAutocomplete('${match.name}', ${pokemonId})" 
             onmouseover="this.style.backgroundColor='${$('html').attr('data-theme') === 'dark' ? '#3a3a3a' : '#f0f0f0'}'" 
             onmouseout="this.style.backgroundColor=''" 
             style="padding: 10px; cursor: pointer; border-bottom: 1px solid var(--border-color);">
            ${capitalizeFirstLetter(match.name)} (#${pokemonId.padStart(3, '0')})
        </div>`;
    });
    
    autocompleteHtml += '</div>';
    
    // Agregar autocompletado después del input
    $('#searchInput').after(autocompleteHtml);
}

// Función para seleccionar un elemento del autocompletado
function selectAutocomplete(pokemonName, pokemonId) {
    $('#searchInput').val(pokemonName);
    $('.autocomplete-items').remove();
    showPokemonDetails(pokemonId);
}

// Función para alternar el tema
function toggleTheme() {
    const currentTheme = $('html').attr('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    $('html').attr('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    // Actualizar icono del toggle
    const themeToggle = $('#themeToggle');
    if (newTheme === 'dark') {
        themeToggle.html('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/></svg>');
    } else {
        themeToggle.html('<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707z"/></svg>');
    }
}