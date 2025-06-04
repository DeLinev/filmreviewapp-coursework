<?php
/** @var string $error_messages */
$this->Title = "Register";
?>
<link rel="stylesheet" href="..\..\css\forms.css" />

<form method="post" autocomplete="off" class="margin-top">
    <div class="form-element">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" value="<?=$this->controller->post->username?>" required>
    </div>
    <div class="form-element">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>
    </div>
    <div class="form-element">
        <label for="password_repeat">Repeat Password</label>
        <input type="password" name="password_repeat" id="password_repeat" required>
    </div>
    <input type="submit" value="Register" class="form-btn">
    <?php if (!empty($error_messages)): ?>
        <div class="errors"><?=$error_messages?></div>
    <?php endif ?>
</form>