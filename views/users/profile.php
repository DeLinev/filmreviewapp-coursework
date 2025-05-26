<?php
/** @var $user */
/** @var $error */

$this->Title = $user['Username'];

$user_dir = "images/user_avatars/";
$profile_picture_path = "../../images/user_avatars/users_avatar_placeholder.png";
$has_profile_picture = false;
if ($user['ProfilePicture'] && file_exists($user_dir . $user['ProfilePicture'])) {
    $profile_picture_path = "../../" . $user_dir . $user['ProfilePicture'];
    $has_profile_picture = true;
}

?>
<link rel="stylesheet" href="..\..\css\forms.css" />

<form method="post" enctype="multipart/form-data">
    <label for="avatar-input" class="file-upload">
        <img id="avatar-preview"
             src="<?= $profile_picture_path ?>"
             alt="User Avatar"
             class="avatar-preview">
        <div class="overlay">
            <span>Change</span>
        </div>
        <div class="delete-avatar" style="display: <?= $has_profile_picture ? "block" : "none" ?>">
            <i class="fa-solid fa-square-minus"></i>
        </div>
    </label>
    <div class="avatar-error" id="avatar-error"></div>
    <input type="file" name="ProfilePicture" accept="image/*" id="avatar-input">
    <input type="hidden" name="UserId" id="UserId" value="<?= $user['UserId'] ?>" />
    <div class="form-element">
        <label for="Username">Username</label>
        <input type="text" name="Username" id="Username" value="<?= $user['Username'] ?>">
    </div>
    <div class="form-element">
        <label for="Password">Password</label>
        <input type="password" name="Password" id="Password" value="">
    </div>
    <input type="submit" value="Update Profile" class="button">
    <div class="errors"><?= $error ?? "" ?></div>
</form>

<script defer src="../../js/users/profile.js"></script>