<?php
/** @var $genres */
$this->Title = "Genre List";
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\films.css">

<h1 class="h1">Genre List</h1>
<div class="pb-10">
    <a href="/admin/genreAdd" class="btn btn-primary">Add Genre</a>
</div>
<div class="pb-10">
    <form method="get" class="justify-start">
        <input type="text" name="genreName" value="<?=$this->controller->get->genreName?>"/>
        <button class="submit">Search</button>
        <a href="/admin/genreList" class="cancel-filter-btn" title="Clear Filter"><i class="fa-solid fa-circle-xmark"></i></a>
    </form>
</div>
<div class="scroll">
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <td>Id</td>
            <td>Genre Name</td>
            <td>Actions</td>
        </tr>
        </thead>
        <?php foreach ($genres as $genre): ?>
            <tr>
                <td><?= $genre['GenreID'] ?></td>
                <td class="bold"><?= $genre['GenreName'] ?></td>
                <td>
                    <a href="/admin/genreUpdate?id=<?=$genre['GenreID']?>" class="link underline-visible">edit</a>
                    <a href="/admin/genreDelete?id=<?=$genre['GenreID']?>" class="link underline-visible">delete</a>
                    <a href="/admin/genreDetails?id=<?=$genre['GenreID']?>" class="link underline-visible">details</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>