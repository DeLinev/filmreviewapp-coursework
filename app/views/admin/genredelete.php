<?php
/** @var $genre */
$this->Title = "Delete Genre";
?>

<link rel="stylesheet" href="..\..\css\admin.css">

<a href="/admin/genrelist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<h1 class="h1">Are you sure you want to delete this genre?</h1>
<div class="scroll pb-10">
    <table class="table table-striped table-hover align-left-table">
        <tr>
            <td>Id</td>
            <td><?= $genre['GenreID'] ?></td>
        </tr>
        <tr>
            <td>Genre Name</td>
            <td><?= $genre['GenreName'] ?></td>
        </tr>
    </table>
</div>

<form method="post">
    <input type="hidden" value="<?= $genre['GenreID'] ?>" name="id">
    <button class="btn btn-danger">Delete</button>
</form>
