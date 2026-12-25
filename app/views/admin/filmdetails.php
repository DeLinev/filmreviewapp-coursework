<?php
/** @var $film */
/** @var $genres */
/** @var $crew */
/** @var $allGenres */
/** @var $allCrewMembers */
/** @var $allRoles */
$this->Title = "Details of " . $film['Title'];
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css">

<a href="/admin/filmlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<h1 class="h1">Film Details</h1>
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

<h3>Film Genres</h3>
<div class="scroll pb-10">
    <div class="pb-10">
        <select id="genre-select">
            <?php foreach ($allGenres as $genre): ?>
                <option value="<?= $genre['GenreID'] ?>"><?= $genre['GenreName'] ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-success" id="addgenre-btn">Add Genre</button>
        <span class="errors" id="genre-error"></span>
    </div>
    <table class="table table-striped table-hover" id="genres-table">
        <thead>
        <tr>
            <td>Genre Id</td>
            <td>Genre Name</td>
            <td>Actions</td>
        </tr>
        </thead>
        <?php foreach ($genres as $genre): ?>
        <tr>
            <td><?= $genre['GenreID'] ?></td>
            <td><?= $genre['GenreName'] ?></td>
            <td><div class="link underline-visible delete-genre-button" data-id="<?= $genre['GenreID'] ?>">Delete</div></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<h3>Film Crew</h3>
<div class="scroll pb-10">
    <div class="pb-10">
        <input id="crewmem-input" list="crewmems-list" >
        <datalist id="crewmems-list">
            <?php foreach ($allCrewMembers as $crewmem): ?>
                <option value="<?= $crewmem['FullName'] ?>" ><?= $crewmem['PersonID'] ?></option>
            <?php endforeach; ?>
        </datalist>
        <select id="roles-select">
            <?php foreach ($allRoles as $role): ?>
            <option value="<?= $role['RoleTypeID'] ?>"><?= $role['RoleName'] ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-success" id="add-crewmem-btn">Add Crew Member</button>
        <span class="errors" id="crew-error"></span>
    </div>
    <table class="table table-striped table-hover" id="crewmem-table">
        <thead>
        <tr>
            <td>PersonID</td>
            <td>Fullname</td>
            <td>Role Name</td>
            <td>Actions</td>
        </tr>
        </thead>
        <?php foreach ($crew as $crewMem): ?>
            <tr>
                <td><?= $crewMem['PersonID'] ?></td>
                <td><?= $crewMem['FullName'] ?></td>
                <td><?= $crewMem['RoleName'] ?></td>
                <td><div class="link underline-visible delete-crewmem-button"
                         data-person-id="<?= $crewMem['PersonID'] ?>"
                         data-role-id="<?= $crewMem['RoleTypeID'] ?>">Delete</div></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<script defer src="../../js/admin/filmdetails.js"></script>

