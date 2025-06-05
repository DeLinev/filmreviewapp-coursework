<?php
/** @var array $films */
/** @var array $genres */
/** @var array $get */
$sortOptions = ['Rating', 'TotalRatings', 'ReleaseDesc', 'ReleaseAsc'];

$this->Title = "Films";
$films_dir = "/images/film_posters/";
$base_year = 1900;
?>
<link rel="stylesheet" href="..\..\css\films.css" />
<div class="container">
    <h1 class="h1">Films</h1>
    <div class="sort-options">
        <form method="get">
            <?php if (key_exists('year', $get)): ?>
                <input type="number" name="year" value="<?= $get['year'] ?>" hidden="hidden"/>
            <?php endif; ?>

            <?php if (key_exists('genre', $get)): ?>
                <input type="text" name="genre" value="<?= $get['genre'] ?>" hidden="hidden"/>
            <?php endif; ?>

            <?php if (key_exists('sortBy', $get)): ?>
                <input type="text" name="sortBy" value="<?= $get['sortBy'] ?>" hidden="hidden"/>
            <?php endif; ?>

            <?php if (key_exists('page', $get)): ?>
                <input type="number" name="page" value="<?= $get['page'] ?>" hidden="hidden"/>
            <?php endif; ?>

            <input type="text" name="title" value="<?= key_exists('title', $get) ? $get['title'] : "" ?>" />
            <button class="submit">Search</button>
        </form>

        <div class="row">
            <div class="dropdown">
                <button class="dropbtn"><?= key_exists('year', $get) ? $get['year'] . "s" : "Year" ?> <i class='fa-solid fa-caret-down'></i></button>
                <div class="dropdown-content">
                    <?php
                    for ($i = 2020; $i >= $base_year; $i -= 10) {
                        $url = build_url("year", $i, $get, true);
                        echo "<a href=\"$url\">$i"."s</a>";
                    }
                    ?>
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn"><?= key_exists('genre', $get) ? $get["genre"] : "Genre" ?> <i class='fa-solid fa-caret-down'></i></button>
                <div class="dropdown-content">
                    <?php
                    foreach ($genres as $genre) {
                        $url = build_url("genre", $genre['GenreName'], $get, true);
                        echo "<a href=\"$url\">" . $genre['GenreName'] . "</a>";
                    }
                    ?>
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn"><?= key_exists('sortBy', $get) ? $get["sortBy"] : "Sort By" ?> <i class='fa-solid fa-caret-down'></i></button>
                <div class="dropdown-content">
                    <?php
                    foreach ($sortOptions as $sortOption) {
                        $url = build_url("sortBy", $sortOption, $get, true);
                        echo "<a href=\"$url\">" . $sortOption . "</a>";
                    }
                    ?>
                </div>
            </div>

            <a href="/films" class="cancel-filter-btn" title="Clear Filter"><i class="fa-solid fa-circle-xmark"></i></a>
        </div>
    </div>

    <div class="films-container">
        <?php
            foreach ($films as $film) {
                $poster_path = $films_dir . $film["Poster"];
                $poster_file_path = $_SERVER['DOCUMENT_ROOT'] . $poster_path;
                $id = $film["FilmID"];

                if ($film["Poster"] != null && file_exists($poster_file_path)) {
                    echo "
                    <a href='/films/details?id=$id'>
                        <div 
                            class='poster' 
                            style='background-image: url(\"" . "$poster_path" . "\")'
                        >
                        </div>
                    </a>";
                }
                else {
                    echo "<a href='/films/details?id=$id'><div class='poster no-image'></div></a>";
                }
            }
        ?>
        <?php if (empty($films)): ?>
            <div class="films-info">No movies for the specified filter</div>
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
        $base_url = "/films/index";
        $options[$name] = $value;

        if ($resetPage && $name !== 'page') {
            $options['page'] = 1;
        }

        return $base_url . "?" . http_build_query($options);
    }
?>