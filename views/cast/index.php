<?php
/** @var $people */
/** @var $get */
/** @var array $pagination */
$this->Title = "Cast";

$person_dir = "/images/person_posters/";

?>

<link rel="stylesheet" href="..\..\css\films.css" />
<link rel="stylesheet" href="..\..\css\cast.css" />

<div class="container">
    <h1 class="h1">Cast and Crew</h1>
    <form class="search-from">
        <input type="text" name="name" value="<?= key_exists('name', $get) ? $get['name'] : "" ?>" />
        <button class="submit">Search</button>
        <a href="/cast" class="cancel-filter-btn" title="Clear Filter"><i class="fa-solid fa-circle-xmark"></i></a>
    </form>

    <div class="films-container">
        <?php
        foreach ($people as $person) {
            $picture_path = $person_dir . $person["ProfilePicture"];
            $picture_file_path = $_SERVER['DOCUMENT_ROOT'] . $picture_path;
            $id = $person["PersonID"];

            echo "<div class='grid-element'>";
            if ($person["ProfilePicture"] != null && file_exists($picture_file_path)) {
                echo "
                    <a href='/cast/details?id=$id'>
                        <div 
                            class='poster' 
                            style='background-image: url(\"" . "$picture_path" . "\")'
                        >
                        </div>
                    </a>";
            }
            else {
                echo "<a href='/cast/details?id=$id'><div class='poster no-image'></div></a>";
            }
            echo "<span class='grid-element-caption'>" . $person['FullName'] . "</span>";
            echo "</div>";
        }
        ?>
        <?php if (empty($people)): ?>
            <div class="films-info">No people for the specified filter</div>
        <?php endif; ?>
    </div>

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
</div>

<?php
    function build_url($name, $value, $options, $resetPage = false): string
    {
        $base_url = "/cast/index";
        $options[$name] = $value;

        if ($resetPage && $name !== 'page') {
            $options['page'] = 1;
        }

        return $base_url . "?" . http_build_query($options);
    }
?>