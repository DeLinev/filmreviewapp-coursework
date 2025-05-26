<?php
?>
<link rel="stylesheet" href="..\..\css\forms.css" />

<form method="post" enctype="multipart/form-data">
    <label for="avatar-input" class="file-upload">
        <img id="avatar-preview"
             src="https://placehold.co/128x128/E0E0E0/B0B0B0?text=Avatar"
             alt="User Avatar"
             class="avatar-preview">
        <div class="overlay">
            <span>Change</span>
        </div>
    </label>
    <div class="avatar-error" id="avatar-error"></div>
    <input type="file" name="avatar" accept="image/*" id="avatar-input">
    <div class="form-element">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" value="">
    </div>
    <div class="form-element">
        <label for="password">Password</label>
        <input type="text" name="password" id="password" value="">
    </div>
    <input type="submit" value="Update Profile" class="button">
</form>

<script defer src="../../js/users/profile.js"></script>