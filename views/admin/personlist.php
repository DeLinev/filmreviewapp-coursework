<?php
/** @var $people */
$this->Title = "Cast and Crew"
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\films.css">

<h1 class="h1">Cast and Crew</h1>
<div class="pb-10">
    <a href="/admin/personAdd" class="btn btn-primary">Add Person</a>
</div>
<div class="scroll">
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <td>Id</td>
            <td>Fullname</td>
            <td>Biography</td>
            <td>Birth D.</td>
            <td>Death D.</td>
            <td>Profile Picture</td>
            <td>Actions</td>
        </tr>
        </thead>
        <?php foreach ($people as $person): ?>
            <tr>
                <td><?= $person['PersonID'] ?></td>
                <td class="bold"><?= $person['FullName'] ?></td>
                <td><?= $person['Biography'] ?></td>
                <td><?= $person['BirthDate'] ?></td>
                <td><?= $person['DeathDate'] ?></td>
                <td><?= $person['ProfilePicture'] ?></td>
                <td>
                    <a href="/admin/personUpdate?id=<?=$person['PersonID']?>" class="link underline-visible">edit</a>
                    <a href="/admin/personDelete?id=<?=$person['PersonID']?>" class="link underline-visible">delete</a>
                    <a href="/admin/personDetails?id=<?=$person['PersonID']?>" class="link underline-visible">details</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>