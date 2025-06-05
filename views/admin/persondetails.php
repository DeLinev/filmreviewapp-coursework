<?php
/** @var $person */
$this->Title = "Person Details";
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\forms.css">

<a href="/admin/personlist" class="link h1"><i class="fa-solid fa-arrow-left"></i> Return to list</a>
<h1 class="h1">Person Details</h1>
<div class="scroll pb-10">
    <table class="table table-striped table-hover align-left-table">
        <tr>
            <td>Id</td>
            <td><?= $person['PersonID'] ?></td>
        </tr>
        <tr>
            <td>Full Name</td>
            <td><?= $person['FullName'] ?></td>
        </tr>
        <tr>
            <td>Biography</td>
            <td><?= $person['Biography'] ?></td>
        </tr>
        <tr>
            <td>Birth Date</td>
            <td><?= $person['BirthDate'] ?? "N/A" ?></td>
        </tr>
        <tr>
            <td>Death Date</td>
            <td><?= $person['DeathDate'] ?? "N/A" ?></td>
        </tr>
        <tr>
            <td>Profile Picture</td>
            <td class="break-all"><?= $person['ProfilePicture'] ?? "None" ?></td>
        </tr>
    </table>
</div>