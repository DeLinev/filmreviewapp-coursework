<?php
$this->Title = 'Edit Person';
/** @var $person */

$people_dir = "images/person_posters/";
$poster_path = "../../images/film_posters/poster_placeholder.png";
if (!empty($person['ProfilePicture']) && file_exists($people_dir . $person['ProfilePicture'])) {
    $poster_path = "../../" . $people_dir . $person['ProfilePicture'];
}

?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css" />

<a href="/admin/personlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<form method="post" enctype="multipart/form-data" class="row-form">
    <div>
        <label for="poster-input" class="file-upload">
            <img id="poster-preview"
                 src="<?= $poster_path ?>"
                 alt="Person Poster"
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
            <label for="fullname">Fullname</label>
            <input type="text" name="fullname" id="fullname" value="<?=$person['FullName']?>" required>
        </div>
        <div class="form-element">
            <label for="biography">Biography</label>
            <textarea name="biography" id="biography"><?=$person['Biography']?></textarea>
        </div>
        <div class="form-element">
            <label for="birthdate">Birth Date</label>
            <input type="date" name="birthdate" id="birthdate" value="<?=$person['BirthDate']?>">
        </div>
        <div class="form-element">
            <label for="deathdate">Death Date</label>
            <input type="date" name="deathdate" id="deathdate" value="<?=$person['DeathDate']?>">
        </div>
        <input type="submit" value="Update" class="button">
        <div class="errors"></div>
        <div class="success"></div>
    </div>
</form>

<script defer src="../../js/admin/posterHandle.js"></script>
<script defer src="../../js/admin/personupdate.js"></script>
