<?php
/** @var $films */
/** @var array $pagination */
$this->Title = "Film List";

$params = array_filter($this->controller->get->getAll(),
    fn($key) => $key !== 'route', ARRAY_FILTER_USE_KEY);
?>

<link rel="stylesheet" href="..\..\css\admin.css">
<link rel="stylesheet" href="..\..\css\films.css">

<h1 class="h1">Film List</h1>
<div class="pb-10">
    <a href="/admin/filmAdd" class="btn btn-primary">Add Film</a>
</div>
<div class="pb-10">
    <form method="get" class="justify-start">
        <input type="text" name="title" value="<?= $this->controller->get->title ?? "" ?>" />
        <button class="submit">Search</button>
        <a href="/admin/filmList" class="cancel-filter-btn" title="Clear Filter"><i class="fa-solid fa-circle-xmark"></i></a>
    </form>
</div>
<div class="scroll">
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <td>Id</td>
            <td>Title</td>
            <td>Release</td>
            <td>Time</td>
            <td>Plot</td>
            <td>Poster</td>
            <td title="Average rating">R.</td>
            <td title="Total Ratings">T. R.</td>
            <td>Added at</td>
            <td>Actions</td>
        </tr>
    </thead>
    <?php foreach ($films as $film): ?>
    <tr>
        <td><?= $film['FilmID'] ?></td>
        <td class="bold"><?= $film['Title'] ?></td>
        <td><?= $film['ReleaseDate'] ?></td>
        <td><?= $film['Runtime'] ?></td>
        <td class="min-250"><?= $film['Plot'] ?></td>
        <td class="break-all"><?= $film['Poster'] ?></td>
        <td class="rating-cell"><?= $film['AverageRating'] ?></td>
        <td><?= $film['TotalRatings'] ?></td>
        <td><?= $film['AddedDate'] ?></td>
        <td>
            <a href="/admin/filmUpdate?id=<?=$film['FilmID']?>" class="link underline-visible">edit</a>
            <a href="/admin/filmDelete?id=<?=$film['FilmID']?>" class="link underline-visible">delete</a>
            <a href="/admin/filmDetails?id=<?=$film['FilmID']?>" class="link underline-visible">details</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
    <?php include dirname(__DIR__, 2) . '/components/pagination.php'; ?>
</div>

<?php
function build_url($name, $value, $options, $resetPage = false): string
{
    $base_url = "/admin/filmlist";
    $options[$name] = $value;

    if ($resetPage && $name !== 'page') {
        $options['page'] = 1;
    }

    return $base_url . "?" . http_build_query($options);
}
?>
