<?php
/** @var $film */
$this->Title = $film['Title'];
$films_dir = "/images/film_posters/";
$release_year = (new DateTime($film['ReleaseDate']))->format('Y');
?>

<link rel="stylesheet" href="..\..\css\film.css">
<div class="grid">
    <div>
        <?php
        $poster_path = $films_dir . $film["Poster"];
        $poster_file_path = $_SERVER['DOCUMENT_ROOT'] . $poster_path;
        $alt = $film["Title"] . "poster";
        if ($film["Poster"] != null && file_exists($poster_file_path)) {
            echo "<img class='poster' src=\"$poster_path\" alt=\"$alt\">";
        }
        else {
            echo "<div class='poster no-image'></div>";
        }
        ?>
    </div>
    <div class="film-info">
        <div>
            <span class="title"><?= $film['Title'] ?></span>
            <span class="white"><?= $release_year ?></span>
            <span>Directed by</span>
        </div>
    </div>
    <div class="rating-container">
        <div class="user-rating">

        </div>
        <div class="others-rating">

        </div>
    </div>
</div>