<?php
/**
 * @var \App\Kernel\View\ViewInterface $view
 * @var string $page
 */
?>

<?php $view->component('head') ?>
<?php $view->component('header', ['page' => $page]) ?>

    <!-- Основной контент -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Добавить новое изображение</h4>
                    </div>
                    <div class="card-body">
                        <form id="uploadForm" method="POST" action="upload" enctype="multipart/form-data">
                            <!-- Hidden inputs для тегов -->
                            <div id="hiddenTagsContainer"></div>

                            <!-- Превью изображения -->
                            <div class="mb-4 text-center">
                                <div class="image-upload-preview mb-3" id="imagePreview"
                                     style="max-height: 300px; display: flex; justify-content: center; align-items: center; background: var(--bg-lighter); border-radius: var(--border-radius-sm); overflow: hidden;">
                                    <div class="text-muted py-5">
                                        <i class="bi bi-image display-4 d-block mb-2"></i>
                                        <span>Превью изображения</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Файл изображения *</label>
                                <input type="file" accept="image/*" class="form-control" id="image" name="image" required onchange="previewImage()">
                                <div class="form-text">Поддерживаемые форматы: JPG, PNG, GIF, WEBP</div>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Название изображения *</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Введите название" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Описание</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Добавьте описание изображения"></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="tagsInput" class="form-label">Теги</label>
                                <input type="text" class="form-control" id="tagsInput" placeholder="Вводите теги через запятую или пробел">
                                <div class="form-text">Нажмите запятую или пробел чтобы добавить тег. Нажмите на тег чтобы удалить.</div>
                                <div id="tagsContainer" class="mt-2"></div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger py-3">
                                    <i class="bi bi-upload me-2"></i>
                                    Опубликовать изображение
                                </button>
                                <a href="home" class="btn btn-outline-secondary">
                                    Отмена
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-4">

    </div>
    <script>
        function previewImage() {
            const fileInput = document.getElementById('image');
            const preview = document.getElementById('imagePreview');

            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="img-fluid" style="max-height: 300px; width: auto;">';
                }

                reader.readAsDataURL(fileInput.files[0]);
            }
        }

        function initTagsInput() {
            const tagsInput = document.getElementById('tagsInput');
            const tagsContainer = document.getElementById('tagsContainer');

            tagsInput.addEventListener('keydown', function(e) {
                if (e.key === ',' || e.key === ' ') {
                    e.preventDefault();
                    const tag = this.value.trim();
                    if (tag) {
                        const span = document.createElement('span');
                        span.className = 'badge bg-secondary me-1 mb-1';
                        span.style.cursor = 'pointer';
                        span.innerHTML = tag + ' <span style="cursor:pointer">×</span>';
                        tagsContainer.appendChild(span);
                        this.value = '';

                        span.onclick = function() {
                            span.remove();
                        };
                    }
                }
            });
        }

        function getTagsArray() {
            const tagsContainer = document.getElementById('tagsContainer');
            if (!tagsContainer) return [];

            const tagSpans = tagsContainer.querySelectorAll('.badge');
            return Array.from(tagSpans).map(span => {
                return span.childNodes[0].textContent.trim();
            }).filter(tag => tag !== '');
        }

        function prepareTagsForSubmit() {
            const tags = getTagsArray();
            const container = document.getElementById('hiddenTagsContainer');
            container.innerHTML = '';

            tags.forEach(tag => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'tags[]';
                input.value = tag;
                container.appendChild(input);
            });
        }

        // Обработчик отправки формы
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            prepareTagsForSubmit();
        });

        document.addEventListener('DOMContentLoaded', function() {
            initTagsInput();
            previewImage();
        });
    </script>
<?php $view->component('end') ?>