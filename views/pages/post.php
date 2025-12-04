<?php
/**
 * @var \App\Kernel\View\ViewInterface $view
 * @var \App\Kernel\Auth\AuthInterface $auth
 * @var \App\Kernel\Storage\StorageInterface $storage
 * @var \App\Models\Post $post
 * @var array<\App\Models\Tag> $tags
 * @var array<\App\Models\Post> $similarPosts
 * @var array<\App\Models\Comment> $comments
 * @var string $url
 */
?>

<?php $view->component('head') ?>
<?php $view->component('header') ?>
<!-- Основной контент -->
<div class="container mt-4">
    <!-- Верхняя часть с изображением и информацией -->
    <div class="row mb-5">
        <!-- Изображение -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="image-container" style="height: calc(100vh - 200px); overflow: hidden; display: flex; justify-content: center; align-items: flex-start; background: #f8f9fa;">
                    <img src="<?php echo $storage->url("posts/".$post->getId()."/original.".$post->getImageType()); ?>"
                         class="img-fluid"
                         style="height: 100%; max-width: 100%; object-fit: contain;"
                         alt="<?php echo $post->getName() ?>">
                </div>
            </div>
        </div>

        <!-- Информация -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title h3"><?php echo $post->getName() ?></h1>
                    <p class="card-text text-muted">Автор: <a href="<?php echo "profile?id=".$post->getUser()->getId() ?>"><strong><?php echo $post->getUser()->getName() ?></strong></a></p>

                    <p class="card-text mt-3">
                        <?php echo $post->getDescription() ?>
                    </p>

                    <div class="tags mb-3">
                        <?php foreach ($tags as $tag): ?>
                            <span class="badge bg-secondary me-1"><?php echo $tag->getName()?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <?php if ($auth->check()): ?>
                        <button data-post-id="<?php echo $post->getId() ?>" class="btn btn-outline-danger like-btn">
                            <i class="bi bi-heart<?= $post->isLiked() ? '-fill' : '' ?>""></i> Нравится <span class="bg-main badge likes-count"><?php echo $post->getLikes() ?></span>
                        </button>
                        <?php endif; ?>
                        <button onclick="downloadImage('<?php echo $url;?>', '<?php echo $post->getImageType();?>')" class="btn btn-outline-secondary">
                            <i class="bi bi-save"></i> Сохранить
                        </button>
                        <?php if ($auth->check()): if ($auth->getUser()->getId()!=$post->getUser()->getId()): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary" data-bs-toggle="dropdown">
                                <i class="bi bi-flag"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" onclick="reportPost(<?= $post->getId() ?>, 'spam', '')">Спам</a></li>
                                <li><a class="dropdown-item" onclick="reportPost(<?= $post->getId() ?>, 'nudity', '')">Непристойный контент</a></li>
                                <li><a class="dropdown-item" onclick="reportPost(<?= $post->getId() ?>, 'violence', '')">Насилие</a></li>
                                <li><a class="dropdown-item" onclick="reportPost(<?= $post->getId() ?>, 'harassment', '')">Оскорбления</a></li>
                                <li><a class="dropdown-item" onclick="reportPost(<?= $post->getId() ?>, 'copyright', '')">Нарушение авторских прав</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" onclick="showCustomReport()">Другая причина</a></li>
                            </ul>
                        </div>
                        <?php endif; endif; ?>
                    </div>

                    <div class="mt-4">
                        <small class="text-muted">Опубликовано: <?php echo $post->getDate() ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Лента похожих изображений -->
    <div class="row masonry-grid" data-masonry='{"percentPosition": true}'>
        <!-- Контейнер с комментариями -->
        <div class="col-sm-6 col-lg-4 masonry-item">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">Комментарии</h6>
                </div>

                <!-- Поле ввода комментария -->
                <div class="card-body border-bottom">
                    <?php if($auth->check()): ?>
                    <div class="comment-input">
                        <textarea class="form-control mb-3" id="commentText" style="resize: none;" rows="2" placeholder="Напишите комментарий..."></textarea>
                        <button  class="btn btn-danger btn-sm" onclick="addComment(<?php echo $post->getId();?>, this)">
                            Отправить
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="comment-input">
                        <strong>Войдите, чтобы оставлять комментарии</strong>
                    </div>
                    <?php endif;?>
                </div>

                <!-- Список комментариев -->
                <div class="comments-list" style="max-height: 400px; overflow-y: auto;">
                    <?php foreach ($comments as $comment): ?>
                    <div class="comment-item p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-1">
                                    <a href="profile?id=<?php echo $comment->getUser()->getId();?>"><img src="<?php echo $storage->url("users/".$comment->getUser()->getId()."/original.".$comment->getUser()->getAvatarType()); ?>" alt="Avatar" class="rounded-circle me-2" width="24" height="24"></a>
                                    <a href="profile?id=<?php echo $comment->getUser()->getId();?>"><strong class="small"><?php echo $comment->getUser()->getName();?></strong></a>
                                    <small class="text-muted ms-2"><?php echo $comment->getDate()?></small>
                                </div>
                                <p class="mb-0 small"><?php echo $comment->getText()?></p>
                            </div>
                            <?php if ($auth->check()): if ($comment->getUser()->getId() == $auth->getUser()->getId() || $post->getUser()->getId() == $auth->getUser()->getId()): ?>
                            <button class="btn btn-link btn-sm text-danger p-0 ms-2"
                                    onclick="deleteComment(<?php echo $comment->getId();?>, this)"
                                    title="Удалить">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>


                </div>
            </div>
        </div>


        <?php foreach ($similarPosts as $similarPost): if ($post->getId()!=$similarPost->getId()): ?>
            <div class="col-sm-6 col-lg-4 masonry-item">
                <div class="post-wrapper position-relative">
                    <div class="card border-0 shadow-sm">
                <a href="<?php echo "post?id=".$similarPost->getId(); ?>">
                    <div class="card">
                        <img src="<?php echo $storage->url("posts/".$similarPost->getId()."/original.".$similarPost->getImageType()); ?>" class="w-100" class="card-img-top" alt="<?php echo $similarPost->getName(); ?>">
                    </div>
                </a>
                    </div></div>
            </div>
        <?php endif; endforeach; ?>
    </div>
