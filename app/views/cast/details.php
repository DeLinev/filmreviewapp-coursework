<?php
/** @var $person */
/** @var $films */
/** @var $get */
/** @var $roles */
$this->Title = $person['FullName'];

$films_dir = "/images/film_posters/";
$person_dir = "/images/person_posters/";
$picture_path = $person_dir . $person["ProfilePicture"];
$picture_file_path = $_SERVER['DOCUMENT_ROOT'] . $picture_path;
?>

<link rel="stylesheet" href="..\..\css\films.css" />
<link rel="stylesheet" href="..\..\css\cast.css" />

<div class="person">
    <?php if ($person["ProfilePicture"] != null && file_exists($picture_file_path)): ?>
        <img
            src="<?= $picture_path ?>"
            class="profile-picture"
            alt="profile picture"
        />
    <?php else: ?>
        <div class='profile-placeholder no-image'></div>
    <?php endif; ?>
    <div class="person-content">
        <div class="name"><?= $person['FullName'] ?></div>
        <div class="biography"><i class="fa-solid fa-align-left"></i> <?= $person['Biography'] ?></div>
        <?php if ($person['BirthDate']): ?>
            <div class="date"><i class="fa-solid fa-calendar-days"></i> Born <?= $person['BirthDate'] ?></div>
        <?php endif; ?>
        <?php if ($person['DeathDate']): ?>
            <div class="date"><i class="fa-solid fa-calendar-days"></i> Died <?= $person['DeathDate'] ?></div>
        <?php endif; ?>
    </div>
</div>

<h3>FILMS</h3>
<div class="row">
    <div class="dropdown">
        <button class="dropbtn"><?= key_exists('role', $get) ? $get['role'] : "Role" ?> <i class='fa-solid fa-caret-down'></i></button>
        <div class="dropdown-content">
            <?php foreach ($roles as $role): ?>
                <a href="/cast/details?id=<?=$person['PersonID']?>&role=<?=$role['RoleName']?>"><?= $role['RoleName'] ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div class="films-container">
    <?php foreach ($films as $film): ?>
        <?php
        $poster_path = $films_dir . $film["Poster"];
        $poster_file_path = $_SERVER['DOCUMENT_ROOT'] . $poster_path;
        $id = $film["FilmID"];
        ?>

        <?php if ($film["Poster"] != null && file_exists($poster_file_path)): ?>
            <a href='/films/details?id=<?= $id ?>'>
                <div
                    class='poster'
                    style='background-image: url("<?= $poster_path ?>")'
                >
                </div>
            </a>
        <?php else: ?>
            <a href='/films/details/<?= $id ?>'>
                <div class='poster no-image'></div>
            </a>;
        <?php endif; ?>
    <?php endforeach; ?>
    <?php if (empty($films)): ?>
        <div class="films-info">No movies for the specified filter</div>
    <?php endif; ?>
</div>