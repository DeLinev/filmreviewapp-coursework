<?php
/** @var array $films */
/** @var array $genres */
/** @var array $pagination */
$this->Title = "Films";

$params = array_filter($this->controller->get->getAll(),
    fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
$sortOptions = ['Rating', 'TotalRatings', 'ReleaseDesc', 'ReleaseAsc'];
$films_dir = "/images/film_posters/";
$base_year = 1900;
?>
<link rel="stylesheet" href="..\..\css\films.css" />
<div class="container">
    <h1 class="h1">Films</h1>
    <div class="sort-options">
        <form method="get">
            <?php if (!is_null($this->controller->get->year)): ?>
                <input type="number" name="year" value="<?= $this->controller->get->year ?>" hidden="hidden"/>
            <?php endif; ?>

            <?php if (!is_null($this->controller->get->genre)): ?>
                <input type="text" name="genre" value="<?= $this->controller->get->genre ?>" hidden="hidden"/>
            <?php endif; ?>

            <?php if (!is_null($this->controller->get->sortBy)): ?>
                <input type="text" name="sortBy" value="<?= $this->controller->get->sortBy ?>" hidden="hidden"/>
            <?php endif; ?>

            <input type="text" name="title" value="<?= $this->controller->get->title ?? "" ?>" />
            <button class="submit">Search</button>
        </form>

        <div class="row">
            <div class="dropdown">
                <button class="dropbtn"><?= !is_null($this->controller->get->year) ? $this->controller->get->year . "s" : "Year" ?> <i class='fa-solid fa-caret-down'></i></button>
                <div class="dropdown-content">
                    <?php
                    for ($i = 2020; $i >= $base_year; $i -= 10) {
                        $url = build_url("year", $i, $params, true);
                        echo "<a href=\"$url\">$i"."s</a>";
                    }
                    ?>
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn"><?= $this->controller->get->genre ?? "Genre" ?> <i class='fa-solid fa-caret-down'></i></button>
                <div class="dropdown-content">
                    <?php
                    foreach ($genres as $genre) {
                        $url = build_url("genre", $genre['GenreName'], $params, true);
                        echo "<a href=\"$url\">" . $genre['GenreName'] . "</a>";
                    }
                    ?>
                </div>
            </div>

            <div class="dropdown">
                <button class="dropbtn"><?= $this->controller->get->sortBy ?? "Sort By" ?> <i class='fa-solid fa-caret-down'></i></button>
                <div class="dropdown-content">
                    <?php
                    foreach ($sortOptions as $sortOption) {
                        $url = build_url("sortBy", $sortOption, $params, true);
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

    <?php include dirname(__DIR__, 2) . '/components/pagination.php'; ?>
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
