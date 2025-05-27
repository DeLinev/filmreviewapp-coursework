<?php
/** @var $user */

$this->Title = $user['Username'];

$user_dir = "images/user_avatars/";
$profile_picture_path = "../../images/user_avatars/users_avatar_placeholder.png";
$has_profile_picture = false;
if ($user['ProfilePicture'] && file_exists($user_dir . $user['ProfilePicture'])) {
    $profile_picture_path = "../../" . $user_dir . $user['ProfilePicture'];
    $has_profile_picture = true;
}

?>

<link rel="stylesheet" href="..\..\css\user.css" />

<div class="user-container">
    <img
            class="avatar"
            src="<?= $profile_picture_path ?>"
            alt="User avatar"
    />
    <div class="user-content">
        <h1><?= $user['Username'] ?></h1>
        <div class="date"><i class="fa-solid fa-calendar-days"></i> Registration date: <?= $user['CreatedAt'] ?></div>
    </div>
</div>
<h3>RECENT REVIEWS</h3>
<div id="user-reviews">

</div>

<script defer src="../../js/users/details.js"></script>
