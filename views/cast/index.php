<?php
/** @var $people */
/** @var $get */
$this->Title = "Cast";

$films_dir = "/images/person_posters/";

?>

<link rel="stylesheet" href="..\..\css\films.css" />
<link rel="stylesheet" href="..\..\css\cast.css" />

<div class="container">
    <h1 class="h1">Cast and Crew</h1>
    <form class="search-from">
        <input type="text" name="name" value="<?= key_exists('name', $get) ? $get['name'] : "" ?>" />
        <button class="submit">Search</button>
    </form>

    <div class="films-container">
        <?php
        foreach ($people as $person) {
            $picture_path = $films_dir . $person["ProfilePicture"];
            $picture_file_path = $_SERVER['DOCUMENT_ROOT'] . $picture_path;
            $id = $person["PersonID"];

            if ($person["ProfilePicture"] != null && file_exists($picture_file_path)) {
                echo "
                    <a href='/cast/details?id=$id'>
                        <div 
                            class='poster' 
                            style='background-image: url(\"" . "$picture_path" . "\")'
                        >
                        </div>
                    </a>";
            }
            else {
                echo "<a href='/films/details/$id'><div class='poster no-image'></div></a>";
            }
        }
        ?>
        <?php if (empty($people)): ?>
            <div class="films-info">No people for the specified filter</div>
        <?php endif; ?>
    </div>
</div>
