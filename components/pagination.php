<?php
$get = array_filter($this->controller->get->getAll(),
    fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
?>

<?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
    <div class="pagination">
        <div class="pagination-info">
            Page <?= $pagination['current_page'] ?> of <?= $pagination['total_pages'] ?>
        </div>

        <div class="pagination-controls">
            <a href="<?= build_url('page', 1, $get) ?>"
               class="pagination-btn <?= !$pagination['has_prev'] ? 'disabled' : '' ?>" title="First Page">
                <i class="fa-solid fa-angles-left"></i>
            </a>
            <a href="<?= build_url('page', $pagination['prev_page'], $get) ?>"
               class="pagination-btn <?= !$pagination['has_prev'] ? 'disabled' : '' ?>" title="Previous Page">
                <i class="fa-solid fa-angle-left"></i>
            </a>

            <?php
            $start_page = max(1, $pagination['current_page'] - 2);
            $end_page = min($pagination['total_pages'], $pagination['current_page'] + 2);

            if ($end_page - $start_page < 4) {
                if ($start_page == 1) {
                    $end_page = min($pagination['total_pages'], $start_page + 4);
                } else {
                    $start_page = max(1, $end_page - 4);
                }
            }

            for ($i = $start_page; $i <= $end_page; $i++): ?>
                <?php if ($i == $pagination['current_page']): ?>
                    <span class="pagination-btn current"><?= $i ?></span>
                <?php else: ?>
                    <a href="<?= build_url('page', $i, $get) ?>" class="pagination-btn"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <a href="<?= build_url('page', $pagination['next_page'], $get) ?>"
               class="pagination-btn <?= !$pagination['next_page'] ? 'disabled' : '' ?>" title="Next Page">
                <i class="fa-solid fa-angle-right"></i>
            </a>
            <a href="<?= build_url('page', $pagination['total_pages'], $get) ?>"
               class="pagination-btn <?= !$pagination['next_page'] ? 'disabled' : '' ?>" title="Last Page">
                <i class="fa-solid fa-angles-right"></i>
            </a>
        </div>
    </div>
<?php endif; ?>