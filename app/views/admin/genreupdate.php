<?php
$this->Title = 'Edit Genre';
/** @var $genre */
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css" />

<a href="/admin/genreList" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<form method="post" enctype="multipart/form-data">
    <div class="form-element">
        <label for="genrename">Genre Name</label>
        <input type="text" name="genrename" id="genrename" value="<?= $genre['GenreName'] ?>" required>
    </div>
    <input type="submit" value="Update" class="button">
    <div class="errors"></div>
    <div class="success"></div>
</form>

<script defer src="../../js/admin/genreupdate.js"></script>
