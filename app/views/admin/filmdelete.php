<?php
/** @var $film */
$this->Title = "Delete " . $film['Title'];
?>

<link rel="stylesheet" href="..\..\css\admin.css">

<a href="/admin/filmlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<h1 class="h1">Are you sure you want to delete this film?</h1>
<div class="scroll pb-10">
    <table class="table table-striped table-hover align-left-table">
        <colgroup>
            <col style="width: 20%">
            <col style="width: 90%">
        </colgroup>
        <tr>
           <td>Id</td>
           <td><?= $film['FilmID'] ?></td>
        </tr>
        <tr>
            <td>Title</td>
            <td><?= $film['Title'] ?></td>
        </tr>
        <tr>
            <td>Release Date</td>
            <td><?= $film['ReleaseDate'] ?></td>
        </tr>
        <tr>
            <td>Runtime</td>
            <td><?= $film['Runtime'] ?></td>
        </tr>
        <tr>
            <td>Plot</td>
            <td><?= $film['Plot'] ?></td>
        </tr>
        <tr>
            <td>Poster</td>
            <td class="break-all"><?= $film['Poster'] ?? "None" ?></td>
        </tr>
        <tr>
            <td>Average Rating</td>
            <td class="rating-cell"><?= $film['AverageRating'] ?? "None" ?></td>
        </tr>
        <tr>
            <td>Total Ratings</td>
            <td><?= $film['TotalRatings'] ?></td>
        </tr>
        <tr>
            <td>Total Ratings</td>
            <td><?= $film['AddedDate'] ?></td>
        </tr>
    </table>
</div>

<form method="post">
    <input type="hidden" value="<?= $film['FilmID'] ?>" name="id">
    <button class="btn btn-danger">Delete</button>
</form>