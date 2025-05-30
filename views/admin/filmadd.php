<?php
/** @var $isSuccess */
$this->Title = "Add Film";

$films_dir = "images/film_posters/";
$default_poster = "../../images/film_posters/poster_placeholder.png";
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css" />

<a href="/admin/filmlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<form method="post" enctype="multipart/form-data" class="row-form">
    <div>
        <label for="poster-input" class="file-upload">
            <img id="poster-preview"
                 src="<?= $default_poster ?>"
                 alt="User Avatar"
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
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="<?=$this->controller->post->title?>">
        </div>
        <div class="form-element">
            <label for="releaseDate">Release Date</label>
            <input type="date" name="releaseDate" id="releaseDate" value="<?=$this->controller->post->releaseDate?>">
        </div>
        <div class="form-element">
            <label for="runtime">Runtime</label>
            <input type="number" min="1" name="runtime" id="runtime" value="<?=$this->controller->post->runtime?>">
        </div>
        <div class="form-element">
            <label for="plot">Plot</label>
            <textarea name="plot" id="plot"><?=$this->controller->post->plot?></textarea>
        </div>
        <input type="submit" value="Add" class="button">
        <?php if (!empty($error_messages)): ?>
            <div class="errors"><?=$error_messages?></div>
        <?php endif ?>
        <?php if ($isSuccess): ?>
            <div class="success">Film was successfully created</div>
        <?php endif; ?>
    </div>
</form>

<script defer src="../../js/admin/filmadd.js"></script>