</div>
    <!-- Модальное окно для кастомной жалобы -->
    <div class="modal fade" id="customReportModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Жалоба на публикацию</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <textarea class="form-control" id="reportDescription" placeholder="Опишите причину жалобы..." rows="3"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-danger" onclick="submitCustomReport(<?php echo $post->getId();?>)">Отправить</button>
                </div>
            </div>
        </div>
    </div>
<script>
    let masonry;

    function initMasonry() {
        if (masonry) {
            masonry.destroy();
        }

        masonry = new Masonry('.masonry-grid', {
            itemSelector: '.masonry-item',
            percentPosition: true
        });
    }




    async function downloadImage(url, extension) {
        const response = await fetch(url+"."+extension);
        const blob = await response.blob();
        const objectUrl = URL.createObjectURL(blob);

        const a = document.createElement('a');
        a.href = objectUrl;

        // имя файла = текущий timestamp
        a.download = Date.now() + '.' + extension;

        a.click();
        URL.revokeObjectURL(objectUrl);
    }



    function addComment(postId, button) {
        const commentText = document.getElementById('commentText').value.trim();

        if (!commentText) {
            alert('Введите текст комментария');
            return;
        }

        // Отправляем запрос
        const formData = new FormData();
        formData.append('id_post', postId);
        formData.append('text', commentText);
        formData.append('action', 'add');
        fetch('comment', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('commentText').value = '';
                    addCommentToDOM(data.comment);
                    //console.log(data.comment);
                    setTimeout(() => {
                        initMasonry();
                    }, 100);
                } else {
                    alert('Ошибка');
                    // Восстанавливаем кнопку
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка сети');
                button.disabled = false;
            });

    }


    function deleteComment(commentId, button) {
        if (!confirm('Удалить комментарий?')) return;
        button.disabled = true;

        // Отправляем запрос
        const formData = new FormData();
        formData.append('id', commentId);
        formData.append('action', 'delete');
        fetch('comment', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Удаляем комментарий из DOM
                    button.closest('.comment-item').remove();
                    setTimeout(() => {
                        initMasonry();
                    }, 100);
                } else {
                    alert('Ошибка');
                    // Восстанавливаем кнопку
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка сети');
                button.disabled = false;
            });
    }


    // Добавляем обработчик клика на кнопку лайка
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.like-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const heartIcon = this.querySelector('i');
                const likesCount = this.querySelector('.likes-count');
                const postId = this.dataset.postId;
                const isLiked = heartIcon.classList.contains('bi-heart-fill');

                // Блокируем кнопку
                this.disabled = true;

                const formData = new FormData();
                formData.append('id_post', postId);
                formData.append('action', isLiked ? 'unlike' : 'like');

                // Отправляем запрос
                fetch('like', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Меняем UI только после успешного запроса
                            if (isLiked) {
                                heartIcon.classList.remove('bi-heart-fill');
                                heartIcon.classList.add('bi-heart');
                                likesCount.textContent = parseInt(likesCount.textContent) - 1;
                            } else {
                                heartIcon.classList.remove('bi-heart');
                                heartIcon.classList.add('bi-heart-fill');
                                likesCount.textContent = parseInt(likesCount.textContent) + 1;
                            }

                        } else {
                            alert('Ошибка: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Ошибка сети');
                    })
                    .finally(() => {
                        // Восстанавливаем кнопку
                        this.disabled = false;
                    });
            });
        });
    });

    function addCommentToDOM(commentData) {
        const commentsList = document.querySelector('.comments-list');
        const newComment = document.createElement('div');
        newComment.className = 'comment-item p-3 border-bottom';
        newComment.innerHTML = `
        <div class="d-flex justify-content-between align-items-start">
            <div class="flex-grow-1">
                <div class="d-flex align-items-center mb-1">
                    <a href="profile?id=${commentData.id_user}"><img src="${commentData.avatar_user}" alt="Avatar" class="rounded-circle me-2" width="24" height="24"></a>
                    <a href="profile?id=${commentData.id_user}"><strong class="small">${commentData.name_user}</strong></a>
                    <small class="text-muted ms-2">${commentData.date}</small>
                </div>
                <p class="mb-0 small">${commentData.text}</p>
            </div>
                <button class="btn btn-link btn-sm text-danger p-0 ms-2"
                        onclick="deleteComment(${commentData.id}, this)"
                        title="Удалить">
                    <i class="bi bi-trash"></i>
                </button>
        </div>
    `;

        commentsList.insertBefore(newComment, commentsList.firstChild);
    }


    function reportPost(postId, reportType, description) {
        const formData = new FormData();
        formData.append('id_post', postId);
        formData.append('type_report', reportType);
        formData.append('description_report', description)

        // Отправляем запрос
        fetch('report', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Жалоба отправлена! Спасибо за бдительность.');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('customReportModal'));
                    if (modal) {
                        modal.hide();
                    }
                } else {
                    alert('Ошибка: ' + data.message);
                }
            });
    }

    function showCustomReport() {
        const modal = new bootstrap.Modal(document.getElementById('customReportModal'));
        modal.show();
    }


    function submitCustomReport(postId) {
        const description = document.getElementById('reportDescription').value.trim();

        if (!description) {
            alert('Пожалуйста, опишите причину жалобы');
            return;
        }

        reportPost(postId, 'other', description);
    }


    console.log('loaded');

</script>
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"></script>
<?php $view->component('end') ?>