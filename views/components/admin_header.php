<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-danger">
        <div class="container">
            <!-- Заголовок -->
            <a class="navbar-brand" href="/admin">
                <i class="bi bi-images"></i> Админ-панель
            </a>

            <!-- Кнопка для мобильных устройств -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>


            <!-- Навигационные элементы -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <!-- На сайт -->
                    <li class="nav-item ms-auto me-1 mb-1">
                        <a class="btn btn-outline-dark" href="/home">
                            <i class="bi bi-globe"></i> На сайт
                        </a>
                    </li>


                    <!-- Жалобы -->
                    <li class="nav-item ms-auto me-1 mb-1">
                        <a class="btn btn-outline-dark" href="/admin/reports">
                            <i class="bi bi-flag"></i> Жалобы
                        </a>
                    </li>


                    <!-- Выйти (форма) -->
                    <li class="nav-item ms-auto me-1 mb-1">
                        <form method="POST" action="logout" class="d-inline">
                            <button type="submit" class="btn btn-outline-dark">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>