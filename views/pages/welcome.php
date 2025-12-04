<?php
/**
 * @var \App\Kernel\View\View $view
 */
?>

<?php $view->component('head') ?>
<!-- Welcome страница без хедера -->
<div class="auth-hero">
    <div class="container">
        <div class="row align-items-center">
            <!-- Левая часть - описание -->
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4 brand-text">Pictura</h1>
                <p class="lead mb-5 text-dark">Находите идеи для ваших проектов, вдохновляйтесь и делитесь своими творениями с миром.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="feature-card text-center">
                            <i class="bi bi-collection feature-icon"></i>
                            <h5 class="text-dark">Откройте для себя</h5>
                            <p class="text-muted mb-0">Миллионы идей для каждого проекта</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card text-center">
                            <i class="bi bi-upload feature-icon"></i>
                            <h5 class="text-dark">Поделитесь</h5>
                            <p class="text-muted mb-0">Делитесь своими работами с сообществом</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card text-center">
                            <i class="bi bi-heart feature-icon"></i>
                            <h5 class="text-dark">Сохраняйте</h5>
                            <p class="text-muted mb-0">Собирайте понравившиеся идеи</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card text-center">
                            <i class="bi bi-people feature-icon"></i>
                            <h5 class="text-dark">Сообщество</h5>
                            <p class="text-muted mb-0">Общайтесь с единомышленниками</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Правая часть - форма входа/регистрации -->
            <div class="col-lg-5 offset-lg-1">
                <div class="auth-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h2 class="h3 text-dark mb-2">Присоединяйтесь к Pictura</h2>
                        <p class="text-muted">Найдите свои следующие любимые идеи</p>
                    </div>

                    <!-- Кнопки входа и регистрации -->
                    <div class="d-grid gap-3">
                        <a href="login" class="btn btn-danger btn-lg py-3">
                            <i class="bi bi-person-fill me-2"></i>
                            Войти
                        </a>
                        <a href="register" class="btn btn-light btn-lg py-3 border">
                            <i class="bi bi-person-plus me-2"></i>
                            Зарегистрироваться
                        </a>
                    </div>

                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Продолжая, вы соглашаетесь с нашими
                            <a href="#" class="text-decoration-none text-dark">Условиями использования</a>
                        </small>
                    </div>

                    <hr class="my-4">

                    <!-- Быстрый вход для демо -->
                    <div class="text-center">
                        <p class="text-muted mb-3">Или продолжите как гость</p>
                        <a href="home" class="btn btn-outline-dark">
                            Продолжить без регистрации
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Футер -->
<footer class="bg-light py-4 border-top">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5 class="text-dark">Pictura</h5>
                <p class="text-muted mb-0">Платформа для творческих людей</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-muted mb-0">&copy; 2024 Pictura. Все права защищены.</p>
            </div>
        </div>
    </div>
</footer>
<?php $view->component('end') ?>

