<?php
$this->Title = 'Edit Film';
/** @var $film */

$films_dir = "images/film_posters/";
$poster_path = "../../images/film_posters/poster_placeholder.png";
if (!empty($film['Poster']) && file_exists($films_dir . $film['Poster'])) {
    $poster_path = "../../" . $films_dir . $film['Poster'];
}

?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css" />

<a href="/admin/filmlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<form method="post" enctype="multipart/form-data" class="row-form">
    <div>
        <label for="poster-input" class="file-upload">
            <img id="poster-preview"
                 src="<?= $poster_path ?>"
                 alt="User Avatar"
                 class="poster-preview"
                 width="50"
            >
            <div class="poster-overlay">
                <span>Change</span>
            </div>
            <div class="delete-image">
                <i class="fa-solid fa-square-minus"></i>
            </div>
        </label>
        <div class="image-error" id="image-error"></div>
        <input type="file" name="poster" accept="image/*" id="poster-input">
    </div>
    <div class="column-container">
        <div class="form-element">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="<?= $film['Title'] ?>" required>
        </div>
        <div class="form-element">
            <label for="releaseDate">Release Date</label>
            <input type="date" name="releaseDate" id="releaseDate" value="<?= $film['ReleaseDate'] ?>" required>
        </div>
        <div class="form-element">
            <label for="runtime">Runtime</label>
            <input type="number" min="1" name="runtime" id="runtime" value="<?= $film['Runtime'] ?>" required>
        </div>
        <div class="form-element">
            <label for="plot">Plot</label>
            <textarea name="plot" id="plot" required><?= $film['Plot'] ?></textarea>
        </div>
        <input type="submit" value="Update" class="button">
        <div class="errors"></div>
        <div class="success"></div>
    </div>
</form>

<script defer src="../../js/admin/posterHandle.js"></script>
<script defer src="../../js/admin/filmupdate.js"></script>
