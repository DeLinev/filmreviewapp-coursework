<?php
$this->Title = "Add Genre";
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css" />

<a href="/admin/genreList" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<form method="post" enctype="multipart/form-data">
    <div class="form-element">
        <label for="genrename">Genre Name</label>
        <input type="text" name="genrename" id="genrename" required>
    </div>
    <input type="submit" value="Add" class="button">
    <div class="errors"></div>
    <div class="success"></div>
</form>

<script defer src="../../js/admin/genreadd.js"></script>
