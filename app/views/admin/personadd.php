<?php
$this->Title = "Add Person";

$default_poster = "../../images/film_posters/poster_placeholder.png";
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css" />

<a href="/admin/personlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<form method="post" enctype="multipart/form-data" class="row-form">
    <div>
        <label for="poster-input" class="file-upload">
            <img id="poster-preview"
                 src="<?= $default_poster ?>"
                 alt="Person Poster"
                 class="poster-preview"
                 width="50"
            >
            <div class="poster-overlay">
                <span>Change</span>
            </div>
            <div class="delete-image" style="display: none">
                <i class="fa-solid fa-square-minus"></i>
            </div>
        </label>
        <div class="image-error" id="image-error"></div>
        <input type="file" name="poster" accept="image/*" id="poster-input">
    </div>
    <div class="column-container">
        <div class="form-element">
            <label for="fullname">Fullname</label>
            <input type="text" name="fullname" id="fullname" required>
        </div>
        <div class="form-element">
            <label for="biography">Biography</label>
            <textarea name="biography" id="biography"></textarea>
        </div>
        <div class="form-element">
            <label for="birthdate">Birth Date</label>
            <input type="date" name="birthdate" id="birthdate">
        </div>
        <div class="form-element">
            <label for="deathdate">Death Date</label>
            <input type="date" name="deathdate" id="deathdate">
        </div>
        <input type="submit" value="Add" class="button">
        <div class="errors"></div>
        <div class="success"></div>
    </div>
</form>

<script defer src="../../js/admin/posterHandle.js"></script>
<script defer src="../../js/admin/personadd.js"></script>
