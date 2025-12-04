<?php
/**
 * @var \App\Kernel\View\ViewInterface $view
 * @var \App\Kernel\Auth\AuthInterface $auth
 * @var \App\Kernel\Storage\StorageInterface $storage
 * @var array<\App\Models\Post> $created
 * @var array<\App\Models\Post> $liked
 * @var \App\Models\User $user
 * @var string $page
 */
?>

<?php $view->component('head') ?>
<?php $view->component('header', ['page' => $page, 'profileId' => $user->getId()]) ?>
    <!-- Профиль -->
    <div class="container mt-4">
        <div class="text-center">
            <img src="<?php echo $storage->url("users/".$user->getId()."/original.".$user->getAvatarType()); ?>" alt="Avatar" class="rounded-circle mb-3" width="150" height="150">
            <h2><?php echo $user->getName()?></h2>

            <?php if ($auth->isCurrentUser($user->getId())): ?>
                <button class="btn btn-outline-secondary mt-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                    <i class="bi bi-pencil me-1"></i> Редактировать профиль
                </button>
            <?php endif; ?>
        </div>

        <!-- Переключатель -->
        <ul class="nav nav-tabs justify-content-center mt-4" id="profileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="created-tab" data-bs-toggle="tab" data-bs-target="#created" type="button" role="tab" aria-controls="created" aria-selected="true">Созданные</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="liked-tab" data-bs-toggle="tab" data-bs-target="#liked" type="button" role="tab" aria-controls="liked" aria-selected="false">Понравившиеся</button>
            </li>
        </ul>

        <!-- Контент вкладок -->
        <div class="tab-content mt-4">
            <div class="tab-pane fade show active" role="tabpanel" id="created">
                <div class="row masonry-grid" data-masonry='{"percentPosition": true}'>


                    <?php foreach ($created as $post): ?>
                        <div class="col-sm-6 col-lg-4 masonry-item" id="post-<?php echo $post->getId(); ?>">
                            <div class="post-wrapper position-relative">
                                <div class="card border-0 shadow-sm">
                                    <a href="<?php echo "post?id=".$post->getId(); ?>" class="text-decoration-none">
                                        <img src="<?php echo $storage->url("posts/".$post->getId()."/original.".$post->getImageType()); ?>"
                                             class="w-100 card-img-top"
                                             alt="<?php echo $post->getName(); ?>"
                                             loading="lazy">
                                    </a>

                                    <!-- Кнопка удаления -->
                                    <?php if ($auth->isCurrentUser($user->getId())): ?>
                                        <button class="btn btn-danger btn-sm delete-post-btn"
                                                data-post-id="<?php echo $post->getId(); ?>"
                                                title="Удалить пост">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>


                </div>
            </div>
            <div class="tab-pane fade" role="tabpanel" id="liked">
                <div class="row masonry-grid" data-masonry='{"percentPosition": true}'>

                    <?php foreach ($liked as $post): ?>
                        <div class="col-sm-6 col-lg-4 masonry-item">
                            <div class="post-wrapper position-relative">
                                <div class="card border-0 shadow-sm">
                            <a href="<?php echo "post?id=".$post->getId(); ?>">
                                <div class="card">
                                    <img src="<?php echo $storage->url("posts/".$post->getId()."/original.".$post->getImageType()); ?>" class="w-100" class="card-img-top" alt="<?php echo $post->getName(); ?>">
                                </div>
                            </a>
                                </div></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно редактирования -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Редактировать профиль</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm" method="POST" action="profile" enctype="multipart/form-data">
                        <input type="hidden" value="<?php echo $user->getId()?>" name="id">
                        <div class="mb-4 text-center">
                            <div class="position-relative d-inline-block">
                                <img id="avatarPreview" src="<?php echo $storage->url("users/".$user->getId()."/original.".$user->getAvatarType()); ?>"
                                     alt="Avatar" class="rounded-circle mb-2" width="120" height="120">
                                <label for="avatarInput" class="btn btn-sm btn-outline-secondary position-absolute bottom-0 end-0 rounded-circle"
                                       style="width: 35px; height: 35px; cursor: pointer;">
                                    <i class="bi bi-camera"></i>
                                </label>
                            </div>
                            <input type="file" class="d-none" id="avatarInput" name="avatar" accept="image/*" onchange="previewAvatar(this)">
                            <div class="form-text">Нажмите для загрузки аватарки</div>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Имя пользователя</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= htmlspecialchars($user->getName()) ?>" required>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" form="editProfileForm" class="btn btn-danger">Сохранить изменения</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Модальное окно подтверждения удаления -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Подтверждение удаления</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Вы уверены, что хотите удалить этот пост? Это действие невозможно отменить.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Удалить</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let masonry;

        function initMasonry() {
            // Удаляем старый экземпляр Masonry если есть
            if (masonry) {
                masonry.destroy();
            }

            // Инициализируем Masonry для активной вкладки
            const activeTab = document.querySelector('.tab-pane.active .masonry-grid');
            if (activeTab) {
                imagesLoaded(activeTab, function() {
                    masonry = new Masonry(activeTab, {
                        itemSelector: '.masonry-item',
                        percentPosition: true,
                    });


                });


            }
        }



        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarPreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        document.getElementById('editProfileModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('avatarPreview').src = '<?php echo $storage->url("users/".$user->getId()."/original.".$user->getAvatarType()); ?>';
            document.getElementById('avatarInput').value = '';
        });

        document.getElementById('editProfileForm').addEventListener('submit', function(e) {
            const usernameInput = document.getElementById('name');
            const avatarInput = document.getElementById('avatarInput');

            const originalUsername = '<?= htmlspecialchars($user->getName()) ?>';
            // Проверяем, были ли изменения
            const usernameChanged = usernameInput.value !== originalUsername;
            const avatarChanged = avatarInput.files.length > 0;

            if (!usernameChanged && !avatarChanged) {
                e.preventDefault();
                alert('Вы не внесли никаких изменений');
                return;
            }
        });



        function setupDeleteButtons() {
            // Обработчик клика по кнопке удаления
            document.querySelectorAll('.delete-post-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    postToDelete = this.getAttribute('data-post-id');

                    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                    modal.show();
                });
            });
        }

        // Обработчик подтверждения удаления
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (!postToDelete) return;

            const deleteBtn = this;
            const originalText = deleteBtn.innerHTML;

            deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Удаление...';
            deleteBtn.disabled = true;


            const formData = new FormData();
            formData.append('id_post', postToDelete);
            fetch('/post/delete', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const postElement = document.getElementById('post-' + postToDelete);
                        if (postElement) {
                            postElement.remove();

                            setTimeout(() => {
                                initMasonry();
                            }, 100);
                        }

                        alert('Пост успешно удален!');
                    } else {
                        throw new Error(data.message || 'Ошибка при удалении');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Ошибка при удалении поста: ' + error.message);
                })
                .finally(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal'));
                    if (modal) modal.hide();
                    deleteBtn.innerHTML = originalText;
                    deleteBtn.disabled = false;
                    postToDelete = null;
                });
        });

        // Очистка при закрытии модального окна
        document.getElementById('confirmDeleteModal').addEventListener('hidden.bs.modal', function() {
            postToDelete = null;
        });

        // Инициализация при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                initMasonry();
                setupDeleteButtons();
            }, 100);
        });


        // При переключении табов
        document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function() {
                setTimeout(() => {
                    initMasonry();
                    setupDeleteButtons();
                }, 100);
            });
        });

    </script>
    <script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.imagesloaded/5.0.0/imagesloaded.pkgd.min.js"></script>

<?php $view->component('end') ?>