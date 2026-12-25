<?php
/** @var $film */
/** @var $crew */
/** @var $genres */

$this->Title = $film['Title'];
$films_dir = "/images/film_posters/";
$users_dir = "/images/user_avatars/";
$release_year = (new DateTime($film['ReleaseDate']))->format('Y');

$directors = [];
foreach ($crew as $crew_mem) {
    if ($crew_mem['RoleName'] == 'Director')
        $directors[] = $crew_mem;
}

$crew_roles = [];
foreach ($crew as $crew_mem) {
    if (!in_array($crew_mem['RoleName'], $crew_roles) && $crew_mem['RoleName'] != 'Actor') {
        $crew_roles[] = $crew_mem['RoleName'];
    }
}
?>

<link rel="stylesheet" href="..\..\css\film.css">
<div class="grid">
    <div class="poster-container">
        <?php
        $poster_path = $films_dir . $film["Poster"];
        $poster_file_path = $_SERVER['DOCUMENT_ROOT'] . $poster_path;
        $alt = $film["Title"] . "poster";
        if ($film["Poster"] != null && file_exists($poster_file_path)) {
            echo "<img class='poster' src=\"$poster_path\" alt=\"$alt\">";
        } else {
            echo "<div class='poster no-image'></div>";
        }
        ?>
    </div>
    <div class="film-info">
        <div>
            <span class="title"><?= $film['Title'] ?></span>
            <span class="white"><?= $release_year ?></span>
            <span>Directed by</span>
            <?php
            $totalDirectors = count($directors);
            foreach ($directors as $index => $director) {
                echo "<a href='/cast/details?id=" . $director['PersonID'] . "' class='white link'>" . $director['FullName'] . "</a>";
                if ($index < $totalDirectors - 1) {
                    echo "<span>, </span>";
                }
            }
            ?>
        </div>
        <div class="plot"><?= $film['Plot'] ?></div>
        <div>Runtime: <span class="white"><?= $film['Runtime'] ?> mins</span></div>
        <div class="crew">
            <div class="row">
                <button class="tab-title active-tab-title">Cast</button>
                <button class="tab-title">Crew</button>
                <button class="tab-title">Genres</button>
            </div>

            <div class="tab active-tab">
                <div class="row">
                    <?php foreach ($crew as $crew_mem)
                        if ($crew_mem['RoleName'] == 'Actor')
                            echo "<a href='/cast/details?id=" . $crew_mem['PersonID'] . "' class='crew-mem'>" . $crew_mem['FullName'] . "</a>"
                    ?>
                </div>
            </div>
            <div class="tab">
                <table class="crew-table">
                    <?php
                        foreach ($crew_roles as $role) {
                            echo "<tr><td>$role</td>";
                            echo "<td class='row'>";
                            foreach ($crew as $crew_mem) {
                                if ($crew_mem['RoleName'] == $role) {
                                    echo "<a href='/cast/details?id=" . $crew_mem['PersonID'] . "' class='crew-mem'>" . $crew_mem['FullName'] . "</a>";
                                }
                            }
                            echo "</td>";
                        }
                    ?>
                </table>
            </div>
            <div class="tab">
                <div class="row">
                    <?php foreach ($genres as $genre)
                        echo "<a href='/films/index?genre=" . $genre['GenreName'] . "' class='crew-mem'>" . $genre['GenreName'] . "</a>"
                    ?>
                </div>
            </div>
        </div>
        <div class="reviews-section">
            <div id="user-review"></div>
            <h3>REVIEWS</h3>
            <div class="reviews"></div>
        </div>
    </div>
    <div class="rating-container">
        <div class="user-rating">
            <button id="review-btn" class="action-btn"><i class="fa-solid fa-pen"></i> <span
                        id="review-btn-content">Write a review...<span></button>
            <button id="add-watchlist-btn" class="action-btn"><i class="fa-solid fa-clock"></i> <span
                        id="add-watchlist-content">Add To Watchlist<span></button>
        </div>
        <div class="others-rating">
            <div class="title-secondary">Average Rating</div>
            <div class="film-rating"><?= $film['AverageRating'] ?? '—' ?></div>
        </div>
    </div>
</div>

<div class="modal-overlay">
    <div class="modal-content">
        <span class="close-btn" id="closeModalBtn">&times;</span>
        <div class="title-secondary">Your Review</div>
        <form id="review-form">
            <div class="stars">
                <i class="fa-solid fa-star" data-value="1"></i>
                <i class="fa-solid fa-star" data-value="2"></i>
                <i class="fa-solid fa-star" data-value="3"></i>
                <i class="fa-solid fa-star" data-value="4"></i>
                <i class="fa-solid fa-star" data-value="5"></i>
                <i class="fa-solid fa-star" data-value="6"></i>
                <i class="fa-solid fa-star" data-value="7"></i>
                <i class="fa-solid fa-star" data-value="8"></i>
                <i class="fa-solid fa-star" data-value="9"></i>
                <i class="fa-solid fa-star" data-value="10"></i>
            </div>

            <textarea class="review-text"></textarea>
            <button>Write a Review</button>
            <div class="review-error"></div>
        </form>
    </div>
</div>

<script type="module" src="../../js/films/details.js"></script>
