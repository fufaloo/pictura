<?php
/**
 * @var \App\Kernel\View\ViewInterface $view
 */
?>

<?php $view->component('head') ?>
<?php $view->component('admin_header') ?>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Модерация жалоб</h2>
                </div>


                <!-- Фильтры -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-0">Фильтры:</h6>
                                <div class="btn-group mt-2">
                                    <button class="btn btn-outline-danger btn-sm active" data-filter="pending">Ожидают</button>
                                    <button class="btn btn-outline-success btn-sm" data-filter="resolved">Решено</button>
                                    <button class="btn btn-outline-secondary btn-sm" data-filter="rejected">Отклонено</button>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Поиск по ID поста или пользователя..." id="searchReports">
                                    <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Список жалоб -->
                <div id="reportsList">
                    <!-- Карточки будут загружаться через AJAX -->
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для подтверждения действий -->
    <div class="modal fade" id="actionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalTitle">Подтверждение действия</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="actionModalBody">
                    Вы уверены, что хотите выполнить это действие?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-danger" id="confirmAction">Подтвердить</button>
                </div>
            </div>
        </div>
    </div>

    <script>

        let currentFilter = 'pending';
        let currentPostId = null;
        let currentAction = null;

        // Инициализация страницы
        document.addEventListener('DOMContentLoaded', function() {
            loadReports(currentFilter);
            setupEventListeners();
        });

        // Настройка обработчиков событий
        function setupEventListeners() {
            // Фильтры
            document.querySelectorAll('[data-filter]').forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');
                    switchFilter(filter);
                });
            });


            // Модальное окно
            document.getElementById('confirmAction').addEventListener('click', executeAction);
        }

        // Переключение фильтра
        function switchFilter(filter) {
            currentFilter = filter;

            // Обновление активной кнопки
            document.querySelectorAll('[data-filter]').forEach(button => {
                button.classList.remove('active');
            });
            document.querySelector(`[data-filter="${filter}"]`).classList.add('active');
            console.log(filter);
            // Загрузка данных
            loadReports(filter);
        }


        // Отображение карточек жалоб
        function displayReports(reports) {
            const container = document.getElementById('reportsList');

            if (reports.length === 0) {
                container.innerHTML = `
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <h4 class="text-muted mt-3">Нет жалоб с этим статусом</h4>
            </div>
        `;
                return;
            }

            container.innerHTML = reports.map(report => createReportCard(report)).join('');
        }


        // Создание карточки жалобы
        function createReportCard(report) {
            const statusBadge = getStatusBadge(report.status_report);
            const resolutionInfo = report.action_taken ? `<div class="mt-2"><strong>Решение:</strong> ${report.action_taken}</div>` : '';

            return `
        <div class="card mb-4 report-card" data-post-id="${report.id_post}" data-status="${report.status_report}">
            <div class="card-body">
                <div class="row">

            <div class="col-md-3">
            <a href="/post?id=${report.id_post}">
            <img src="${report.image_post}" class="img-fluid rounded" alt="${report.name_post}" style="max-height: 200px; object-fit: cover;">
            </a></div>


            <div class="col-md-5">
            <h5 class="card-title">${report.name_post}</h5>
            <p class="card-text">${report.description_post}</p>
            <a href="/profile?id=${report.id_author}"><strong class="text-muted small">
            Автор: ${report.name_author}
            </strong></a>
            ${resolutionInfo}
            </div>


            <div class="col-md-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
            ${statusBadge}
            <span class="badge bg-danger">
            <i class="bi bi-flag-fill"></i> ${report.count_report} жалоб
            </span>
            </div>

            <div class="mb-3">
            <strong>Основная жалоба:</strong>
            <div class="text-danger">${report.complaint}</div>
            </div>

            ${report.status_report === 'pending' ? `
                        <div class="action-section">
                            <label class="form-label"><strong>Действие:</strong></label>
                            <select class="form-select action-select" data-post-id="${report.id_post}">
                                <option value="">Выберите действие...</option>
                                <option value="delete">Удалить пост</option>
                                <option value="reject">Отклонить жалобы</option>
                            </select>
                            <button class="btn btn-danger mt-2 w-100 apply-action" data-post-id="${report.id_post}">
                                Применить
                            </button>
                        </div>
                        ` : ''}
            </div>
            </div>
            </div>
            </div>
            `;


        }

        // Получение бейджа статуса
        function getStatusBadge(status) {
            const badges = {
                pending: '<span class="badge bg-danger"><i class="bi bi-clock"></i> Ожидает</span>',
                resolved: '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Решено</span>',
                rejected: '<span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Отклонено</span>'
            };
            return badges[status] || '';
        }



        // Обработка действий модерации
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('apply-action')) {
                const postId = e.target.getAttribute('data-post-id');
                const select = document.querySelector(`.action-select[data-post-id="${postId}"]`);
                const action = select.value;

                if (!action) {
                    alert('Пожалуйста, выберите действие');
                    return;
                }

                showActionModal(postId, action);
            }
        });

        // Показать модальное окно подтверждения
        function showActionModal(postId, action) {
            currentPostId = postId;
            currentAction = action;

            const modal = new bootstrap.Modal(document.getElementById('actionModal'));
            const actions = {
                delete: {
                    title: 'Удаление поста',
                    message: 'Вы уверены, что хотите удалить этот пост? Это действие нельзя отменить.'
                },
                reject: {
                    title: 'Отклонение жалоб',
                    message: 'Вы уверены, что хотите отклонить все жалобы на этот пост?'
                }
            };

            const actionInfo = actions[action];
            document.getElementById('actionModalTitle').textContent = actionInfo.title;
            document.getElementById('actionModalBody').textContent = actionInfo.message;

            modal.show();
        }

        // Выполнение действия
        function executeAction() {
            if (!currentPostId || !currentAction) return;

            // В реальном приложении здесь будет AJAX запрос
            console.log(`Выполнение действия: ${currentAction} для поста ${currentPostId}`);

            const formData = new FormData();
            formData.append('id_post', currentPostId);
            formData.append('action', currentAction);

            // Отправляем запрос
            fetch('/admin/reports/action', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Действие "${currentAction}" успешно выполнено для поста ${currentPostId}`);
                        bootstrap.Modal.getInstance(document.getElementById('actionModal')).hide();
                        loadReports(currentFilter);
                    } else {
                        alert('Ошибка: ' + data.message);
                    }
                });



        }

        // Симуляция AJAX загрузки (для демонстрации)
        function loadReports(filter) {

            // Отправляем запрос
            fetch(`/admin/reports/get?status=${filter}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayReports(data.reports);
                    } else {
                        displayReports([]);
                    }
                });
        }

        console.log('loaded');
</script>

    <style>
        .card-stat {
            transition: transform 0.2s;
        }

        .card-stat:hover {
            transform: translateY(-2px);
        }

        .report-card {
            transition: box-shadow 0.2s;
        }

        .report-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .action-section {
            border-top: 1px solid #dee2e6;
            padding-top: 1rem;
        }
    </style>

<?php $view->component('end') ?>