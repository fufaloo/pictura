<?php
/**
 * @var \App\Kernel\Auth\AuthInterface $auth
 * @var string $search
 * @var string $page
 * @var int $profileId
 */

?>

<!-- Header -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="/home">Pictura</a>

        <!-- Поиск -->
        <div class="search-container">
            <div class="input-group">
                <input type="text"
                       value="<?php if (isset($search)) echo $search ?>"
                       class="form-control"
                       id="searchInput"
                       data-page-name="<?php echo $page;?>"
                       autocomplete="off"
                       placeholder="Поиск..."
                       onfocus="handleSearchFocus()"
                       oninput="handleSearchInput()"
                       onkeydown="handleSearchKeydown(event)">
                <button class="btn btn-outline-secondary" type="button" onclick="performSearch()">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <!-- Область подсказок -->
            <div class="search-suggestions" id="searchSuggestions">
                <!-- Подсказки будут добавляться через JavaScript -->
            </div>
        </div>

        <!-- Кнопка для мобильных устройств -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>


        <!-- Навигационные элементы -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if($auth->check()): $user = $auth->getUser();?>
                    <?php if($user->isAdmin()): ?>
                    <li class="nav-item ms-auto me-1 mb-1">
                        <a href="/admin" class="btn btn-outline-dark"><i class="bi bi-clipboard-data"></i> Админ-панель</a>
                    </li>
                    <?php endif; ?>

                <li class="nav-item ms-auto me-1 mb-1">
                    <a href="/home" class="btn btn-outline-dark <?= $page == 'home' ? 'active' : '' ?>"><i class="bi bi-house"></i></i></a>
                </li>

                <li class="nav-item ms-auto me-1 mb-1">
                    <a href="/upload" class="btn btn-outline-dark <?= $page == 'upload' ? 'active' : '' ?>"><i class="bi bi-plus-square"></i></a>
                </li>


                <li class="nav-item ms-auto me-1 mb-1">
                    <a class="btn btn-outline-dark <?= ($page == 'profile' && $user->getId()==$profileId ) ? 'active' : '' ?>" href="<?php echo "profile?id=".$user->getId()?>"><i class="bi bi-person"></i></a>
                </li>


                <li class="nav-item ms-auto me-1 mb-1">
                    <form method="post" action="/logout">
                        <button id="logout_btn" class="btn btn-outline-dark"><i class="bi bi-box-arrow-right"></i></button>
                    </form>
                </li>
                <?php else: ?>
                <li class="nav-item ms-auto me-1 mb-1">
                    <a href="/home" class="btn btn-outline-dark <?= $page == 'home' ? 'active' : '' ?>"><i class="bi bi-house"></i></i></a>
                </li>
                <li class="nav-item ms-auto me-1 mb-1">
                    <a href="/register" class="btn btn-outline-dark">Регистрация</a>
                </li>
                <li class="nav-item ms-auto me-1 mb-1">
                    <a href="/login" class="btn btn-outline-dark">Войти</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>



    </div>
</nav>
<script>
    let searchTimeout;

    function toggleSearchSuggestions(show) {
        const suggestions = document.getElementById('searchSuggestions');
        if (show){
            suggestions.style.display = 'block';
            handleSearchInput();
        } else {
            suggestions.style.display = 'none';
        }
    }

    function handleSearchFocus() {
        const input = document.getElementById('searchInput');
        handleSearchInput();
        toggleSearchSuggestions(true);
    }

    function handleSearchInput() {
        const input = document.getElementById('searchInput');

        clearTimeout(searchTimeout);

        if (input.value.length > 0) {
            searchTimeout = setTimeout(() => {
                fetch(`tag?search=${encodeURIComponent(input.value)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.tags.length > 0) {
                            updateSuggestions(data.tags, 'Результаты поиска');
                        } else {
                            // Fallback если запрос не сработал
                            updateSuggestions([], 'Результаты поиска');
                        }
                    })
                    .catch(error => {
                        console.error('Error loading tags:', error);
                        // Fallback при ошибке
                        updateSuggestions([], 'Результаты поиска');
                    });
            }, 300);
        } else {
            fetch('tag')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.tags.length > 0) {
                        updateSuggestions(data.tags, 'Популярные теги');
                    } else {
                        // Fallback если запрос не сработал
                        updateSuggestions([], 'Популярные теги');
                    }
                })
                .catch(error => {
                    console.error('Error loading tags:', error);
                    // Fallback при ошибке
                    updateSuggestions([], 'Популярные теги');
                });
        }
    }

    function updateSuggestions(tags, title = '') {
        const container = document.getElementById('searchSuggestions');
        container.innerHTML = '';

        if (title) {
            const titleEl = document.createElement('div');
            titleEl.className = 'search-suggestion-title';
            titleEl.textContent = title;
            container.appendChild(titleEl);
        }

        tags.forEach(tag => {
            const item = document.createElement('div');
            item.className = 'search-suggestion-item';
            item.textContent = tag;
            item.onclick = function() {
                document.getElementById('searchInput').value = tag;
                toggleSearchSuggestions(false);
                performSearch()
            };
            container.appendChild(item);
        });
    }

    function handleSearchKeydown(e) {
        if (e.key === 'Enter') {
            performSearch();
            toggleSearchSuggestions(false);
        }
    }

    function performSearch() {
        const searchTerm = document.getElementById('searchInput');
        const page = searchTerm.getAttribute('data-page-name');
        const searchValue = searchTerm.value.trim();

        if (searchValue) {
            // Всегда ведем на home с параметрами поиска и сортировкой по релевантности
            window.location.href = `/home?sort=relevant&search=${encodeURIComponent(searchValue)}`;
        } else {
            // Если поиск пустой, просто перезагружаем страницу без параметра search
            window.location.href = '/home';
        }
    }



    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-container')) {
            toggleSearchSuggestions(false);
        }
    });


</script>