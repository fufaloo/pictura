<?php
/**
 * @var \App\Kernel\View\ViewInterface $view
 * @var \App\Kernel\Session\SessionInterface $session
 */
?>

<?php $view->component('head') ?>
    <div class="auth-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                <div class="auth-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 brand-text mb-2">Pictura</h1>
                        <p class="text-muted">С возвращением</p>
                    </div>

                    <form class="d-flex flex-column" method="POST" action="login">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" value="<?php echo $session->getFlash('email_value') ?>" class="form-control" id="email" name="email" placeholder="email@example.com">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <div class="input-group">
                                <input type="password" value="<?php echo $session->getFlash('password_value') ?>" class="form-control" id="password" name="password" placeholder="8+ символов, A-z, 0-9">
                                <span class="input-group-text cursor-pointer" id="togglePassword"><i class="bi bi-eye-slash"></i></span>
                            </div>
                        </div>
                        <?php $key = "login_error"; if ($session->has($key)): ?>
                            <ul class="m-0">
                                <li class="text-danger"><small><?php echo $session->getFlash($key) ?></small></li>
                            </ul>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-danger btn-lg py-3">Войти</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Нет аккаунта? <a href="register" class="text-decoration-none">Зарегистрироваться</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = togglePassword.children[0];
    const password = document.getElementById('password');
    togglePassword.addEventListener('click', () => {
        if (password.getAttribute('type') == 'password'){
            password.setAttribute('type', 'text');
            eyeIcon.classList.remove('bi-eye-slash');
            eyeIcon.classList.add('bi-eye');
        } else {
            password.setAttribute('type', 'password');
            eyeIcon.classList.remove('bi-eye');
            eyeIcon.classList.add('bi-eye-slash');
        }
    });
</script>
<?php $view->component('end') ?>