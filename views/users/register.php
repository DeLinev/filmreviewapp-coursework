<?php
/** @var string $error_messages */
$this->Title = "Register";
?>
<form method="post">
    <?php if (!empty($error_messages)): ?>
        <div><?=$error_messages?></div>
    <?php endif ?>
    <label for="username">Username</label><br>
    <input type="text" name="username" id="username" value="<?=$this->controller->post->username?>"><br>
    <label for="password">Password</label><br>
    <input type="password" name="password" id="password"><br>
    <label for="password_repeat">Repeat Password</label><br>
    <input type="password" name="password_repeat" id="password_repeat"><br>
    <input type="submit" value="Register">
</form>