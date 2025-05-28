<?php
/** @var $films */
/** @var $genres */
/** @var $get */
$this->Title = "Watchlist";

$films_dir = "/images/film_posters/";
$base_year = 1900;
?>

<link rel="stylesheet" href="..\..\css\films.css" />

<div class="container">
    <h1 class="h1">Your Watchlist</h1>
    <div class="sort-options">
        <form method="get">
            <?php if (key_exists('year', $get)): ?>
                <input type="number" name="year" value="<?= $get['year'] ?>" hidden="hidden"/>
            <?php endif; ?>

            <?php if (key_exists('genre', $get)): ?>
                <input type="text" name="genre" value="<?= $get['genre'] ?>" hidden="hidden"/>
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
                        $url = build_url("year", $i, $get);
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
                        $url = build_url("genre", $genre['GenreName'], $get);
                        echo "<a href=\"$url\">" . $genre['GenreName'] . "</a>";
                    }
                    ?>
                </div>
            </div>

            <a href="/lists/watchlist" class="cancel-filter-btn" title="Clear Filter"><i class="fa-solid fa-circle-xmark"></i></a>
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
                echo "<a href='/films/details/$id'><div class='poster no-image'></div></a>";
            }
        }
        ?>
        <?php if (empty($films)): ?>
            <div class="films-info">There are no movies for the specified filter, or there are no movies in your watchlist.</div>
        <?php endif; ?>
    </div>
</div>


<?php
function build_url($name, $value, $options): string
{
    $base_url = "/lists/watchlist";
    $options[$name] = $value;

    return $base_url . "?" . http_build_query($options);
}
?>
