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
                        <p class="text-muted">Регистрация</p>
                    </div>

                    <form class="d-flex flex-column" method="POST" action="register">
                        <div class="mb-3">
                            <label for="name" class="form-label">Имя пользователя</label>
                            <input value="<?php echo $session->getFlash("name_value") ?>" type="text" class="form-control" id="name" name="name" placeholder="SillyGoose57">
                            <?php $key = "name_errors"; if ($session->has($key)): ?>
                            <ul class="m-0">
                                <?php foreach ($session->getFlash($key) as $error): ?>
                                <li class="text-danger"><small><?php echo $error ?></small></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input value="<?php echo $session->getFlash("email_value") ?>" type="text" class="form-control" id="email" name="email" placeholder="email@example.com">
                            <?php $key = "email_errors"; if ($session->has($key)): ?>
                                <ul class="m-0">
                                    <?php foreach ($session->getFlash($key) as $error): ?>
                                        <li class="text-danger"><small><?php echo $error ?></small></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль</label>
                            <div class="input-group">
                                <input value="<?php echo $session->getFlash("password_value") ?>" type="password" class="form-control" id="password" name="password" placeholder="8+ символов, A-z, 0-9">
                                <span class="input-group-text cursor-pointer" id="togglePassword"><i class="bi bi-eye-slash"></i></span>
                            </div>
                            <?php $key = "password_errors"; if ($session->has($key)): ?>
                                <ul class="m-0">
                                    <?php foreach ($session->getFlash($key) as $error): ?>
                                        <li class="text-danger"><small><?php echo $error ?></small></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="passwordCopy" class="form-label">Подтвердите пароль</label>
                            <input value="<?php echo $session->getFlash("passwordCopy_value") ?>" type="password" class="form-control" id="passwordCopy" name="passwordCopy" placeholder="Введите пароль еще раз">
                            <?php $key = "passwordCopy_errors"; if ($session->has($key)): ?>
                                <ul class="m-0">
                                    <li class="text-danger"><small><?php echo $session->getFlash($key) ?></small></li>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3 form-check ms-auto">
                            <input type="checkbox" class="form-check-input cursor-pointer" id="terms" name="terms" value="yes" required>
                            <label class="form-check-label cursor-pointer" for="terms">Я согласен с условиями пользования</label>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg py-3">Зарегистрироваться</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Уже есть аккаунт? <a href="login" class="text-decoration-none">Войти</a></p>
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
