<?php
/**
 * @var \App\Kernel\View\ViewInterface $view
 * @var \App\Kernel\Storage\StorageInterface $storage
 * @var array<\App\Models\Post> $posts
 * @var string $search
 * @var string $sort
 * @var string $page
 */

?>

<?php $view->component('head') ?>
<?php $view->component('header', ['search'=>$search, 'page' => $page]) ?>

<!-- Основной контент -->
<div class="container mt-4">
    <!-- Панель сортировки -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h2 class="mb-3 mb-md-0">
                    <?php if (isset($search) && $search !== ''): ?>
                        Результаты поиска: "<?php echo htmlspecialchars($search); ?>"
                        <small class="text-muted d-block d-md-inline ms-md-2">
                            <?php
                            $count = count($posts);
                            if ($count % 10 == 1 && $count % 100 != 11) {
                                echo $count . ' результат';
                            } elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 10 || $count % 100 >= 20)) {
                                echo $count . ' результата';
                            } else {
                                echo $count . ' результатов';
                            }
                            ?>
                        </small>
                    <?php else: ?>
                        <?php echo isset($category) ? $category : 'Все изображения'; ?>
                    <?php endif; ?>
                </h2>

                <?php
                $currentSort = $sort ?? (isset($search) && $search !== '' ? 'relevant' : 'new');

                // Определяем доступные варианты сортировки
                if (isset($search) && $search !== ''):
                    // При поиске доступны все варианты
                    $sortOptions = [
                        'relevant' => ['name' => 'Релевантность', 'icon' => 'bi-star'],
                        'new' => ['name' => 'Новые', 'icon' => 'bi-sort-down'],
                        'popular' => ['name' => 'Популярные', 'icon' => 'bi-fire'],
                        'old' => ['name' => 'Старые', 'icon' => 'bi-sort-up-alt']
                    ];
                else:
                    // Без поиска - релевантность недоступна
                    $sortOptions = [
                        'new' => ['name' => 'Новые', 'icon' => 'bi-sort-down'],
                        'popular' => ['name' => 'Популярные', 'icon' => 'bi-fire'],
                        'old' => ['name' => 'Старые', 'icon' => 'bi-sort-up-alt']
                    ];
                endif;
                ?>

                <div class="btn-group" role="group">
                    <?php foreach ($sortOptions as $key => $option):
                        $isActive = $currentSort === $key;
                        $urlParams = $_GET;
                        $urlParams['sort'] = $key;
                        // Не удаляем параметр search при смене сортировки
                        $url = '/home?' . http_build_query($urlParams);
                        ?>
                        <a href="<?php echo $url; ?>"
                           class="btn btn-outline-dark <?php echo $isActive ? 'active' : ''; ?>"
                           title="<?php echo $option['name']; ?>">
                            <i class="bi <?php echo $option['icon']; ?>"></i>
                            <span class="d-none d-md-inline"><?php echo $option['name']; ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (isset($search) && $search !== ''): ?>
                <div class="mt-3">
                    <a href="/home?sort=<?php echo (isset($sort) && $sort!='relevant') ? $sort : 'new'; ?>"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Очистить поиск
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row masonry-grid" data-masonry='{"percentPosition": true}'>
        <!-- карточка -->
        <?php foreach ($posts as $post): ?>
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
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js"></script>
<?php $view->component('end') ?>
