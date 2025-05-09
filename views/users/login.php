<?php
/** @var string $error_messages */
$this->Title = "Login";
?>
<form method="post">
    <?php if (!empty($error_messages)): ?>
        <div><?=$error_messages?></div>
    <?php endif ?>
    <label for="username">Username</label><br>
    <input type="text" name="username" id="username" value=""><br>
    <label for="password">Password</label><br>
    <input type="password" name="password" id="password"><br>
    <input type="submit" value="Log in">
</form>