<?php
/** @var $people */
/** @var array $pagination */
$this->Title = "Cast and Crew"
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\films.css">

<h1 class="h1">Cast and Crew</h1>
<div class="pb-10">
    <a href="/admin/personAdd" class="btn btn-primary">Add Person</a>
</div>
<div class="pb-10">
    <form method="get" class="justify-start">
        <input type="text" name="name" value="<?=$this->controller->get->name?>"/>
        <button class="submit">Search</button>
        <a href="/admin/personList" class="cancel-filter-btn" title="Clear Filter"><i class="fa-solid fa-circle-xmark"></i></a>
    </form>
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
    <?php include dirname(__DIR__, 2) . '/components/pagination.php'; ?>
</div>



<?php
function build_url($name, $value, $options, $resetPage = false): string
{
    $base_url = "/admin/personList";
    $options[$name] = $value;

    if ($resetPage && $name !== 'page') {
        $options['page'] = 1;
    }

    return $base_url . "?" . http_build_query($options);
}
?>
