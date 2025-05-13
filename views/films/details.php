<?php
/** @var $film */
/** @var $crew */
/** @var $genres */
$this->Title = $film['Title'];
$films_dir = "/images/film_posters/";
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
    <div>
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
            <?php foreach ($directors as $director) {
                echo "<a href='/cast/details?id=" . $director['PersonID'] . "' class='white link'>" . $director['FullName'] . "</a>";
            }
            ?>
        </div>
        <div class="plot"><?= $film['Plot'] ?></div>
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
                            foreach ($crew as $crew_mem) {
                                if ($crew_mem['RoleName'] == $role) {
                                    echo "<td><a href='/cast/details?id=" . $crew_mem['PersonID'] . "' class='crew-mem'>" . $crew_mem['FullName'] . "</a></td>";
                                }
                            }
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
    </div>
    <div class="rating-container">
        <div class="user-rating">

        </div>
        <div class="others-rating">

        </div>
    </div>
</div>

<script defer>
    let titles = document.querySelectorAll('.tab-title');
    console.log(titles);
    let tabs = document.querySelectorAll('.tab');
    let activeTab = 0;

    for (let i = 0; i < titles.length; i++) {
        titles[i].addEventListener('click', (e) => {
            console.log(titles[i]);
            titles[activeTab].classList.remove('active-tab-title');
            tabs[activeTab].classList.remove('active-tab');
            titles[i].classList.add('active-tab-title');
            tabs[i].classList.add('active-tab')
            activeTab = i;
            console.log(activeTab);
        })
    }
</script>